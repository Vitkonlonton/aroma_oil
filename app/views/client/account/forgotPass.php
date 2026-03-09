<div class="login-wrapper">
    <form class="login-box" method="POST" action="">

        <div class="login-title">
            <h3>Đặt lại mật khẩu</h3>
            <span>Aroma Perfume Oil</span>
        </div>

        <?php if (!empty($errors['sendMail'])) echo "<p style='color:red;'>{$errors['sendMail']}</p>"; ?>
        <?php if (!empty($_SESSION['step']) && $_SESSION['step'] === 'verify'): ?>

            <div class="form-group mb-3">
                <label>Nhập mã xác thực:</label>
                <input 
                    type="text"
                    id="code" 
                    name="code"
                    class="form-control"
                >
                <?php if (!empty($errors['verify'])): ?>
                <div class="text-danger mt-1"><?= $errors['verify'] ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group mb-3">
                <label>Mật Khẩu:</label>
                <input type="password" name="password" class="form-control">
            </div>

            <div class="form-group mb-3">
                <label>Xác nhận Mật Khẩu:</label>
                <input type="password" name="confirm_password" class="form-control">
                <?php if (!empty($errors['password'])): ?>
                <div class="col text-danger mt-1"><?= $errors['password'] ?></div>
                <?php endif; ?>
            </div>

            <button type="submit" name="resetPass" class="login-btn">Đặt Lại Mật Khẩu</button>
            
        <?php else: ?>

            <p>Vui lòng nhập email mà bạn đã dùng đăng ký thành viên, để nhận mật khẩu đăng nhập mới.</p>

            <div class="form-group mb-3">
                <label>Địa chỉ email của bạn:</label>
                <input type="text" name="email" class="form-control">
                <?php if (!empty($errors['email'])): ?>
                <div class="col text-danger"><?= $errors['email'] ?></div>
                <?php endif; ?>
            </div>

            <button type="submit" name="send_email" class="login-btn">Gửi</button>
            <div class="login-footer">
                <p>Quay lại trang đăng nhập? <a href="<?= BASE_URL ?>/login">Đăng nhập</a></p>
            </div>
            
        <?php endif; ?>

    </form>
</div>