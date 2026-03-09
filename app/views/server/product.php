<h2 class="mb-4">Quản lý sản phẩm</h2>

<form method="post">
    <button name="new" class="btn btn-success mb-3">
        ➕ Thêm sản phẩm
    </button>
</form>

<table class="table table-bordered align-middle">
<thead>
<tr>
    <th>ID</th>
    <th>Ảnh</th>
    <th>Tên</th>
    <th>Nhãn hàng</th>
    <th>Giá</th>
    <th>Tồn kho</th>
    <th width="120">Hành động</th>
</tr>
</thead>

<tbody>
<?php foreach($products as $p): ?>
<tr>
    <td><?= $p['id'] ?></td>

    <td>
        <img src="<?= BASE_URL ?>/public/assets/img/product/<?= $p['hinh_anh'] ?>"
             style="width:60px;height:60px;object-fit:contain">
    </td>

    <td><?= htmlspecialchars($p['ten_san_pham']) ?></td>

    <td><?= $p['ten_nhan_hang'] ?></td>

    <td><?= number_format($p['gia']) ?>đ</td>

    <td><?= $p['so_luong_con_lai'] ?></td>

    <td>
        <form method="post" class="d-inline">
            <input type="hidden" name="id" value="<?= $p['id'] ?>">
            <button name="edit" class="btn btn-warning btn-sm">✏️</button>
            <button name="delete" class="btn btn-danger btn-sm"
            onclick="return confirm('Xóa sản phẩm?')">🗑️</button>
        </form>
    </td>
</tr>
<?php endforeach ?>
</tbody>
</table>

<?php if($isModal): ?>
<div class="modal show d-block">
<div class="modal-dialog modal-lg">

<form method="post" enctype="multipart/form-data"
class="modal-content">

<input type="hidden" name="id"
value="<?= $productModal['id'] ?? '' ?>">

<div class="modal-header">
<h5><?= $modeEdit ? 'Sửa sản phẩm' : 'Thêm sản phẩm' ?></h5>
<button name="close_modal" class="btn-close"></button>
</div>

<div class="modal-body">

<div class="mb-3">
<label>Tên sản phẩm</label>
<input name="ten_san_pham" class="form-control"
value="<?= $productModal['ten_san_pham'] ?? '' ?>" required>
</div>

<div class="mb-3">
<label>Nhãn hàng</label>
<select name="id_nhan_hang" class="form-select">
<?php foreach($brands as $b): ?>
<option value="<?= $b['id'] ?>"
<?= (($productModal['id_nhan_hang'] ?? '')==$b['id'])?'selected':'' ?>>
<?= $b['ten_nhan_hang'] ?>
</option>
<?php endforeach ?>
</select>
</div>

<div class="row">
<div class="col">
<label>Giá</label>
<input type="number" name="gia" class="form-control"
value="<?= $productModal['gia'] ?? '' ?>">
</div>

<div class="col">
<label>Mùa</label>
<input name="mua" class="form-control"
value="<?= $productModal['mua'] ?? '' ?>">
</div>
</div>

<div class="mb-3 mt-3">
<label>Số lượng</label>
<input type="number" name="so_luong_con_lai"
class="form-control"
value="<?= $productModal['so_luong_con_lai'] ?? '' ?>">
</div>

<div class="mb-3">
<label>Mô tả</label>
<textarea name="mo_ta"
class="form-control"><?= $productModal['mo_ta'] ?? '' ?></textarea>
</div>

<div class="mb-3">
<label>Hình ảnh</label>
<input type="file" name="hinh_anh" class="form-control">
<?php if (!empty($productModal['hinh_anh'])): ?>
    <div class="mt-2">
        <img src="<?= BASE_URL ?>/public/assets/img/product/<?= $productModal['hinh_anh'] ?>"
                alt=""
                style="width:80px;height:auto;border:1px solid #ddd;padding:4px;">
    </div>
<?php endif; ?>
</div>

</div>

<div class="modal-footer">
<button name="submitModal" class="btn btn-primary">
Lưu
</button>
</div>

</form>
</div>
</div>

<div class="modal-backdrop show"></div>

<script>
document.body.classList.add('modal-open');
</script>
<?php endif ?>

<?php if (!empty($message)): ?>
<script>
    alert("<?= $message ?>");
</script>
<?php endif; ?>
