<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\User;
use App\Models\Course;
use App\Models\Subscription;
use App\Models\Video;
use Illuminate\Support\Facades\Http;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TeacherDashboardController extends Controller
{
    public function resetDevice(Student $student)
    {
        $student->devices()->delete(); 
        return back()->with('success', 'تمت إعادة تعيين الجهاز بنجاح');
    }



    public function createBunnyVideo(Request $request)
    {
        $request->validate([
            'title'      => 'required|string|max:255',
            'course_id'  => 'required|exists:courses,id',
            'video'      => 'required|string', // سنتحقق من الاسم فقط لأن الرفع سيتم من المتصفح
        ]);

        $apiKey = config('services.bunny.api_key');
        $libraryId = config('services.bunny.library_id');

        if (!$apiKey || !$libraryId) {
            return response()->json(['message' => 'BunnyCDN config missing'], 500);
        }

        // 1. Create Video Object on Bunny
        $response = Http::withHeaders([
            'AccessKey' => $apiKey,
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ])->post("https://video.bunnycdn.com/library/{$libraryId}/videos", [
            'title' => $request->title
        ]);

        if (!$response->successful()) {
            return response()->json(['message' => 'فشل إنشاء الفيديو على Bunny'], 500);
        }

        $videoData = $response->json();
        $videoId = $videoData['guid'];

        // 2. Generate Presigned Upload Signature
        $expirationTime = time() + 3600; // valid for 1 hour
        $signature = hash('sha256', $libraryId . $apiKey . $expirationTime . $videoId);

        return response()->json([
            'video_id'          => $videoId,
            'library_id'        => $libraryId,
            'authorization_signature' => $signature,
            'authorization_expire'    => $expirationTime,
        ]);
    }

    public function storeVideoInfo(Request $request)
    {
         $request->validate([
            'title'           => 'required|string|max:255',
            'course_id'       => 'required|exists:courses,id',
            'unit_id'         => 'required|exists:units,id', // أصبح مطلوباً الآن
            'lesson_title'    => 'required|string|max:255',
            'lesson_order'    => 'required|integer|min:1',
            'bunny_video_id'  => 'required|string',
        ]);

        // 1. إنشاء الدرس الجديد (أو تحديثه إذا أردنا، لكن هنا سننشئ دائماً بناءً على الطلب)
        // يمكننا إضافة تحقق لمنع التكرار، لكن لنبقيها بسيطة كما طلب المستخدم
        $lesson = \App\Models\Lesson::create([
            'unit_id' => $request->unit_id,
            'title'   => $request->lesson_title,
            'order'   => $request->lesson_order,
            'duration_minutes' => 0, // سيتم تحديثه لاحقاً أو يدوياً
            'is_free' => false, // افتراضياً غير مجاني
        ]);

        // 2. إنشاء الفيديو وربطه بالدرس الجديد
        $video = Video::create([
            'course_id'       => $request->course_id,
            'unit_id'         => $request->unit_id,
            'lesson_id'       => $lesson->id,
            'title'           => $request->title,
            'bunny_video_id'  => $request->bunny_video_id,
            'status'          => 'processing',
        ]);

        return response()->json(['message' => 'تم إنشاء الدرس وحفظ الفيديو بنجاح', 'id' => $video->id]);
    }
public function bunnyWebhook(Request $request)
{
    $bunnyVideoId = $request->input('VideoGuid');
    $status       = $request->input('Status');
    $duration     = $request->input('Duration');

    $video = Video::where('bunny_video_id', $bunnyVideoId)->first();

    if (!$video) {
        return response()->json(['message' => 'Video not found'], 404);
    }

    if ($status === 3) { // Finished
        $video->update([
            'status'   => 'ready',
            'duration' => $duration,
        ]);
    } elseif ($status === 4) { // Failed
        $video->update([
            'status' => 'failed',
        ]);
    }

    return response()->json(['message' => 'OK']);
}

public function lessonVideos($lessonId)
{
    $videos = Video::where('lesson_id', $lessonId)
        ->where('status', 'ready')
        ->orderBy('created_at')
        ->get();

    return response()->json($videos);
}



    public function index(Request $request)
    {
        // استخراج الـ ID الخاص بالمعلم المسجل دخوله حالياً
        $userId = auth()->id(); 

        // الآن يمكنك البحث عن المستخدم باستخدام هذا المتغير
        $user = $userId ? User::find($userId) : User::first();
        if(!$user) {
             // Fallback if DB is empty
             $user = new User(); $user->name = 'Guest Teacher';
        }

        // البحث عن الطلاب
        $query = Student::with(['subscriptions.course'])
            ->withCount(['subscriptions as active_subscriptions_count' => function($query) {
                $query->where('status', 'completed')
                      ->where('end_date', '>', now());
            }]);

        // تطبيق البحث إذا وجد
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('codeNumber', 'like', "%{$search}%")
                  ->orWhere('id', 'like', "%{$search}%");
            });
        }

        // تطبيق التصفية حسب حالة الاشتراك
        if ($request->has('subscription_status')) {
            if ($request->subscription_status == 'active') {
                $query->whereHas('subscriptions', function($q) {
                    $q->where('status', 'completed')
                      ->where('end_date', '>', now());
                });
            } elseif ($request->subscription_status == 'expired') {
                $query->whereHas('subscriptions', function($q) {
                    $q->where('status', 'completed')
                      ->where('end_date', '<', now());
                });
            }
        }

        // الترتيب
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $students = $query->paginate(20);
        
        // جلب جميع الكورسات للمودال
        $allCourses = Course::all();

        // حساب عدد الطلاب المشتركين بفعالية (للبطاقة الإحصائية)
        $activeStudentsCount = Student::whereHas('subscriptions', function($q) {
            $q->where('status', 'completed')
              ->where('end_date', '>', now());
        })->count();

        return view('teacher.dashboard.index', compact('user','students', 'allCourses', 'activeStudentsCount'));
    }

    /**
     * عرض تفاصيل طالب معين
     * 
     * تعرض بيانات الطالب الشخصية + جميع اشتراكاته
     * 
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function showStudent($id)
    {
        $student = Student::with(['subscriptions' => function($query) {
            $query->with('course')
                  ->orderBy('created_at', 'desc');
        }])->findOrFail($id);

        // حساب الاشتراكات النشطة
        $activeSubscriptions = $student->subscriptions
            ->where('status', 'completed')
            ->where('end_date', '>', now());

        // جميع الكورسات المتاحة لإضافتها للطالب
        $allCourses = Course::all();

        return view('teacher.dashboard.student-details', compact('student', 'activeSubscriptions', 'allCourses'));
    }

    /**
     * فك الحجب عن طالب في كورس معين
     * 
     * تقوم هذه الميثود بإنشاء أو تحديث اشتراك للطالب في كورس معين
     * يمكن استخدامها لفك الحجب عن طريق إنشاء اشتراك جديد أو تمديد الموجود
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function unlockCourse(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id',
            'duration_days' => 'required|integer|min:1|max:365',
         ]);

        $student = Student::findOrFail($request->student_id);
        $course = Course::findOrFail($request->course_id);

        // التحقق من وجود اشتراك سابق
        $existingSubscription = Subscription::where('student_id', $student->id)
            ->where('course_id', $course->id)
            ->first();

        if ($existingSubscription) {
            // تحديث الاشتراك الموجود
            if ($existingSubscription->end_date > now()) {
                // تمديد المدة
                $newEndDate = $existingSubscription->end_date->addDays($request->duration_days);
            } else {
                // بدء مدة جديدة
                $newEndDate = now()->addDays((int)$request->duration_days);
                
            }

            $existingSubscription->update([
                'status' => 'completed',
                'end_date' => $newEndDate,
            ]);

            $message = 'تم تمديد اشتراك الطالب في الكورس بنجاح';
        } else {
            // إنشاء اشتراك جديد
            Subscription::create([
                'student_id' => $student->id,
                'course_id' => $course->id,
                'status' => 'completed',
                'start_date' => now(),
'end_date' => now()->addDays((int)$request->duration_days),            ]);

            $message = 'تم فك الحجب عن الطالب في الكورس بنجاح';
        }

        return redirect()->back()
            ->with('success', $message)
            ->with('student_id', $student->id);
    }

    /**
     * إزالة أو إلغاء اشتراك طالب في كورس
     * 
     * تقوم هذه الميثود بتعطيل اشتراك الطالب في كورس معين
     * 
     * @param int $subscriptionId
     * @return \Illuminate\Http\RedirectResponse
     */
    public function removeSubscription($subscriptionId)
    {
        $subscription = Subscription::findOrFail($subscriptionId);
        $studentId = $subscription->student_id;
        
        // يمكنك إما حذف الاشتراك أو تغيير حالته
        $subscription->update([
            'status' => 'cancelled',
            'end_date' => now(), // إنهاء الاشتراك فوراً
        ]);

        // أو إذا أردت الحذف:
        // $subscription->delete();

        return redirect()->back()
            ->with('success', 'تم إزالة اشتراك الطالب من الكورس بنجاح')
            ->with('student_id', $studentId);
    }

    /**
     * تجديد اشتراك طالب يدوياً
     * 
     * ميثود خاصة لتجديد اشتراك طالب بمدد مختلفة
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function renewSubscription(Request $request)
    {
        $request->validate([
            'subscription_id' => 'required|exists:subscriptions,id',
            'extension_days' => 'required|integer|min:1|max:365',
        ]);

        $subscription = Subscription::findOrFail($request->subscription_id);
        
        // حساب تاريخ النهاية الجديد
        $currentEndDate = $subscription->end_date ?? now();
        $newEndDate = $currentEndDate->addDays($request->extension_days);

        $subscription->update([
            'end_date' => $newEndDate,
            'status' => 'completed',
        ]);

        return redirect()->back()
            ->with('success', "تم تجديد الاشتراك لمدة {$request->extension_days} يوم بنجاح")
            ->with('student_id', $subscription->student_id);
    }

    /**
     * عرض جميع الكورسات مع عدد المشتركين
     * 
     * تمكن المعلم من رؤية جميع الكورسات وإحصائياتها
     * 
     * @return \Illuminate\View\View
     */
    public function coursesOverview()
    {
        $courses = Course::withCount([
            'subscriptions as total_subscriptions',
            'subscriptions as active_subscriptions' => function($query) {
                $query->where('status', 'completed')
                      ->where('end_date', '>', now());
            }
        ])->get();

        return view('teacher.dashboard.courses-overview', compact('courses'));
    }

    /**
     * عرض تقرير عن طالب معين
     * 
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function studentReport($id)
    {
        $student = Student::with(['subscriptions.course', 'quizAttempts.quiz'])
            ->findOrFail($id);

        $reportData = [
            'total_courses' => $student->subscriptions->count(),
            'active_courses' => $student->activeSubscriptions()->count(),
            'total_spent' => $student->subscriptions->sum('amount'),
            'quiz_attempts' => $student->quizAttempts->count(),
            'last_login' => $student->updated_at, // يمكنك إضافة حقل آخر لتسجيل الدخول
        ];

        return view('teacher.dashboard.student-report', compact('student', 'reportData'));
    }

    /**
     * تصدير بيانات الطلاب
     * 
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function exportStudents(Request $request)
    {
        $students = Student::with(['subscriptions.course'])->get();

        $csvData = [];
        $csvData[] = ['الاسم', 'الإيميل', 'الهاتف', 'الرمز', 'عدد الاشتراكات', 'الكورسات المشترك فيها', 'تاريخ التسجيل'];

        foreach ($students as $student) {
            $courses = $student->subscriptions->map(function($subscription) {
                return $subscription->course->title;
            })->implode(', ');

            $csvData[] = [
                $student->first_name . ' ' . $student->last_name,
                $student->email,
                $student->phone,
                $student->codeNumber,
                $student->subscriptions->count(),
                $courses,
                $student->created_at->format('Y-m-d'),
            ];
        }

        $filename = 'students_export_' . date('Y_m_d') . '.csv';

        return response()->streamDownload(function() use ($csvData) {
            $file = fopen('php://output', 'w');
            foreach ($csvData as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        }, $filename);
    }

    /**
     * عرض صفحة إنشاء كويز جديد
     * 
     * @return \Illuminate\View\View
     */
    public function createQuiz()
    {
        // نحتاج تمرير الكورسات للكامبوننت الخاص باللايف واير
        // لكن اللايف واير يقوم بجلبها بنفسه عادة، ولكن سنمررها احتياطاً إذا لزم الأمر
        // أو سنعتمد على اللايف واير كاملاً
        $courses = Course::all();
        $units = []; // سنتركها فارغة ليتعامل معها اللايف واير
        $lessons = [];

        return view('teacher.dashboard.create-quiz', compact('courses'));
    }

    /**
     * إدارة الكويزات (عرض القائمة مع التعديل والحذف)
     */
    public function manageQuizzes(Request $request)
    {
        $query = \App\Models\Quiz::with(['course', 'unit', 'lesson'])->withCount('questions');

        if ($request->has('search') && $request->search != '') {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->has('course_id') && $request->course_id != '') {
            $query->where('course_id', $request->course_id);
        }

        $quizzes = $query->latest()->paginate(12);

        return view('teacher.dashboard.manage-quizzes', compact('quizzes'));
    }

    /**
     * حذف كويز
     */
    public function destroyQuiz($id)
    {
        $quiz = \App\Models\Quiz::findOrFail($id);
        $quiz->delete();

        return redirect()->route('teacher.quizzes.index')
            ->with('success', 'تم حذف الكويز بنجاح');
    }

    /**
     * عرض صفحة مكتبة الفيديوهات
     */
    public function videosIndex()
    {
        $videos = Video::with(['course', 'unit', 'lesson'])->latest()->paginate(20);
        return view('teacher.videos.index', compact('videos'));
    }

    /**
     * عرض صفحة رفع فيديو جديد
     */
    public function uploadVideoForm()
    {
        $courses = Course::with(['units.lessons'])->get();
        return view('teacher.videos.upload', compact('courses'));
    }

    /**
     * تحديث حالة الفيديو يدوياً من BunnyCDN (للبيئة المحلية)
     */
    public function syncVideoStatus($id)
    {
        $video = Video::findOrFail($id);
        
        $apiKey = config('services.bunny.api_key');
        $libraryId = config('services.bunny.library_id');

        $response = Http::withHeaders([
            'AccessKey' => $apiKey,
            'Accept' => 'application/json',
        ])->get("https://video.bunnycdn.com/library/{$libraryId}/videos/{$video->bunny_video_id}");

        if ($response->successful()) {
            $data = $response->json();
            
            // 0 = Queued, 1 = Processing, 2 = Encoding, 3 = Finished, 4 = Failed, 5 = Uploading
            $statusRaw = $data['status'] ?? 0;
            $encodeProgress = $data['encodeProgress'] ?? 0;

            // تحويل الحالة
            if ($statusRaw == 3) {
                $newStatus = 'ready';
            } elseif ($statusRaw == 4 && $encodeProgress == 100) {
                // حالة خاصة: Bunny يقول فشل ولكن المعالجة اكتملت 100% (غالباً تحذيرات بسيطة)
                $newStatus = 'ready';
            } elseif ($statusRaw == 4) {
                $newStatus = 'failed';
            } else {
                $newStatus = 'processing';
            }
            
            // تحديث البيانات
            $video->update([
                'status' => $newStatus,
                'duration' => $data['length'] ?? 0,
            ]);

            // رسالة توضيحية محسنة
            if ($newStatus == 'ready') {
                $msg = "✅ تم الانتهاء! الفيديو جاهز الآن للعرض.";
            } elseif ($newStatus == 'processing') {
                $msg = "⏳ يتم الآن معالجة الفيديو في سيرفرات BunnyCDN... يرجى الانتظار قليلاً.";
            } else {
                $msg = "❌ فشلت المعالجة. يرجى المحاولة مرة أخرى أو التواصل مع الدعم.";
            }
            
            if ($statusRaw == 4 && $newStatus == 'ready') {
                $msg .= " (تم تجاهل تحذيرات تقنية بسيطة)";
            }

            return redirect()->back()->with($newStatus == 'failed' ? 'error' : 'success', $msg);
        }

        return redirect()->back()->with('error', 'فشل الاتصال بـ BunnyCDN. تأكد من الـ API Key.');
    }

    /**
     * حذف الفيديو (من قاعدة البيانات و BunnyCDN)
     */
    public function destroyVideo($id)
    {
        $video = Video::findOrFail($id);
        
        $apiKey = config('services.bunny.api_key');
        $libraryId = config('services.bunny.library_id');

        // محاولة الحذف من BunnyCDN
        if ($video->bunny_video_id) {
            $response = Http::withHeaders([
                'AccessKey' => $apiKey,
                'Accept' => 'application/json',
            ])->delete("https://video.bunnycdn.com/library/{$libraryId}/videos/{$video->bunny_video_id}");

            // إذا نجح الحذف أو كان الملف غير موجود أصلاً (404)، نكمل الحذف من عندنا
             if (!$response->successful() && $response->status() != 404) {
                 return redirect()->back()->with('error', 'فشل حذف الفيديو من BunnyCDN: ' . $response->body());
             }
        }

        // حذف الفيديو من قاعدة البيانات
        $video->delete();

        return redirect()->back()->with('success', 'تم حذف الفيديو بنجاح.');
    }
}

