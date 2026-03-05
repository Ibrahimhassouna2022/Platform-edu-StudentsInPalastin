<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'منصة التعليم')</title>
  
    @include('includes.style')
    
    <style>
        /* تنسيقات عامة للموقع لضمان الانسجام */
        body {
            background-color: #f4f6f9; /* لون خلفية موحد لكافة الصفحات */
            font-family: 'Cairo', sans-serif;
            color: #333;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* جعل المحتوى يتمدد لملء الفراغ ودفع الفوتر للأسفل */
        main, .content-wrapper {
            flex: 1;
        }
    </style>

    @stack('style')
 </head>

<body>

    @include('includes.header')
    
    <!-- تغليف المحتوى لضمان التنسيق -->
    <div class="content-wrapper">
        @yield('content')
    </div>
    
    @include('includes.footer')

    @include('includes.js')
    @stack('js')
</body>
</html>
