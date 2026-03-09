<div id="db_prod">
    <h2 class="text-center mb-3">Danh sách đơn hàng</h2>

    <!-- Thanh tìm kiếm -->
    <form method="get" class="row g-3 mb-4" id="searchForm">
        <div class="col-auto">
            <input type="text" name="search" id="searchInput" class="form-control" placeholder="Nhập ID đơn hàng..."
                value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">🔍 Tìm kiếm</button>
        </div>
    </form>

    <?php
    // Lọc theo ID nếu có nhập
    $filteredBills = $bills;
    if (isset($_GET['search']) && $_GET['search'] !== '') {
        $search = $_GET['search'];
        $filteredBills = array_filter($bills, function ($bill) use ($search) {
            return stripos($bill['id'], $search) !== false;
        });
    }
    ?>

    <?php if (empty($filteredBills)): ?>
    <div class="alert alert-warning">Không tìm thấy đơn hàng nào.</div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">ID Đơn hàng</th>
                    <th scope="col">Tên khách hàng</th>
                    <th scope="col">SĐT</th>
                    <th scope="col">Địa chỉ</th>
                    <th scope="col">Chi tiết</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($filteredBills as $i=>$bill): ?>
                <tr>
                    <td><?= $i+1 ?></td>
                    <td><?= $bill['id'] ?></td>
                    <td><?= $bill['customer']['full_name'] ?? '<em>Không có</em>' ?></td>
                    <td><?= $bill['customer']['phone'] ?? '<em>Không có</em>' ?></td>
                    <td><?= $bill['customer']['street_address'] ?? '<em>Không có</em>' ?></td>
                    <td>
                        <ul class="list-unstyled mb-0">
                            <?php foreach ($bill['details'] as $detail): ?>
                            <li><strong><?= $detail['product_name'] ?></strong> × <?= $detail['quantity'] ?> –
                                <span><?= number_format($detail['price']) ?>đ</span>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>
<script>
// Tự động submit form khi input thay đổi
document.getElementById('searchInput').addEventListener('input', function() {
    clearTimeout(this.delayTimer);
    this.delayTimer = setTimeout(function() {
        document.getElementById('searchForm').submit();
    }, 500); // Đợi 500ms sau khi người dùng ngừng gõ
});
</script>