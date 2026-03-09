<h2 class="mb-4">Quản lý danh sách nhãn hàng</h2>

<!-- Nút thêm -->
<form action="" method="post">
    <button class="btn btn-success mb-3" name="new">Thêm nhãn hàng</button>
</form>

<!-- Bảng danh sách nhãn hàng -->
<table class="table table-bordered align-middle">
    <thead>
        <tr>
            <th>#</th>
            <th>Tên nhãn hàng</th>
            <th>Hình ảnh</th>
            <th>Quốc gia</th>
            <th>Mô tả</th>
            <th width="120">Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($brands as $b): ?>
        <tr>
            <td><?= $b['id'] ?></td>
            <td><?= htmlspecialchars($b['ten_nhan_hang']) ?></td>
            <td>
            <?php if (!empty($b['hinh_anh'])): ?>
                <img 
                    src="<?= BASE_URL ?>/public/assets/img/brands/<?= htmlspecialchars($b['hinh_anh']) ?>" 
                    alt="<?= htmlspecialchars($b['ten_nhan_hang']) ?>"
                    style="width: 60px; height: 60px; object-fit: contain;"
                >
            <?php else: ?>
                <em>Không có ảnh</em>
            <?php endif; ?>
        </td>
            <td><?= htmlspecialchars($b['quoc_gia']) ?></td>
            <td><?= htmlspecialchars($b['mo_ta']) ?></td>
            <td>
                <form method="post" class="d-inline">
                    <input type="hidden" name="id" value="<?= $b['id'] ?>">
                    <button name="edit" class="btn btn-sm btn-warning">✏️</button>
                    <button name="delete" class="btn btn-sm btn-danger"
                        onclick="return confirm('Xóa nhãn hàng này?')">🗑️</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>


<?php if ($isModal): ?>
<div class="modal show d-block" id="modalUnified" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="post" class="modal-content" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $brandModal['id'] ?>">

            <div class="modal-header">
                <h5 class="modal-title">
                    <?= $modeEdit ? '✏️ Sửa nhãn hàng' : '➕ Thêm nhãn hàng mới' ?>
                </h5>
                <button type="submit" name="close_modal" class="btn-close"></button>
            </div>

            <div class="modal-body">

                <!-- Tên nhãn hàng -->
                <div class="mb-3">
                    <label class="form-label">Tên nhãn hàng</label>
                    <input type="text" name="ten_nhan_hang" class="form-control"
                        placeholder="VD: Dior, Chanel..."
                        value="<?= htmlspecialchars($brandModal['ten_nhan_hang']) ?>" required>
                </div>

                <!-- Quốc gia -->
                <div class="mb-3">
                    <label class="form-label">Quốc gia</label>
                    <input type="text" name="quoc_gia" class="form-control"
                        placeholder="VD: Pháp"
                        value="<?= htmlspecialchars($brandModal['quoc_gia']) ?>">
                </div>

                <!-- Mô tả -->
                <div class="mb-3">
                    <label class="form-label">Mô tả</label>
                    <textarea name="mo_ta" rows="3" class="form-control"
                        placeholder="Mô tả về nhãn hàng..."><?= htmlspecialchars($brandModal['mo_ta']) ?></textarea>
                </div>

                <!-- Hình ảnh -->
                <div class="mb-3">
                    <label class="form-label">Hình ảnh (logo)</label>
                    <input type="file" name="hinh_anh" class="form-control">

                    <?php if (!empty($brandModal['hinh_anh'])): ?>
                        <div class="mt-2">
                            <img src="<?= BASE_URL ?>/public/assets/img/brands/<?= $brandModal['hinh_anh'] ?>"
                                 alt=""
                                 style="width:80px;height:auto;border:1px solid #ddd;padding:4px;">
                        </div>
                    <?php endif; ?>
                </div>

            </div>

            <div class="modal-footer">
                <button type="submit" name="submitModal" class="btn btn-primary">
                    <?= $modeEdit ? '💾 Lưu thay đổi' : '➕ Thêm mới' ?>
                </button>
                <button type="submit" name="close_modal" class="btn btn-secondary">Đóng</button>
            </div>
        </form>
    </div>
</div>
<div class="modal-backdrop show"></div>
<?php endif; ?>

<?php if (!empty($message)): ?>
<script>
    alert("<?= $message ?>");
</script>
<?php endif; ?>

<?php if($modeEdit): ?>
<script>
    document.body.classList.add('modal-open');
</script>
<?php endif; ?>

