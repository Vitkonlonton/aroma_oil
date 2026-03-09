<Style>
.dashboard {
    padding: 10px;
}

/* ===== GRID STATS ===== */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 40px;
}

/* CARD */
.stat-card {
    border: 1px solid #222;
    padding: 15px;
    background: #fff;
    min-height: 110px;
}

.stat-card h4 {
    font-weight: 600;
    margin-bottom: 10px;
}

.stat-card p {
    margin: 5px 0;
}

.stat-card strong {
    font-size: 15px;
}


/* ===== BEST PRODUCT ===== */
.best-product {
    border: 1px solid #222;
    padding: 15px;
    width: 350px;
}

.best-product h4 {
    margin-bottom: 15px;
}

.best-product ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.best-product li {
    display: flex;
    justify-content: space-between;
    padding: 6px 0;
    border-bottom: 1px solid #ddd;
}

.best-product li:last-child {
    border-bottom: none;
}


/* ===== RESPONSIVE ===== */
@media (max-width: 1200px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 600px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
}
</Style>
<h2 class="mb-4">Dashboard quản trị</h2>

<div class="dashboard">

    <!-- ROW STATS -->
    <div class="stats-grid">

        <div class="stat-card">
            <h4>Doanh thu hôm nay</h4>
            <p>Số lượng đơn: <?= $today['count'] ?></p>
            <strong>Tổng doanh thu: <?= number_format($today['total']) ?>đ</strong>
        </div>

        <div class="stat-card">
            <h4>Doanh thu tuần nay</h4>
            <p>Số lượng đơn: <?= $week['count'] ?></p>
            <strong>Tổng doanh thu: <?= number_format($week['total']) ?>đ</strong>
        </div>

        <div class="stat-card">
            <h4>Doanh thu tháng nay</h4>
            <p>Số lượng đơn: <?= $month['count'] ?></p>
            <strong>Tổng doanh thu: <?= number_format($month['total']) ?>đ</strong>
        </div>

        <div class="stat-card">
            <h4>Đơn đang xử lý</h4>
            <p>Số lượng đơn: <?= $processing['count'] ?></p>
            <strong>Tổng giá trị: <?= number_format($processing['total']) ?>đ</strong>
        </div>

    </div>


    <!-- BEST SELL PRODUCT -->
    <div class="best-product">
        <h4>Sản phẩm bán chạy nhất</h4>

        <ul>
            <?php foreach($bestProducts as $p): ?>
                <li>
                    <?= htmlspecialchars($p['name']) ?>
                    <span><?= $p['total_sold'] ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

</div>