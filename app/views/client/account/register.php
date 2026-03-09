<div class="login-wrapper">
    <form class="login-box" method="POST" action="">

        <div class="login-title">
            <h3>Đăng ký</h3>
            <span>Aroma Perfume Oil</span>
        </div>
        <?php if (!empty($errors['sendMail'])) echo "<p style='color:red;'>{$errors['sendMail']}</p>"; ?>
        <?php if (!empty($_SESSION['step']) && $_SESSION['step'] === 'verify'): ?>
        
        <div class="form-group mb-3">
            <lable class="lable-top" for="code">Nhập mã xác thực:</lable>
            <input type="text" id="code" name="code" class="form-control" />
            <?php if (!empty($errors['verify'])): ?>
            <div class="text-danger mt-1"><?= $errors['verify'] ?></div>
            <?php endif; ?>
        </div>

        <button name="verify" class="login-btn">Xác minh</button>
        <div class="login-footer">
            <p><button class="btn-a" name="cancel_verify">Trở về trang chính</button></p>
        </div>

        <?php else: ?>

        <!-- Họ tên -->
        <div class="form-group mb-3">
            <label>Họ và tên</label>
            <input type="text" name="fullname" class="form-control"
                value="<?= htmlspecialchars($_POST['fullname'] ?? '') ?>"
                placeholder="Nhập họ và tên">
            <?php if (!empty($errors['fullname'])): ?>
                <small class="text-danger"><?= $errors['fullname'] ?></small>
            <?php endif; ?>
        </div>

        <!-- Email -->
        <div class="form-group mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control"
                value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                placeholder="Nhập email">
            <?php if (!empty($errors['email'])): ?>
                <small class="text-danger"><?= $errors['email'] ?></small>
            <?php endif; ?>
        </div>

        <!-- Phone -->
        <div class="form-group mb-3">
            <label>Số điện thoại</label>
            <input type="text" name="phone" class="form-control"
                value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>"
                placeholder="Nhập số điện thoại">
            <?php if (!empty($errors['phone'])): ?>
                <small class="text-danger"><?= $errors['phone'] ?></small>
            <?php endif; ?>
        </div>

        <!-- Password -->
        <div class="form-group mb-3">
            <label>Mật khẩu</label>
            <input type="password" name="password" class="form-control"
                placeholder="Nhập mật khẩu">
            <?php if (!empty($errors['password'])): ?>
                <small class="text-danger"><?= $errors['password'] ?></small>
            <?php endif; ?>
        </div>

        <!-- Confirm -->
        <div class="form-group mb-3">
            <label>Xác nhận mật khẩu</label>
            <input type="password" name="confirm_password" class="form-control"
                placeholder="Nhập lại mật khẩu">
        </div>

        <button type="submit" name="register" class="login-btn">ĐĂNG KÝ</button>

        <div class="login-footer">
            <p>Đã có tài khoản? <a href="<?= BASE_URL ?>/login">Đăng nhập</a></p>
        </div>

        <?php endif; ?>

    </form>
</div>

