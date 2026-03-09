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
            <li  class="active"><a href="<?= BASE_URL ?>/my_order">Đơn đặt hàng</a></li>
            <li><a href="<?= BASE_URL ?>/my_change_password">Đổi mật khẩu</a></li>
            <li><a href="<?= BASE_URL ?>/logout">Đăng xuất</a></li>
        </ul>
    </div>

    <!-- Content -->
    <div class="content">

        <div class="card">

            <!-- HEADER -->
            <div class="card-header">
                <h3>LỊCH SỬ ĐƠN ĐẶT HÀNG</h3>
            </div>

            <!-- BODY -->
            <div class="card-body">

                <?php if(empty($bills)): ?>
                    <p class="text-center">Bạn chưa có đơn hàng nào.</p>
                <?php else: ?>

                <div class="table-responsive">
                    <table class="table-order">
                        <thead>
                            <tr>
                                <th>Mã đơn</th>
                                <th>Ngày đặt</th>
                                <th>Sản phẩm</th>
                                <th>Tổng tiền</th>
                                <th>Thanh toán</th>
                                <th>Trạng thái</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach($bills as $bill): ?>
                                <tr>
                                    <td>#<?= $bill['id'] ?></td>

                                    <td>
                                        <?= date('d/m/Y', strtotime($bill['created_at'])) ?>
                                    </td>

                                    <td class="order-products">

                                        <?php foreach($bill['details'] as $item): ?>
                                            <div class="product-item">
                                                <?= htmlspecialchars($item['name']) ?>
                                                <strong>(x<?= $item['quantity'] ?>)</strong>
                                            </div>
                                        <?php endforeach; ?>

                                    </td>

                                    <td class="price">
                                        <?= number_format($bill['total'],0,',','.') ?>đ
                                    </td>

                                    <td>
                                        <?= $bill['payment_method'] ?? "COD" ?>
                                    </td>

                                    <td>
                                        <span class="status <?= $statusClasses[$bill['status']] ?>">
                                            <?= $statusLabels[$bill['status']] ?>
                                        </span>
                                    </td>

                                    <td>
                                        <a href="<?= BASE_URL ?>/my_order_detail/<?= $bill['id'] ?>"
                                            class="btn-view">
                                            Xem chi tiết
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                    </table>
                </div>

                <?php endif; ?>

            </div>

        </div>

    </div>
</div>

<?php if(!empty($success)): ?>
<script>
    alert("<?= $success ?>");
</script>
<?php endif; ?>
