<div class="login-wrapper">
    <form class="login-box" method="POST" action="">
        
        <div class="login-title">
            <h3>Đăng nhập</h3>
            <span>Aroma Perfume Oil</span>
        </div>

        <div class="form-group mb-3">
            <label>Số điện thoại</label>
            <input 
                type="text"
                name="phone"
                class="form-control"
                placeholder="Nhập số điện thoại"
                pattern="[0-9]{10}"
                required
            >
        </div>

        <div class="form-group mb-3">
            <label>Mật khẩu</label>
            <input type="password" name="password" class="form-control" placeholder="Nhập mật khẩu" required>
            <div class="login-footer">
                <p><a href="<?= BASE_URL ?>/forgotPass">Quên mật khẩu?</a></p>
            </div>
        </div>

        <button type="submit" class="login-btn">ĐĂNG NHẬP</button>

        <div class="login-footer">
            <p>Chưa có tài khoản? <a href="<?= BASE_URL ?>/register">Đăng ký</a></p>
        </div>

    </form>
</div>

<?php if (!empty($message)): ?>
<script>
    alert("<?= $message ?>");
</script>
<?php endif; ?>