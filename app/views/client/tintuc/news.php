<!-- Breadcrumb Section Begin -->    
<section class="breadcrumb-section set-bg" data-setbg="<?= BASE_URL ?>/public/assets/img/breadcrumb.jpg">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="breadcrumb__text">
                    <h2>Tin Tức Nước Hoa</h2>
                    <div class="breadcrumb__option">
                        <a href="index.html">Trang chủ</a>
                        <span>Tin tức</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Breadcrumb Section End -->

<!-- Blog Section Begin -->
<section class="blog spad">
    <div class="container">
        <div class="row">

            <!-- Sidebar -->
            <div class="col-lg-4 col-md-5">
                <div class="blog__sidebar">

                    <!-- Categories -->
                    <div class="blog__sidebar__item">
                        <h4>Danh mục</h4>
                        <ul>
                            <li><a href="#">Tất cả</a></li>
                            <li><a href="#">Review nước hoa</a></li>
                            <li><a href="#">Kiến thức mùi hương</a></li>
                            <li><a href="#">Xu hướng nước hoa</a></li>
                            <li><a href="#">Hướng dẫn chọn mùi</a></li>
                        </ul>
                    </div>

                    <!-- Recent News -->
                    <div class="blog__sidebar__item">
                        <h4>Tin tức mới nhất</h4>
                        <div class="blog__sidebar__recent">
                            <?php foreach($NewsLatest as $item) { ?>

                            <a href="<?= BASE_URL ?>/blog-detail/<?= $item['id'] ?>" class="blog__sidebar__recent__item">
                                <div class="blog__sidebar__recent__item__pic">
                                    <img src="<?= BASE_URL ?>/public/assets/img/news/<?= $item['image'] ?>" alt="">
                                </div>
                                <div class="blog__sidebar__recent__item__text">
                                    <h6><?= $item['title'] ?></h6>
                                    <span><?= date('M d, Y', strtotime($item['created_at'])) ?></span>
                                </div>
                            </a>

                            <?php } ?>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Blog Content -->
            <div class="col-lg-8 col-md-7">
                <div class="row">
                    <?php foreach ($News as $item) { ?>
                        <div class="col-lg-6 col-md-6 col-sm-6">
                            <div class="blog__item">
                                <div class="blog__item__pic">
                                    <img src="<?= BASE_URL ?>/public/assets/img/news/<?= htmlspecialchars($item['image']) ?>" alt="">
                                </div>

                                <div class="blog__item__text">
                                    <ul>
                                        <li>
                                            <i class="fa fa-calendar-o"></i>
                                            <?= date('M d, Y', strtotime($item['created_at'])) ?>
                                        </li>
                                        <li>
                                            <i class="fa fa-eye"></i>
                                            <?= (int)$item['views'] ?> lượt xem
                                        </li>
                                    </ul>

                                    <h5>
                                        <a href="<?= BASE_URL ?>/blog-detail/<?= $item['id'] ?>">
                                            <?= htmlspecialchars($item['title']) ?>
                                        </a>
                                    </h5>

                                    <p>
                                        <?= htmlspecialchars($item['summary']) ?>
                                    </p>

                                    <a href="<?= BASE_URL ?>/blog-detail/<?= $item['id'] ?>" class="blog__btn">
                                        XEM CHI TIẾT <span class="arrow_right"></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php } ?>

                </div>
            </div>

        </div>
    </div>
</section>
<!-- Blog Section End -->