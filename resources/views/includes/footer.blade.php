  <style>
    footer {
        background-color: #1a1e29;
        color: #e0e0e0;
        padding: 60px 0 20px;
        font-family: 'Cairo', sans-serif;
        border-top: 4px solid #9bce4e; /* خط أخضر علوي للربط البصري */
    }
    .footer-content {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 40px;
        margin-bottom: 40px;
    }
    .footer-column h3 {
        color: #fff;
        font-size: 1.2rem;
        font-weight: 700;
        margin-bottom: 20px;
        position: relative;
        padding-bottom: 10px;
    }
    .footer-column h3::after {
        content: '';
        position: absolute;
        bottom: 0;
        right: 0;
        width: 50px;
        height: 2px;
        background-color: #9bce4e;
    }
    .footer-column p {
        line-height: 1.8;
        font-size: 0.95rem;
        color: #b0b3b8;
    }
    
    /* روابط الفوتر */
    .footer-links {
        list-style: none;
        padding: 0;
    }
    .footer-links li {
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .footer-links li i {
        color: #9bce4e;
        font-size: 0.9rem;
        width: 20px;
        text-align: center;
    }
    .footer-links a {
        color: #b0b3b8;
        text-decoration: none;
        transition: 0.3s;
    }
    .footer-links a:hover {
        color: #fff;
        transform: translateX(-5px); /* حركة بسيطة لليسار */
    }

    /* أيقونات التواصل */
    .social-links {
        display: flex;
        gap: 15px;
        margin-top: 20px;
    }
    .social-links a {
        width: 40px;
        height: 40px;
        background-color: rgba(255,255,255,0.05);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 1.1rem;
        transition: 0.3s;
        text-decoration: none;
    }
    .social-links a:hover {
        background-color: #9bce4e;
        color: #1a1e29;
        transform: translateY(-3px);
    }

    /* الحقوق */
    .copyright {
        border-top: 1px solid rgba(255,255,255,0.1);
        padding-top: 20px;
        text-align: center;
        font-size: 0.9rem;
        color: #ccd0d5;
    }
</style>

<footer id="contact">
    <div class="container">
        <div class="footer-content">
            {{-- العمود الأول: نبذة --}}
            <div class="footer-column">
                <h3>منصة التعليم</h3>
                <p>منصة تعليمية متخصصة في تدريس اللغة العربية لمنهج التوجيهي الفلسطيني، نسعى لتقديم تجربة تعليمية ممتعة وشاملة.</p>
                <div class="social-links">
                    <a href="#" title="فيسبوك"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" title="واتساب"><i class="fab fa-whatsapp"></i></a>
                    <a href="#" title="تيليجرام"><i class="fab fa-telegram"></i></a>
                    <a href="#" title="يوتيوب"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            
            {{-- العمود الثاني: روابط --}}
            <div class="footer-column">
                <h3>روابط سريعة</h3>
                <ul class="footer-links">
                    <li><i class="fas fa-home"></i><a href="{{ url('/') }}">الرئيسية</a></li>
                    <li><i class="fas fa-user-tie"></i><a href="#about">عن الأستاذ</a></li>
                    <li><i class="fas fa-book"></i><a href="#books">الكتب المتاحة</a></li>
                    <li><i class="fas fa-headset"></i><a href="#contact">الدعم الفني</a></li>
                </ul>
            </div>
            
            {{-- العمود الثالث: معلومات الاتصال --}}
            <div class="footer-column">
                <h3>تواصل معنا</h3>
                <ul class="footer-links">
                    <li><i class="fas fa-map-marker-alt"></i> <span>فلسطين - القدس</span></li>
                    <li><i class="fas fa-phone-alt"></i> <span>0599xxxxxx</span></li>
                    <li><i class="fas fa-envelope"></i> <span>info@example.com</span></li>
                    <li><i class="fas fa-clock"></i> <span>يومياً: 10 ص - 10 م</span></li>
                </ul>
            </div>
        </div>
        
        <div class="copyright">
            <p>جميع الحقوق محفوظة &copy; {{ date('Y') }} منصة التعليم <span style="color: #9bce4e;">|</span> تم التطوير بأحدث التقنيات</p>
        </div>
    </div>
</footer>