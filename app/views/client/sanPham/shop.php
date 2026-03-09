<section class="breadcrumb-section set-bg" data-setbg="<?= BASE_URL ?>/public/assets/img/breadcrumb.jpg">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="breadcrumb__text">
                    <h2>Cửa hàng Aroma</h2>
                    <div class="breadcrumb__option">
                        <a href="<?= BASE_URL ?>/">Trang chủ</a>
                        <span>Cửa hàng</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="product spad">
    <div class="container">
        <div class="row">

            <!-- Sidebar -->
            <div class="col-lg-3 col-md-5">
                <div class="sidebar">

                    <div class="sidebar__item">
                        <h4>Thương hiệu</h4>
                        <ul>
                            <?php foreach ($brand as $item) { ?>
                                <li>
                                    <a href="<?= BASE_URL ?>/shop?brand=<?php echo $item['id'] ?>">
                                        <?php echo $item['ten_nhan_hang'] ?>
                                    </a>
                                </li>
                            <?php } ?>
                        </ul>
                    </div>

                </div>
            </div>

            <!-- Product List -->
            <div class="col-lg-9 col-md-7">

                <div class="filter__item">
                    <div class="row">
                        <div class="col-lg-4 col-md-5">
                            <!-- <div class="filter__sort">
                                <span>Sắp xếp</span>
                                <select>
                                    <option value="0">Mặc định</option>
                                    <option value="0">Mặc định</option>
                                </select>
                            </div> -->
                        </div>
                    </div>
                </div>

                <div class="row">

                    <?php foreach ($prod as $item) { ?>
                        <div class="col-lg-4 col-md-6 col-sm-6">
                            <div class="product__item">

                                <a href="<?= BASE_URL ?>/product/<?php echo $item['id']; ?>">
                                    <div class="product__item__pic set-bg"
                                        data-setbg="<?= BASE_URL ?>/public/assets/img/product/<?php echo $item['hinh_anh']; ?>">
                                    </div>
                                </a>

                                <div class="product__item__text">

                                    <h6>
                                        <a href="<?= BASE_URL ?>/san-pham?id=<?php echo $item['id']; ?>">
                                            <?php echo $item['ten_san_pham']; ?>
                                        </a>
                                    </h6>

                                    <h5><?php echo number_format($item['gia']); ?> đ</h5>

                                </div>

                            </div>
                        </div>
                    <?php } ?>

                </div>

                <!-- Pagination -->
                <div class="product__pagination">

                    <?php for($i=1;$i<=$totalPage;$i++): ?>

                        <a class="<?= ($i==$page)?'active':'' ?>"
                        href="?page=<?= $i ?>
                        <?= isset($_GET['search']) ? '&search='.$_GET['search'] : '' ?>
                        <?= isset($_GET['brand']) ? '&brand='.$_GET['brand'] : '' ?>">
                            <?= $i ?>
                        </a>

                    <?php endfor; ?>

                </div>

            </div>
        </div>
    </div>
</section>
