<div class="container-xxl d-flex">

    <div class="sidebar-profile">
        <h3>TÀI KHOẢN</h3>
        <ul>
            <li class="active"><a href="<?= BASE_URL ?>/my_user">Hồ sơ của tôi</a></li>
            <li><a href="<?= BASE_URL ?>/my_order">Đơn đặt hàng</a></li>
            <li><a href="<?= BASE_URL ?>/my_change_password">Đổi mật khẩu</a></li>
            <li><a href="<?= BASE_URL ?>/logout">Đăng xuất</a></li>
        </ul>
    </div>

    <div class="content">
        <div class="card">

            <!-- HEADER -->
            <div class="card-header">
                <h3>THÔNG TIN HỒ SƠ</h3>
            </div>

            <form action="" method="post">
                <!-- BODY -->
                <div class="card-body">

                    <div class="form-group">
                        <label>Họ tên:</label>
                        <input type="text"
                            name="fullname"
                            class="form-control"
                            value="<?= htmlspecialchars($user['full_name']) ?>">
                        <?php if(!empty($errors['full_name'])): ?>
                            <small class="text-danger"><?= $errors['fullname'] ?></small>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label>Email:</label>
                        <input type="email"
                            name="email"
                            class="form-control"
                            value="<?= htmlspecialchars($user['email']) ?>">
                        <?php if(!empty($errors['email'])): ?>
                            <small class="text-danger"><?= $errors['email'] ?></small>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label>Số điện thoại:</label>
                        <input type="text"
                            name="phone"
                            class="form-control"
                            value="<?= htmlspecialchars($user['phone']) ?>">
                        <?php if(!empty($errors['phone'])): ?>
                            <small class="text-danger"><?= $errors['phone'] ?></small>
                        <?php endif; ?>
                    </div>

                </div>

                <!-- FOOTER -->
                <div class="card-footer">
                    <button type="submit" class="btn-primary" name="update">
                        Cập nhật thông tin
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
