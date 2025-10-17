var countDownDate = new Date("Sep 28, 2025 13:00:00").getTime();

var x = setInterval(function() {
    var counter = document.querySelector("#countdown");
    if (!counter) return; // حماية لو العنصر غير موجود

    var now = new Date().getTime();
    var distance = countDownDate - now;

    var days = Math.floor(distance / (1000 * 60 * 60 * 24));
    var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    var seconds = Math.floor((distance % (1000 * 60)) / 1000);

    // عرض القيم (لو انتهى الوقت تظهر رسالة)
    if (distance >= 0) {
        counter.innerHTML = days + " يوم " + hours + " ساعة " 
            + minutes + " دقيقة " + seconds + " ثانية ";
    } else {
        counter.innerHTML = "⏰ انتهى التسجيل في السحب";
    }

    // تغيير اللون حسب الوقت المتبقي
    if (distance > 3600000) { // أكثر من ساعة
        counter.style.color = "green";
    } else if (distance > 300000) { // أقل من ساعة (أقل من 5 دقائق؟ هذه القيمة 300000 = 5 دقائق)
        counter.style.color = "orange";
    } else {
        counter.style.color = "red";
    }

    // إذا انتهى الوقت: يوقف العداد ويظهر زر اختيار الفائز
    if (distance < 0) {
        clearInterval(x);
        counter.classList.add("expired");
        counter.innerHTML = "⏰ انتهى التسجيل في السحب";

        var winnerBtn = document.getElementById("winner-btn");
        if (winnerBtn) winnerBtn.classList.remove("d-none");

        // إغلاق / تعطيل قسم التسجيل لو موجود
        let registerSection = document.getElementById("register-section");
        if (registerSection) {
            registerSection.innerHTML = "<div class='alert alert-danger text-center'>انتهى وقت التسجيل 🚫</div>";
        }
    }
}, 1000);


// =========================
// عند تحميل الصفحة
// =========================
document.addEventListener('DOMContentLoaded', function() {
    const winnerBtn = document.getElementById('winner-btn');
    const resetBtn = document.getElementById('reset-btn');
    const loaderOverlay = document.getElementById('loader-overlay');

    let selectedWinner = null; // لحفظ الفائز حتى ما يتغير عند الضغط مرة ثانية

    // حماية: لو ما في زر الفائز، ما نفعل الأحداث
    if (winnerBtn) {
        winnerBtn.addEventListener('click', function() {
            const users = document.querySelectorAll('.user-item'); // جميع المشتركين
            const winnerDisplay = document.getElementById('winner-display');
            const winnerNameBelow = document.getElementById('winner-name-below');
            const winnerNameModal = document.getElementById('winner-name-modal');

            // إذا ما فيه مشاركين
            if (!users || users.length === 0) {
                if (winnerDisplay) {
                    winnerDisplay.style.display = 'block';
                    if (winnerNameBelow) winnerNameBelow.textContent = 'لا يوجد مشتركين حاليًا.';
                }
                return;
            }

            // لو فيه فائز محفوظ مسبقاً
            if (selectedWinner) {
                if (winnerNameModal) {
                    winnerNameModal.textContent = '🎉 ' + selectedWinner + ' 🎉';
                    winnerNameModal.classList.add("winner-glow");
                }
                // عرض المودال لو موجود bootstrap
                if (document.getElementById('exampleModal') && typeof bootstrap !== 'undefined') {
                    const myModal = new bootstrap.Modal(document.getElementById('exampleModal'));
                    myModal.show();
                }
                return;
            }

            // إظهار شاشة الانتظار (Loader) لو موجودة
            if (loaderOverlay) loaderOverlay.style.display = 'flex';

            // رسم الدائرة (Loader Progress) - تأكد من وجود العنصر canvas
            var canvas = document.getElementById('circularLoader');
            var sim;
            if (canvas && canvas.getContext) {
                var ctx = canvas.getContext('2d');
                var al = 0;              // يبدأ من 0%
                var start = 4.72;        // زاوية البداية للرسم
                var cw = ctx.canvas.width;
                var ch = ctx.canvas.height;
                sim = setInterval(function() {
                    var diff = ((al / 100) * Math.PI * 2 * 10).toFixed(2);
                    ctx.clearRect(0, 0, cw, ch);
                    ctx.lineWidth = 17;
                    ctx.fillStyle = '#4285f4';
                    ctx.strokeStyle = "#4285f4";
                    ctx.textAlign = "center";
                    ctx.font = "28px monospace";
                    ctx.fillText(Math.floor(al) + '%', cw * .52, ch * .5 + 5, cw + 12);
                    ctx.beginPath();
                    ctx.arc(100, 100, 75, start, diff / 10 + start, false);
                    ctx.stroke();
                    if (al >= 100) {
                        clearInterval(sim);
                    }
                    al++;
                }, 25); // كل 25 ملي ثانية يزيد 1%
            }

            // بعد 3 ثواني يختار الفائز
            setTimeout(function() {
                if (sim) clearInterval(sim); // يوقف التحميل

                const randomIndex = Math.floor(Math.random() * users.length);
                selectedWinner = users[randomIndex].textContent.trim();

                if (loaderOverlay) loaderOverlay.style.display = 'none'; // يخفي الـ loader

                // عرض الفائز داخل المودال (بدون "يا")
                if (winnerNameModal) {
                    winnerNameModal.textContent = '🎉 مبروك ' + selectedWinner + ' 🎉';
                    winnerNameModal.classList.add("winner-glow");
                }

                // تحديث النص تحت الزر (عرض إضافي بدون "يا")
                if (winnerDisplay) {
                    winnerDisplay.style.display = 'block';
                    if (winnerNameBelow) winnerNameBelow.textContent = selectedWinner + ' 🎉';
                }

                // confetti احتفالي (لو مكتبة confetti محمّلة)
                if (typeof confetti === 'function') {
                    confetti({
                        particleCount: 150,
                        spread: 80,
                        origin: { y: 0.6 }
                    });
                }

                // فتح المودال لو موجود bootstrap
                if (document.getElementById('exampleModal') && typeof bootstrap !== 'undefined') {
                    const myModal = new bootstrap.Modal(document.getElementById('exampleModal'));
                    myModal.show();
                }

                // إظهار زر إعادة السحب لو موجود
                if (resetBtn) resetBtn.classList.remove("d-none");
            }, 3000);
        });
    }

    // إعادة السحب (يمسح الفائز ويرجع من جديد)
    if (resetBtn) {
        resetBtn.addEventListener('click', function() {
            selectedWinner = null;
            var wd = document.getElementById('winner-display');
            if (wd) wd.style.display = "none";
        });
    }
});
