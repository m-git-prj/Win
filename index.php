<?php 
include './inc/db.php';
include './inc/form.php';
include './inc/select.php';
include './inc/db_close.php';
?>

<?php include './parts/header.php'; ?>

<div class="container">
    <div class="col-md-7 p-lg-5 mx-auto my-5 text-center">
        <h1 class="display-4 fw-normal">ادخل السحب واربح معنا 🎉!</h1>
        <p class="lead fw-normal">الوقت المتبقي على فتح التسجيل</p>
        <!-- عداد الوقت -->
        <h3 id="countdown"></h3>
    </div>
</div>

<!-- خطوات بسيطة للتوضيح -->
<ul class="list-group list-group-flush mx-auto" style="max-width: 500px;">
    <li class="list-group-item text-start">✍️ أدخل اسمك وبريدك الإلكتروني</li>
    <li class="list-group-item text-start">🎫 ادخل تلقائيًا في السحب</li>
    <li class="list-group-item text-start">🏆 اربح جوائز قيمة</li>
</ul>

<!-- نموذج التسجيل -->
<form class="mt-5 mx-auto" style="max-width: 500px;" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST" >
    <h3 class="text-center">الرجاء أدخل معلوماتك</h3>

    <div class="form-floating mb-3">
        <input type="text" class="form-control <?php echo $errors['firstNameError'] ? 'is-invalid' : ''; ?>"
            id="firstName" name="firstName" placeholder="الاسم الأول"
            value="<?php echo htmlspecialchars($firstName); ?>">
        <label for="firstName">الاسم الأول</label>
        <div class="invalid-feedback">
            <?php echo $errors['firstNameError']; ?>
        </div>
    </div>

    <div class="form-floating mb-3">
        <input type="text" class="form-control <?php echo $errors['lastNameError'] ? 'is-invalid' : ''; ?>"
            id="lastName" name="lastName" placeholder="الاسم الأخير"
            value="<?php echo htmlspecialchars($lastName); ?>">
        <label for="lastName">الاسم الأخير</label>
        <div class="invalid-feedback">
            <?php echo $errors['lastNameError']; ?>
        </div>
    </div>

    <div class="form-floating mb-3">
        <input type="text" class="form-control <?php echo $errors['emailError'] ? 'is-invalid' : ''; ?>"
            id="email" name="email" placeholder="البريد الإلكتروني"
            value="<?php echo htmlspecialchars($email); ?>">
        <label for="email">البريد الإلكتروني</label>
        <div class="invalid-feedback">
            <?php echo $errors['emailError']; ?>
        </div>
    </div>
    
    <div class="d-grid gap-2">
        <input type="submit" name="submit" value="إرسال" class="btn btn-primary"/>
    </div>
</form>

<?php include './parts/footer.php'; ?>

<!-- عرض عدد المشاركين -->
<div class="text-center my-3 fw-bold fs-5" id="participants-count">
    عدد المشتركين الحالي: <?php echo count($users); ?>
</div>

<!-- زر اختيار الفائز + إعادة السحب -->
<div class="d-grid gap-2 col-6 mx-auto my-5 text-center">
    <button type="button" id="winner-btn" class="btn btn-success d-none">
        اختيار الرابح 🎯
    </button>
    <button type="button" id="reset-btn" class="btn btn-warning d-none">
        إعادة السحب 🔄
    </button>
</div>

<!-- مكان عرض الفائز -->
<div class="text-center my-3 fw-bold fs-4 winner-box" id="winner-display" style="display: none;">
    الفائز : <span id="winner-name-below" class="winner-glow"></span>
</div>

<!-- نافذة (Modal) للفائز -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content text-center p-4">
        <h2 id="winner-name-modal" class="winner-glow"></h2>
    </div>
  </div>
</div>

<!-- عناصر المشاركين (مخفية) -->
<div class="d-none">
<?php foreach($users as $user): ?>
    <div class="user-item">
        <?php echo htmlspecialchars($user['firstName']); ?> <?php echo htmlspecialchars($user['lastName']); ?>
    </div>
<?php endforeach; ?>
</div>

<!-- بطاقات المشاركين (اختياري - مخفية) -->
<div class="row row-cols-1 row-cols-md-3 g-4 p-5 d-none">
    <?php foreach($users as $user): ?>
    <div class="col">
        <div class="card my-2 bg-light">
            <div class="card-body">
                <h5 class="card-title text-center"><?php echo htmlspecialchars($user['firstName']); ?> <?php echo htmlspecialchars($user['lastName']); ?></h5>
                <h6 class="card-subtitle mb-2 text-muted text-center"><?php echo htmlspecialchars($user['email']); ?></h6>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- شاشة الانتظار (Loader) -->
<div id="loader-overlay" style="display:none; align-items:center; justify-content:center; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.8); z-index:1050;">
    <canvas id="circularLoader" width="200" height="200"></canvas>
</div>

<!-- مكتبة confetti -->
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.5.1/dist/confetti.browser.min.js"></script>