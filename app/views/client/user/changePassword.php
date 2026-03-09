<div class="container-xxl d-flex">

    <!-- SIDEBAR -->
    <div class="sidebar-profile">
        <h3>TÀI KHOẢN</h3>
        <ul>
            <li><a href="<?= BASE_URL ?>/my_user">Hồ sơ của tôi</a></li>
            <li><a href="<?= BASE_URL ?>/my_order">Đơn đặt hàng</a></li>
            <li class="active">
                <a href="<?= BASE_URL ?>/my_change_password">Đổi mật khẩu</a>
            </li>
            <li><a href="<?= BASE_URL ?>/logout">Đăng xuất</a></li>
        </ul>
    </div>

    <!-- CONTENT -->
    <div class="content">
        <div class="card">

            <!-- HEADER -->
            <div class="card-header">
                <h3>ĐỔI MẬT KHẨU</h3>
            </div>

            <form method="POST">
                <!-- BODY -->
                <div class="card-body">

                    <!-- Mật khẩu cũ -->
                    <div class="form-group">
                        <label>Mật khẩu hiện tại:</label>
                        <input type="password" name="old_password" class="form-control">

                        <?php if(!empty($errors['old_password'])): ?>
                            <small class="text-danger">
                                <?= $errors['old_password'] ?>
                            </small>
                        <?php endif; ?>
                    </div>

                    <!-- Mật khẩu mới -->
                    <div class="form-group">
                        <label>Mật khẩu mới:</label>
                        <input type="password" name="new_password" class="form-control">

                        <?php if(!empty($errors['new_password'])): ?>
                            <small class="text-danger">
                                <?= $errors['new_password'] ?>
                            </small>
                        <?php endif; ?>
                    </div>

                    <!-- Nhập lại mật khẩu -->
                    <div class="form-group">
                        <label>Xác nhận mật khẩu:</label>
                        <input type="password" name="confirm_password" class="form-control">

                        <?php if(!empty($errors['confirm_password'])): ?>
                            <small class="text-danger">
                                <?= $errors['confirm_password'] ?>
                            </small>
                        <?php endif; ?>
                    </div>

                </div>

                <!-- FOOTER -->
                <div class="card-footer">
                    <button type="submit" name="change_password" class="btn-primary">
                        Đổi mật khẩu
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

<?php if(!empty($success)): ?>
<script>
    alert("<?= $success ?>");
</script>
<?php endif; ?>