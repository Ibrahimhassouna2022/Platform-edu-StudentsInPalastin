<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>رفع فيديو</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#0f172a;color:#fff;font-family:Cairo}
.card{background:#1e293b;border-radius:16px}
</style>
</head>

<body>
<div class="container py-5">
<div class="row justify-content-center">
<div class="col-md-7">

<div class="card p-4">
<h4 class="mb-4 text-center">⬆️ رفع فيديو جديد</h4>

<form id="uploadForm">
@csrf

<div class="mb-3">
<label>عنوان الفيديو</label>
<input type="text" name="title" class="form-control" required>
</div>

<div class="mb-3">
<label>الكورس</label>
<select name="course_id" class="form-control" required>
<option disabled selected>اختر</option>
@foreach($courses as $course)
<option value="{{ $course->id }}">{{ $course->title }}</option>
@endforeach
</select>
</div>

<div class="mb-3">
<label>ملف الفيديو</label>
<input type="file" name="video" class="form-control" accept="video/*" required>
</div>

<button class="btn btn-success w-100">بدء الرفع</button>
</form>

</div>
</div>
</div>
</div>

<script>
document.getElementById('uploadForm').addEventListener('submit', async e => {
    e.preventDefault();

    const file = document.querySelector('input[name="video"]').files[0];
    if(!file){ alert('اختر فيديو'); return; }

    const data = new FormData(e.target);

    // 1️⃣ إنشاء فيديو على Bunny
    const res = await fetch("{{ route('teacher.videos.create') }}", {
        method:'POST',
        body:data
    });

    const result = await res.json();
    if(!res.ok){ alert('فشل الإنشاء'); return; }

    // 2️⃣ رفع مباشر إلى Bunny
    const upload = await fetch(result.upload_url, {
        method:'PUT',
        body:file
    });

    if(!upload.ok){ alert('فشل الرفع'); return; }

    alert('تم رفع الفيديو بنجاح، جاري المعالجة...');
    window.location.href = "{{ route('teacher.videos') }}";
});
</script>

</body>
</html>
