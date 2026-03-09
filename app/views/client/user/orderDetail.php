<?php
$statusLabels = [
    0 => 'Chưa xác nhận',
    1 => 'Đã xác nhận',
    2 => 'Đang giao hàng',
    3 => 'Đã hoàn thành',
    4 => 'Hủy đơn hàng',
];
$statusClasses = [
    0 => 'status-pending',      // Chưa xác nhận
    1 => 'status-confirmed',    // Đã xác nhận
    2 => 'status-shipping',     // Đang giao hàng
    3 => 'status-completed',    // Đã hoàn thành
    4 => 'status-cancelled',    // Hủy đơn hàng
];
?>

<div class="container-xxl d-flex">
    <!-- Sidebar -->
    <div class="sidebar-profile">
        <h3>TÀI KHOẢN</h3>
        <ul>
            <li><a href="<?= BASE_URL ?>/my_user">Hồ sơ của tôi</a></li>
            <li class="active"><a href="<?= BASE_URL ?>/my_order">Đơn đặt hàng</a></li>
            <li><a href="<?= BASE_URL ?>/my_change_password">Đổi mật khẩu</a></li>
            <li><a href="<?= BASE_URL ?>/logout">Đăng xuất</a></li>
        </ul>
    </div>

    <!-- Content -->
    <div class="content">
        <div class="card">

            <div class="card-header">
                <h3>CHI TIẾT ĐƠN HÀNG</h3>
            </div>

            <div class="card-body">
                <div class="order-info">
                    <strong>Mã đơn hàng:</strong>
                    #<?= $bill['id'] ?>
                </div>
                <div class="order-info">
                    <strong>Ngày đặt:</strong>
                    <?= date('Y-m-d H:i:s', strtotime($bill['created_at'])) ?>
                </div>
                <div class="order-info">
                    <strong>Người nhận:</strong>
                    <?= $customer['full_name'] ?>
                </div>
                <div class="order-info">
                    <strong>Số điện thoại:</strong>
                    <?= $customer['phone'] ?>
                </div>
                <div class="order-info">
                    <strong>Email:</strong>
                    <?= $customer['email'] ?>
                </div>
                <div class="order-info">
                    <strong>Địa chỉ giao hàng:</strong>
                    <?= $customer['street_address'].', Phường '. $customer['district'] .', Thành Phố '. $customer['city']?>
                </div>
                <div class="order-info">
                    <strong>Sản phẩm:</strong>
                </div>

                <table class="order-table">
                    <thead>
                        <tr>
                            <th>Ảnh</th>
                            <th>Tên sản phẩm</th>
                            <th>Giá</th>
                            <th>Số lượng</th>
                            <th>Thành tiền</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach($details as $item): ?>
                        <tr>
                            <td class="product-img">
                                <img src="<?= BASE_URL ?>/public/assets/img/product/<?= $item['image'] ?>">
                            </td>

                            <td><?= htmlspecialchars($item['name']) ?></td>

                            <td>
                                <?= number_format($item['price'],0,',','.') ?>đ
                            </td>

                            <td><?= $item['quantity'] ?></td>

                            <td>
                                <?= number_format($item['price']*$item['quantity'],0,',','.') ?>đ
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div class="order-summary">

                    <div class="summary-row">
                        <strong>Tổng tiền hàng:</strong>
                        <span><?= number_format($bill['subtotal'],0,',','.') ?>đ</span>
                    </div>

                    <div class="summary-row">
                        <strong>Phí giao hàng:</strong>
                        <span><?= number_format($bill['shipping_fee'],0,',','.') ?>đ</span>
                    </div>

                    <div class="summary-row total">
                        <strong>Tổng thanh toán:</strong>
                        <span>
                            <?= number_format($bill['total'],0,',','.') ?>đ
                        </span>
                    </div>

                </div>
                
            </div>

        </div>      

    </div>

</div>

<?php if(!empty($success)): ?>
<script>
    alert("<?= $success ?>");
</script>
<?php endif; ?>
