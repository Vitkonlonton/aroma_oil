<div id="db_coupon">
    <h2 class="mb-4">🎟️ Danh sách mã giảm giá</h2>

    <!-- Nút thêm -->
    <form action="" method="post">
        <button class="btn btn-success mb-3" name="new">➕ Thêm mã</button>
    </form>

    <!-- Bảng danh sách mã giảm giá -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Mã</th>
                <th>Phần trăm</th>
                <th>Hạn dùng</th>
                <th>Kích hoạt</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($coupons as $c): ?>
            <tr>
                <td><?= htmlspecialchars($c['code']) ?></td>
                <td><?= $c['discount_percent'] ?>%</td>
                <td><?= $c['expires_at'] ?? '<em>Không giới hạn</em>' ?></td>
                <td><?= $c['is_active'] ? '✔️' : '❌' ?></td>
                <td>
                    <form method="post" class="d-inline">
                        <input type="hidden" name="id" value="<?= $c['id'] ?>">
                        <button name="edit" class="btn btn-sm btn-warning">✏️</button>
                        <button name="delete" class="btn btn-sm btn-danger"
                            onclick="return confirm('Xóa mã này?')">🗑️</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Modal thêm / sửa -->
    <?php if ($isModal): ?>
    <div class="modal show d-block" id="modalUnified" tabindex="-1">
        <div class="modal-dialog">
            <form method="post" class="modal-content">
                <input type="hidden" name="id" value="<?= $couponModal['id'] ?>">
                <div class="modal-header">
                    <h5 class="modal-title"><?= $modeEdit ? '✏️ Sửa mã' : '➕ Thêm mã mới' ?></h5>
                    <button type="submit" name="close_modal" class="btn-close"></button>
                </div>
                <div class="modal-body">
                    <input type="text" name="code" class="form-control mb-2" placeholder="Mã giảm giá (SALE50...)"
                        value="<?= htmlspecialchars($couponModal['code']) ?>">

                    <input type="number" name="discount_percent" class="form-control mb-2" placeholder="Phần trăm..."
                        value="<?= htmlspecialchars($couponModal['discount_percent']) ?>">

                    <input type="date" name="expires_at" class="form-control mb-2"
                        value="<?= $couponModal['expires_at'] ? date('Y-m-d', strtotime($couponModal['expires_at'])) : '' ?>">

                    <label><input type="checkbox" name="is_active" value="1"
                            <?= $couponModal['is_active'] ? 'checked' : '' ?>> Kích hoạt</label>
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

    <!-- Overlay background cho modal -->
    <div class="modal-backdrop show"></div>
    <?php endif; ?>
</div>