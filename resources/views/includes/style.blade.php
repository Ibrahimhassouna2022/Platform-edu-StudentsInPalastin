    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&family=Noto+Naskh+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">
 
    
    <style>
        :root {
            --primary-dark: #143961ff; /* تم التحديث: كحلي ليلي غامق */
            --accent-green: #9bce4e;
            --bg-body: #f4f6f9;
        }

        body {
            background-color: var(--bg-body) !important; /* فرض اللون بقوة */
            font-family: 'Cairo', sans-serif !important;
            color: #333;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* إصلاح الهيدر والفوتر */
        header, footer {
            flex-shrink: 0;
        }
        
        /* المحتوى الممتد */
        .content-wrapper {
            flex-grow: 1;
            width: 100%;
        }

        /* تحسينات عامة للأزرار لتتناسب مع الثيم */
        .btn-primary {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
        }
        .btn-primary:hover {
            background-color: #000;
            border-color: #000;
        }
    </style>