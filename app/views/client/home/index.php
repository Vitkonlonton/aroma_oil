
<section class="categories">
  <div class="container">
    <div class="row">
      <div class="categories__slider owl-carousel">
      <?php foreach($brandALL as $item) { ?>
      <div class="col-lg-3">
        <div class="category-card text-center">
          <img src="<?= BASE_URL ?>/public/assets/img/brands/<?php echo $item['hinh_anh']?>" alt="<?php echo $item['ten_nhan_hang']?>">
          <h5><a href="#"><?php echo $item ['ten_nhan_hang']?></a></h5>

        </div>
      </div>
      <?php } ?>
      </div>
    </div>
  </div>
</section>

<section class="featured spad">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <div class="section-title">
          <h2>Sản Phẩm Nổi Bật</h2>
        </div>
        <div class="featured__controls">
          <ul>
            <li class="active" data-filter="*">Tất Cả</li>
            <li data-filter=".Spring">Mùa Xuân</li>
            <li data-filter=".Summer">Mùa Hạ</li>
            <li data-filter=".Fall">Mùa Thu</li>
            <li data-filter=".Winter">Mùa Đông</li>
          </ul>
        </div>
      </div>
    </div>
    <div class="row featured__filter">
    <?php foreach($prodALL as $item) { ?>
      <div class="col-lg-3 col-md-4 col-sm-6 mix <?php echo $item['mua']; ?>">
        <a href="<?= BASE_URL ?>/product/<?php echo $item['id']; ?>" class="text-decoration-none">
          <div class="featured__item">
            <div
              class="featured__item__pic set-bg"
              data-setbg="public/assets/img/product/<?php echo $item['hinh_anh']; ?>"
            >
            </div>
            <div class="featured__item__text">
              <h6 class="text-dark"><?php echo $item['ten_san_pham']; ?></h6>
              <h5 class="text-dark"><?php echo number_format($item['gia']); ?> ₫</h5>
            </div>
          </div>
        </a>
      </div>
    <?php } ?>

    </div>
  </div>
</section>


<div class="banner">
  <div class="container">
    <div class="row">
      <div class="col-lg-6 col-md-6 col-sm-6">
        <div class="banner__pic">
          <img src="<?= BASE_URL ?>/public/assets/img/logo/banner1.png" alt="" />
        </div>
      </div>
      <div class="col-lg-6 col-md-6 col-sm-6">
        <div class="banner__pic">
          <img src="<?= BASE_URL ?>/public/assets/img/logo/banner2.png" alt="" />
        </div>
      </div>
    </div>
  </div>
</div>

<section class="from-blog spad">
  <div class="container">

    <div class="row">
      <div class="col-lg-12">
        <div class="section-title from-blog__title">
          <h2>Bài Viết Nổi Bật</h2>
        </div>
      </div>
    </div>

    <div class="row">

      <?php foreach ($NewsLatest as $item) { ?>

      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="blog__item">

          <!-- Hình ảnh -->
          <div class="blog__item__pic">
            <img src="<?= BASE_URL ?>/public/assets/img/news/<?php echo $item['image']; ?>" alt="">
          </div>

          <div class="blog__item__text">

            <ul>
              <li>
                <i class="fa fa-calendar-o"></i>
                <?php echo date("d/m/Y", strtotime($item['created_at'])); ?>
              </li>

              <li>
                <i class="fa fa-eye"></i>
                <?php echo $item['views']; ?>
              </li>
            </ul>

            <!-- Tiêu đề -->
            <h5>
              <a href="<?= BASE_URL ?>/blog-detail/<?php echo $item['id']; ?>">
                <?php echo $item['title']; ?>
              </a>
            </h5>

            <!-- Mô tả ngắn -->
            <p>
              <?php echo mb_substr($item['summary'],0,120).'...'; ?>
            </p>

          </div>

        </div>
      </div>

      <?php } ?>

    </div>

  </div>
</section>