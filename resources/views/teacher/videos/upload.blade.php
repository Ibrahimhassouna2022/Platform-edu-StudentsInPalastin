@extends('layouts.teacher')

@section('content')
<div class="container py-4">
    <div class="card bg-dark text-white border-secondary">
        <div class="card-header border-bottom border-secondary">
            <h4 class="mb-0"><i class="fas fa-upload text-primary me-2"></i> رفع فيديو جديد</h4>
        </div>
        <div class="card-body">
            <form id="uploadForm">
                @csrf
                <div class="mb-3">
                    <label for="title" class="form-label">عنوان الفيديو</label>
                    <input type="text" class="form-control bg-dark text-white border-secondary" id="title" name="title" required>
                </div>
                
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="course_id" class="form-label">الكورس</label>
                        <select class="form-select bg-dark text-white border-secondary" id="course_id" name="course_id" required>
                            <option value="">اختر الكورس...</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}">{{ $course->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="unit_id" class="form-label">الوحدة</label>
                        <select class="form-select bg-dark text-white border-secondary" id="unit_id" name="unit_id" disabled>
                            <option value="">اختر الوحدة...</option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-8 mb-3">
                        <label for="lesson_title" class="form-label">اسم الدرس (عنوان الفيديو)</label>
                        <input type="text" class="form-control bg-dark text-white border-secondary" id="lesson_title" name="lesson_title" placeholder="مثال: الممنوع من الصرف" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="lesson_order" class="form-label">ترتيب الدرس</label>
                        <input type="number" class="form-control bg-dark text-white border-secondary" id="lesson_order" name="lesson_order" placeholder="1" min="1" required>
                    </div>
                </div>
                
                <!-- Hidden Title for consistency with backend video title expectation -->
                <input type="hidden" id="title" name="title">

                <div class="mb-4">
                    <label for="videoFile" class="form-label">ملف الفيديو</label>
                    <input type="file" class="form-control bg-dark text-white border-secondary" id="videoFile" accept="video/*" required>
                </div>


                <div class="progress mb-3 d-none" id="uploadProgressContainer">
                    <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%">0%</div>
                </div>

                <div id="statusMessage" class="mb-3"></div>

                <button type="submit" class="btn btn-primary" id="submitBtn">
                    <i class="fas fa-cloud-upload-alt me-2"></i> بدء الرفع
                </button>
            </form>
        </div>
    </div>
</div>

@push('scripts')
{{-- تحميل مكتبة Tus من CDN بشكل صريح --}}
<script src="https://cdn.jsdelivr.net/npm/tus-js-client@2.3.0/dist/tus.min.js"></script>

<script>
    const coursesData = @json($courses);

    const courseSelect = document.getElementById('course_id');
    const unitSelect = document.getElementById('unit_id');
    const lessonTitleInput = document.getElementById('lesson_title');
    const lessonOrderInput = document.getElementById('lesson_order');
    const hiddenTitle = document.getElementById('title');

    // Sync Lesson Title with Hidden Title (for Bunny)
    lessonTitleInput.addEventListener('input', function() {
        hiddenTitle.value = this.value;
    });

    courseSelect.addEventListener('change', function() {
        const courseId = this.value;
        unitSelect.innerHTML = '<option value="">اختر الوحدة...</option>';
        unitSelect.disabled = true;

        if (courseId) {
            const course = coursesData.find(c => c.id == courseId);
            if (course && course.units && course.units.length > 0) {
                course.units.forEach(unit => {
                    const option = document.createElement('option');
                    option.value = unit.id;
                    option.textContent = unit.title;
                    unitSelect.appendChild(option);
                });
                unitSelect.disabled = false;
            }
        }
    });

    // منطق الرفع
    document.getElementById('uploadForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        // Sync before submit just in case
        hiddenTitle.value = lessonTitleInput.value;

        // التأكد من تحميل مكتبة Tus
        if (typeof tus === 'undefined') {
            alert('حدث خطأ في تحميل مكتبة الرفع. يرجى تحديث الصفحة والمحاولة مرة أخرى.');
            return;
        }
        
        const submitBtn = document.getElementById('submitBtn');
        const fileInput = document.getElementById('videoFile');
        const file = fileInput.files[0];
        
        if (!file) return alert('يرجى اختيار ملف فيديو');
        
        submitBtn.disabled = true;
        document.getElementById('uploadProgressContainer').classList.remove('d-none');
        document.getElementById('statusMessage').innerHTML = '<div class="text-info"><i class="fas fa-spinner fa-spin"></i> جاري التحضير للرفع...</div>';

        try {
            // 1. الحصول على التوقيع وبيانات الفيديو من السيرفر
            const formData = new FormData();
            formData.append('title', hiddenTitle.value);
            formData.append('course_id', document.getElementById('course_id').value);
            formData.append('video', 'filename_placeholder'); 
            
            const initResponse = await fetch("{{ route('teacher.videos.create') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    'Accept': 'application/json'
                },
                body: formData
            });

            if (!initResponse.ok) {
                const err = await initResponse.json();
                throw new Error(err.message || 'فشل في تهيئة الفيديو');
            }
            
            const initData = await initResponse.json();

            // 2. بدء الرفع باستخدام Tus
            document.getElementById('statusMessage').innerHTML = '<div class="text-info"><i class="fas fa-cloud-upload-alt"></i> جاري الرفع إلى BunnyCDN...</div>';

            const upload = new tus.Upload(file, {
                endpoint: "https://video.bunnycdn.com/tusupload",
                retryDelays: [0, 1000, 3000, 5000],
                chunkSize: 5 * 1024 * 1024, // 5MB chunks
                metadata: {
                    filetype: file.type,
                    title: hiddenTitle.value,
                    collection: initData.library_id
                },
                headers: {
                    'AuthorizationSignature': initData.authorization_signature,
                    'AuthorizationExpire': '' + initData.authorization_expire, // Ensure string
                    'VideoId': initData.video_id,
                    'LibraryId': '' + initData.library_id
                },
                onError: function(error) {
                    console.error("Upload Failed:", error);
                    document.getElementById('statusMessage').innerHTML = '<div class="text-danger">فشل الرفع: ' + error + '</div>';
                    submitBtn.disabled = false;
                },
                onProgress: function(bytesUploaded, bytesTotal) {
                    const percentage = (bytesUploaded / bytesTotal * 100).toFixed(1);
                    const progressBar = document.querySelector('.progress-bar');
                    progressBar.style.width = percentage + '%';
                    progressBar.textContent = percentage + '%';
                },
                onSuccess: function() {
                    document.getElementById('statusMessage').innerHTML = '<div class="text-success"><b>تم الرفع بنجاح!</b> جاري حفظ البيانات وإنشاء الدرس...</div>';
                    saveFinalVideo(initData.video_id);
                }
            });

            // Check if there are any previous uploads to resume
            upload.findPreviousUploads().then(function (previousUploads) {
                // Ask the user if they want to resume the upload
                if (previousUploads.length) {
                    upload.resumeFromPreviousUpload(previousUploads[0]);
                }
                upload.start();
            });

        } catch (error) {
            console.error(error);
            document.getElementById('statusMessage').innerHTML = '<div class="text-danger">حدث خطأ: ' + error.message + '</div>';
            submitBtn.disabled = false;
        }
    });

    async function saveFinalVideo(bunnyVideoId) {
        const formData = new FormData();
        formData.append('title', hiddenTitle.value); // Video title
        formData.append('course_id', document.getElementById('course_id').value);
        if(document.getElementById('unit_id').value) formData.append('unit_id', document.getElementById('unit_id').value);
        
        // بيانات الدرس الجديد
        formData.append('lesson_title', document.getElementById('lesson_title').value);
        formData.append('lesson_order', document.getElementById('lesson_order').value);
        
        formData.append('bunny_video_id', bunnyVideoId);

        try {
            const response = await fetch("{{ route('teacher.videos.store_info') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    'Accept': 'application/json'
                },
                body: formData
            });

            if (response.ok) {
                document.getElementById('statusMessage').innerHTML = '<div class="text-success"><i class="fas fa-check-circle"></i> تم إنشاء الدرس وحفظ الفيديو بنجاح!</div>';
                document.getElementById('uploadForm').reset();
                setTimeout(() => {
                    window.location.href = "{{ route('teacher.videos') }}"; 
                }, 2000);
            } else {
                const err = await response.json();
                throw new Error(err.message || 'فشل حفظ بيانات الفيديو في قاعدة البيانات');
            }
        } catch (error) {
            document.getElementById('statusMessage').innerHTML = '<div class="text-danger">' + error.message + '</div>';
        }
    }
</script>
@endpush
@endsection
