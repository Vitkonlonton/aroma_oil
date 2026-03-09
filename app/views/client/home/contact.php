<section class="breadcrumb-section set-bg" data-setbg="<?= BASE_URL ?>/public/assets/img/breadcrumb.jpg">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="breadcrumb__text">
                    <h2>Liên hệ</h2>
                    <div class="breadcrumb__option">
                        <a href="<?= BASE_URL ?>">Trang chủ</a>
                        <span>Liên hệ</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="contact spad">
    <div class="container">
        <div class="row">

            <div class="col-lg-3 col-md-3 col-sm-6 text-center">
                <div class="contact__widget">
                    <span><i class="fa fa-phone"></i></span>
                    <h4>Điện thoại</h4>
                    <p>0123 888 6868</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-3 col-sm-6 text-center">
                <div class="contact__widget">
                    <span><i class="fa fa-map-marker"></i></span>
                    <h4>Địa chỉ</h4>
                    <p>TP. Hồ Chí Minh, Việt Nam</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-3 col-sm-6 text-center">
                <div class="contact__widget">
                    <span><i class="fa fa-clock-o"></i></span>
                    <h4>Thời gian mở cửa</h4>
                    <p>08:00 - 22:00</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-3 col-sm-6 text-center">
                <div class="contact__widget">
                    <span><i class="fa fa-envelope"></i></span>
                    <h4>Email</h4>
                    <p>support@shop.com</p>
                </div>
            </div>

        </div>
    </div>
</section>

<div class="map">
    <iframe
        src="https://www.google.com/maps?q=Ho+Chi+Minh+City&output=embed"
        height="500"
        style="border:0;"
        allowfullscreen=""
        loading="lazy">
    </iframe>

    <div class="map-inside">
        <i class="fa fa-map-marker"></i>
        <div class="inside-widget">
            <h4>TP. Hồ Chí Minh</h4>
            <ul>
                <li>Điện thoại: 0123 456 789</li>
                <li>Địa chỉ: Quận 1, TP. Hồ Chí Minh</li>
            </ul>
        </div>
    </div>
</div>

<div class="contact-form spad">
    <div class="container">

        <div class="row">
            <div class="col-lg-12">
                <div class="contact__form__title">
                    <h2>Gửi tin nhắn cho chúng tôi</h2>
                </div>
            </div>
        </div>

        <form action="<?= BASE_URL ?>/lien-he" method="post">
            <div class="row">

                <div class="col-lg-6 col-md-6">
                    <input type="text" name="name" placeholder="Họ và tên">
                </div>

                <div class="col-lg-6 col-md-6">
                    <input type="email" name="email" placeholder="Email của bạn">
                </div>

                <div class="col-lg-12 text-center">
                    <textarea name="message" placeholder="Nội dung tin nhắn"></textarea>
                    <button type="submit" class="site-btn">
                        <i class="fa fa-paper-plane"></i> Gửi tin nhắn
                    </button>
                </div>

            </div>
        </form>

    </div>
</div>