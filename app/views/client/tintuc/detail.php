<!-- Blog Details Hero Begin -->
    <section class="blog-details-hero set-bg" data-setbg="<?= BASE_URL ?>/public/assets/img/breadcrumb.jpg">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="blog__details__hero__text">
                        <h2>The Moment You Need To Remove Garlic From The Menu</h2>
                        <ul>
                            <li>By Michael Scofield</li>
                            <li>January 14, 2019</li>
                            <li>8 Comments</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Blog Details Hero End -->

    <!-- Blog Details Section Begin -->
    <section class="blog-details spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-5 order-md-1 order-2">
                    <div class="blog__sidebar">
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
                <div class="col-lg-8 col-md-7 order-md-1 order-1">
                    <div class="blog__details">

                        <!-- Ảnh đại diện -->
                        <div class="blog__details__thumb">
                            <img src="<?= BASE_URL ?>/public/assets/img/news/<?= $news['image'] ?>" alt="">
                        </div>

                        <!-- Tiêu đề -->
                        <h1 class="blog__details__title">
                            <?= $news['title'] ?>
                        </h1>

                        <!-- Meta: ngày đăng, lượt xem -->
                        <div class="blog__details__meta">
                            <span><i class="fa fa-clock-o"></i> <?= date('H:i A, d/m/Y', strtotime($news['created_at'])) ?></span>
                            <span><i class="fa fa-eye"></i> <?= $news['views'] ?> lượt xem</span>
                        </div>

                        <!-- Nội dung mở đầu -->
                        <div class="blog__details__intro">
                            <?= $news['content'] ?>
                        </div>

                    </div>
                    <!-- <div class="blog__details__content">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="blog__details__author">
                                    <div class="blog__details__author__pic">
                                        <img src="img/blog/details/details-author.jpg" alt="">
                                    </div>
                                    <div class="blog__details__author__text">
                                        <h6>Michael Scofield</h6>
                                        <span>Admin</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="blog__details__widget">
                                    <ul>
                                        <li><span>Categories:</span> Food</li>
                                        <li><span>Tags:</span> All, Trending, Cooking, Healthy Food, Life Style</li>
                                    </ul>
                                    <div class="blog__details__social">
                                        <a href="#"><i class="fa fa-facebook"></i></a>
                                        <a href="#"><i class="fa fa-twitter"></i></a>
                                        <a href="#"><i class="fa fa-google-plus"></i></a>
                                        <a href="#"><i class="fa fa-linkedin"></i></a>
                                        <a href="#"><i class="fa fa-envelope"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> -->
                </div>
            </div>
        </div>
    </section>
    <!-- Blog Details Section End -->

    <!-- Related Blog Section Begin -->
    <section class="related-blog spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title related-blog-title">
                        <h2>Bài viết liên quan</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <?php foreach ($relatedNews as $item) { ?>
                    <div class="col-lg-4 col-md-4 col-sm-6">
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
    </section>
    <!-- Related Blog Section End -->