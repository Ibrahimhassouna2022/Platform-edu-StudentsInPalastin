@extends('layouts.teacher')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-white">مكتبة الفيديوهات</h2>
        <a href="{{ route('teacher.upload.video.form') }}" class="btn btn-success">
            <i class="fas fa-plus me-2"></i> رفع فيديو جديد
        </a>
    </div>

    <div class="card bg-dark text-white border-secondary">
        <div class="card-body">
            @if($videos->count() > 0)
                <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle">
                        <thead>
                            <tr class="text-muted">
                                <th>العنوان</th>
                                <th>الكورس</th>
                                <th>الحالة</th>
                                <th>تاريخ الرفع</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($videos as $video)
                            <tr>
                                <td>{{ $video->title }}</td>
                                <td>{{ $video->course->title ?? 'غير محدد' }}</td>
                                <td>
                                    @if($video->status == 'ready')
                                        <span class="badge bg-success">جاهز</span>
                                    @elseif($video->status == 'processing')
                                        <span class="badge bg-warning text-dark">جاري المعالجة</span>
                                    @elseif($video->status == 'failed')
                                        <span class="badge bg-danger">فشل</span>
                                    @else
                                        <span class="badge bg-secondary">{{ $video->status }}</span>
                                    @endif
                                </td>
                                <td>{{ $video->created_at->format('Y-m-d') }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        {{-- <button class="btn btn-sm btn-outline-info">
                                            <i class="fas fa-play"></i>
                                        </button> --}}
                                        
                                        @if($video->status !== 'ready')
                                            <form action="{{ route('teacher.videos.sync_status', $video->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-primary" title="تحديث الحالة من BunnyCDN">
                                                    <i class="fas fa-sync-alt"></i> تحديث
                                                </button>
                                            </form>
                                        @endif

                                        <form action="{{ route('teacher.videos.destroy', $video->id) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف هذا الفيديو؟ سيتم حذفه من المنصة ومن BunnyCDN.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="حذف الفيديو">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                    {{ $videos->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-video fa-3x text-muted mb-3"></i>
                    <p class="text-muted">لا توجد فيديوهات مرفوعة حالياً.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // التحقق من وجود فيديوهات قيد المعالجة
        const hasProcessingVideos = @json($videos->contains('status', 'processing'));

        if (hasProcessingVideos) {
            console.log('جاري متابعة حالة الفيديوهات...');
            
            // تحديث الصفحة تلقائياً كل 30 ثانية
            setTimeout(function() {
                window.location.reload();
            }, 30000); 

            // إضافة مؤشر مرئي بسيط
            const badges = document.querySelectorAll('.badge.bg-warning');
            badges.forEach(badge => {
                badge.innerHTML += ' <i class="fas fa-sync fa-spin fa-xs"></i>';
            });
        }
    });
</script>
@endpush
