document.addEventListener('DOMContentLoaded', function() {
    
    // أزرار الاشتراك
    document.querySelectorAll('.subscribe-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            alert('سيتم توجيهك إلى صفحة الدفع (Bank of Palestine)');
            // window.location.href = "/pay";
        });
    });

    // زر الهيرو
    document.querySelector('.hero-start').addEventListener('click', function() {
        document.querySelector('#books').scrollIntoView({
            behavior: "smooth"
        });
    });

    // تمرير سلس للروابط
    document.querySelectorAll('.nav-links a').forEach(link => {
        link.addEventListener('click', e => {
            e.preventDefault();
            document.querySelector(link.getAttribute('href')).scrollIntoView({
                behavior: "smooth"
            });
        });
    });

});
// فحص بسيط لحقول الإدخال + تأثيرات
document.addEventListener("DOMContentLoaded", function () {
    const inputs = document.querySelectorAll("input");

    inputs.forEach(input => {
        input.addEventListener("focus", () => {
            input.style.backgroundColor = "#f0f6ff";
        });

        input.addEventListener("blur", () => {
            input.style.backgroundColor = "white";
        });
    });
});

