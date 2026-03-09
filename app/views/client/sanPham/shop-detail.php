<section class="breadcrumb-section set-bg" data-setbg="<?= BASE_URL ?>/public/assets/img/breadcrumb.jpg">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="breadcrumb__text">
                    <h2>Nước hoa cao cấp</h2>
                    <div class="breadcrumb__option">
                        <a href="<?= BASE_URL ?>">Trang chủ</a>
                        <a href="<?= BASE_URL ?>/shop">Cửa hàng</a>
                        <span>Chi tiết sản phẩm</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="product-details spad">
    <div class="container">
        <div class="row">

            <!-- Hình ảnh sản phẩm -->
            <div class="col-lg-6 col-md-6">
                <div class="product__details__pic">
                    <div class="product__details__pic__item">
                        <img class="product__details__pic__item--large"
                            src="<?= BASE_URL ?>/public/assets/img/product/<?php echo $sp['hinh_anh']?>" alt="">
                    </div>
                </div>
            </div>

            <!-- Thông tin sản phẩm -->
            <div class="col-lg-6 col-md-6">
                <div class="product__details__text">

                    <h3><?php echo $sp['ten_san_pham']?></h3>

                    <div class="product__details__rating">
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star-half-o"></i>
                        <span>(18 đánh giá)</span>
                    </div>

                    <div class="product__details__price">
                        <?php echo number_format($sp['gia'])?> VNĐ
                    </div>

                    <p><?php echo $sp['mo_ta']?></p>

                    <!-- Thêm vào giỏ hàng -->
                    <form action="" method="post">
                        <input type="hidden" name="id" value="<?php echo $sp['id']?>">

                        <div class="product__details__quantity">
                            <div class="quantity">
                                <div class="pro-qty">

                                    <button type="button" name="decrement" class="decrement qty-btn">-</button>

                                    <input type="text"
                                        name="quantity"
                                        id="numberInput"
                                        value="1"
                                        min="1"
                                        max="10"
                                        readonly>

                                    <button type="button" name="increment" class="increment qty-btn">+</button>

                                </div>
                            </div>
                        </div>

                        <button type="submit" name="addCart" class="btn primary-btn">
                            Thêm vào giỏ hàng
                        </button>
                    </form>

                    <ul>
                        <li><b>Tình trạng</b> <span>Còn hàng</span></li>
                        <li><b>Vận chuyển</b> <span>Giao hàng trong 24h <samp>Miễn phí tại cửa hàng</samp></span></li>
                        <li><b>Dung tích</b> <span>50ml / 100ml</span></li>

                        <li><b>Chia sẻ</b>
                            <div class="share">
                                <a href="#"><i class="fa fa-facebook"></i></a>
                                <a href="#"><i class="fa fa-twitter"></i></a>
                                <a href="#"><i class="fa fa-instagram"></i></a>
                                <a href="#"><i class="fa fa-pinterest"></i></a>
                            </div>
                        </li>
                    </ul>

                </div>
            </div>

            <!-- Tab thông tin -->
            <div class="col-lg-12">
                <div class="product__details__tab">

                    <ul class="nav nav-tabs" role="tablist">

                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#tabs-1" role="tab">
                                Mô tả sản phẩm
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#tabs-2" role="tab">
                                Thông tin chi tiết
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#tabs-3" role="tab">
                                Đánh giá <span>(1)</span>
                            </a>
                        </li>

                    </ul>

                    <div class="tab-content">

                        <div class="tab-pane active" id="tabs-1">
                            <div class="product__details__tab__desc">
                                <h6>Giới thiệu sản phẩm</h6>
                                <p>
                                    <!-- <?php echo $sp['mo_ta']?> -->
                                </p>
                                <p>
                                    Aroma Oil mang đến những dòng nước hoa cao cấp với hương thơm tinh tế,
                                    sang trọng và lưu hương lâu dài. Sản phẩm được tuyển chọn từ những
                                    thương hiệu nước hoa nổi tiếng, phù hợp cho cả nam và nữ trong nhiều
                                    dịp khác nhau như đi làm, dự tiệc hoặc sử dụng hằng ngày.
                                </p>
                            </div>
                        </div>

                        <div class="tab-pane" id="tabs-2">
                            <div class="product__details__tab__desc">
                                <h6>Thông tin nước hoa</h6>
                                <p>
                                    - Loại sản phẩm: Nước hoa cao cấp<br>
                                    - Dung tích: 50ml / 100ml<br>
                                    - Độ lưu hương: 6 - 12 giờ<br>
                                    - Phong cách: Sang trọng, quyến rũ
                                </p>
                            </div>
                        </div>

                        <div class="tab-pane" id="tabs-3">
                            <div class="product__details__tab__desc">
                                <h6>Nhận xét từ khách hàng</h6>
                                <p>
                                    Sản phẩm có mùi hương rất dễ chịu, lưu hương lâu và thiết kế chai
                                    sang trọng. Rất phù hợp làm quà tặng hoặc sử dụng hằng ngày.
                                </p>
                            </div>
                        </div>

                    </div>

                </div>
            </div>

        </div>
    </div>
</section>


<!-- Sản phẩm liên quan -->
<section class="related-product">
    <div class="container">

        <div class="row">
            <div class="col-lg-12">
                <div class="section-title related__product__title">
                    <h2>Sản phẩm liên quan</h2>
                </div>
            </div>
        </div>

        <div class="row">

            <?php foreach ($cungMua as $item) {?>

            <div class="col-lg-4 col-md-6 col-sm-6">
                <div class="product__item">

                    <a href="<?= BASE_URL ?>/product/<?php echo $item['id']; ?>">
                        <div class="product__item__pic set-bg"
                            data-setbg="<?= BASE_URL ?>/public/assets/img/product/<?php echo $item['hinh_anh']; ?>">
                        </div>
                    </a>

                    <div class="product__item__text">

                        <h6>
                            <a href="<?= BASE_URL ?>/product/<?php echo $item['id']; ?>">
                                <?php echo $item['ten_san_pham']; ?>
                            </a>
                        </h6>

                        <h5><?php echo number_format($item['gia']); ?> VNĐ</h5>

                    </div>

                </div>
            </div>

            <?php }?> 

        </div>

    </div>
</section>

<script>
const input = document.getElementById("numberInput");

document.querySelector(".increment").addEventListener("click", () => {
    const newValue = parseInt(input.value) + 1;
    if (newValue <= 10) {
        input.value = newValue;
    }
    // console.log(input.value);

});

document.querySelector(".decrement").addEventListener("click", () => {
    const newValue = parseInt(input.value) - 1;
    if (newValue >= 1) {
        input.value = newValue;
    }
    // console.log(input.value);
});
</script>


