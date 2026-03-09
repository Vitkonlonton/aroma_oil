<h2 class="mb-4">Danh sách đơn hàng đang xử lý</h2>

<table class="table table-bordered align-middle">
<thead class="table-light">
<tr>
    <th>#</th>
    <th>Khách hàng</th>
    <th>Liên hệ</th>
    <th>Tổng tiền</th>
    <th>Ngày đặt</th>
    <th>Trạng thái</th>
    <th width="150">Hành động</th>
</tr>
</thead>

<tbody>
<?php foreach($orders as $o): ?>
<tr>

<td>#<?= $o['id'] ?></td>

<td>
    <strong><?= htmlspecialchars($o['full_name']) ?></strong><br>
    <?= htmlspecialchars($o['email']) ?>
</td>

<td>
    <?= htmlspecialchars($o['phone']) ?><br>
    <small><?= htmlspecialchars($o['dia_chi'] ?? "") ?></small>
</td>

<td class="text-danger fw-bold">
    <?= number_format($o['total']) ?>đ
</td>

<td>
    <?= date('d/m/Y H:i', strtotime($o['created_at'])) ?>
</td>

<!-- STATUS -->
<td>
<form method="post">

    <input type="hidden" name="id" value="<?= $o['id'] ?>">

    <select name="status"
            class="form-select form-select-sm"
            onchange="this.form.submit()"
            <?= ($o['status'] == 3 || $o['status'] == 4) ? 'disabled' : '' ?>>

        <?php foreach ($status_options as $value => $label): ?>

            <?php if ($value >= $o['status']): ?>
                <option value="<?= $value ?>"
                    <?= $value == $o['status'] ? 'selected' : '' ?>>
                    <?= $label ?>
                </option>
            <?php endif; ?>

        <?php endforeach; ?>

    </select>

    <input type="hidden" name="update_status">

</form>
</td>

<td>

<form method="post" class="d-inline">
    <input type="hidden" name="id" value="<?= $o['id'] ?>">
    <button name="detail" class="btn btn-primary btn-sm">Xem chi tiết</button>
    <!-- <button name="delete" class="btn btn-danger btn-sm"
    onclick="return confirm('Xóa sản phẩm?')">🗑️</button> -->
</form>

</td>

</tr>
<?php endforeach ?>
</tbody>
</table>

<?php if (!empty($message)): ?>
<script>
    alert("<?= $message ?>");
</script>
<?php endif; ?>

<?php if($isModal ): ?>

<?php 
$customer = $detailModal['customer'];
$details  = $detailModal['details'];
?>

<div class="modal show d-block">
<div class="modal-dialog modal-lg">

<form method="post" class="modal-content">

<div class="modal-header">
    <h5>Chi tiết hóa đơn</h5>
    <button type="submit" name="close_modal" class="btn-close"></button>
</div>

<div class="modal-body">

<div class="order-info">
<strong>Mã đơn hàng:</strong>
#<?= $detailModal['id'] ?>
</div>

<div class="order-info">
<strong>Ngày đặt:</strong>
<?= date('d/m/Y H:i', strtotime($detailModal['created_at'])) ?>
</div>

<div class="order-info">
<strong>Người nhận:</strong>
<?= htmlspecialchars($customer['full_name']) ?>
</div>

<div class="order-info">
<strong>SĐT:</strong>
<?= $customer['phone'] ?>
</div>

<div class="order-info">
<strong>Email:</strong>
<?= $customer['email'] ?>
</div>

<div class="order-info">
<strong>Địa chỉ:</strong>
<?= $customer['street_address'].', '.$customer['district'].', '.$customer['city'] ?>
</div>

<hr>

<table class="table table-bordered align-middle">
<thead>
<tr>
<th>Ảnh</th>
<th>Tên sản phẩm</th>
<th>Giá</th>
<th>SL</th>
<th>Thành tiền</th>
</tr>
</thead>

<tbody>
<?php foreach($details as $item): ?>
<tr>

<td width="80">
<img src="<?= BASE_URL ?>/public/assets/img/product/<?= $item['image'] ?>"
style="width:60px;height:60px;object-fit:contain;">
</td>

<td><?= htmlspecialchars($item['name']) ?></td>

<td><?= number_format($item['price']) ?>đ</td>

<td><?= $item['quantity'] ?></td>

<td class="text-danger fw-bold">
<?= number_format($item['price']*$item['quantity']) ?>đ
</td>

</tr>
<?php endforeach; ?>
</tbody>
</table>

<div class="text-end">

<p>Tạm tính:
<strong><?= number_format($detailModal['subtotal']) ?>đ</strong></p>

<p>Phí ship:
<strong><?= number_format($detailModal['shipping_fee']) ?>đ</strong></p>

<h5 class="text-danger">
Tổng:
<?= number_format($detailModal['total']) ?>đ
</h5>

</div>

</div>

<div class="modal-footer">
<button type="submit" name="close_modal" class="btn btn-secondary">
Đóng
</button>
</div>

</form>

</div>
</div>

<div class="modal-backdrop show"></div>

<script>
document.body.classList.add('modal-open');
</script>

<?php endif; ?>