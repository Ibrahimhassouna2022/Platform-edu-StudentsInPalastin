<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>مكتبة الفيديوهات</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<style>
body{background:#0f172a;color:#fff;font-family:Cairo}
.video-item{background:#1e293b;padding:15px;border-radius:12px;margin-bottom:10px;display:flex;gap:15px}
.thumb{width:140px;height:80px;border-radius:8px;overflow:hidden}
.thumb iframe{width:100%;height:100%;border:0}
.actions a{color:#94a3b8;margin-left:8px}
</style>
</head>

<body>
<div class="container py-5">
    <div class="d-flex justify-content-between mb-4">
        <h3>📚 مكتبة الفيديوهات</h3>
        <a href="{{ route('teacher.upload.video.form') }}" class="btn btn-primary">رفع فيديو</a>
    </div>

    @forelse($groupedVideos as $course => $units)
        <h4 class="mt-4">{{ $course }}</h4>

        @foreach($units as $unit => $videos)
            <h6 class="text-muted mt-3">{{ $unit }}</h6>

            @foreach($videos as $video)
                <div class="video-item">
                    <div class="thumb">
                        <iframe
                          src="https://iframe.mediadelivery.net/embed/{{ config('services.bunny.library_id') }}/{{ $video->bunny_video_id }}"
                          allowfullscreen>
                        </iframe>
                    </div>

                    <div class="flex-grow-1">
                        <strong>{{ $video->title }}</strong>
                        <div class="text-muted small">
                            الحالة: {{ $video->status }}
                        </div>
                    </div>

                    <div class="actions">
                        <a href="#"><i class="fas fa-pen"></i></a>
                        <a href="#"><i class="fas fa-trash text-danger"></i></a>
                    </div>
                </div>
            @endforeach
        @endforeach
    @empty
        <div class="text-center text-muted">لا يوجد فيديوهات بعد</div>
    @endforelse
</div>
</body>
</html>
