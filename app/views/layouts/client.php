<?php
$arr_viewPath = explode("/", $viewPath);
$lastTwo = array_slice($arr_viewPath, -2);
$active = "";
if ($lastTwo[0] == "home" && $lastTwo[1] == "index.php") {
    $active = "Trang chủ" ;
}
?>

<!doctype html>
<html lang="vn">
    <head>
        <meta charset="UTF-8" />
        <meta name="description" content="Ogani Template" />
        <meta name="keywords" content="Ogani, unica, creative, html" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta http-equiv="X-UA-Compatible" content="ie=edge" />
        <title>Aroma Perfume Oil</title>

      <!-- Google Font -->
      <link
        href="https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;600;900&display=swap"
        rel="stylesheet"
      />
      <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"
      />

      <!-- Css Styles -->
      <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css" type="text/css" />
      <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/elegant-icons.css" type="text/css" />
      <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/nice-select.css" type="text/css" />
      <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/jquery-ui.min.css" type="text/css" />
      <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/owl.carousel.min.css" type="text/css" />
      <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/slicknav.min.css" type="text/css" />
      <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/style.css" type="text/css" />
    </head>

    <body>
      <!-- Page Preloder -->
      <div id="preloder">
        <div class="loader"></div>
      </div>

      <!-- Humberger Begin -->
      <div class="humberger__menu__overlay"></div>
      <div class="humberger__menu__wrapper">
        <div class="humberger__menu__logo">
          <a href="<?= BASE_URL ?>/"><img src="<?= BASE_URL ?>/public/assets/img/logo.png" alt="" /></a>
        </div>
        <div class="humberger__menu__cart">
          <ul>
            <li>
              <a href="<?= BASE_URL ?>/cart"><i class="fa fa-heart"></i> <span>1</span></a>
            </li>
          
          </ul>
          <div class="header__cart__price">item: <span>$150.00</span></div>
        </div>
        <div class="humberger__menu__widget">
          <div class="header__top__right__auth">
            <a href="<?= BASE_URL ?>/"><i class="fa fa-user"></i> Login</a>
          </div>
        </div>
        <nav class="humberger__menu__nav mobile-menu">
          <ul>
            <li><a href="<?= BASE_URL ?>/">Trang chủ</a></li>
            <li><a href="<?= BASE_URL ?>/shop">Sản phẩm</a></li>
            <li><a href="<?= BASE_URL ?>/blog">Tin tức</a></li>
            <li><a href="<?= BASE_URL ?>/contact">Liên hệ</a></li>
          </ul>
        </nav>
        <div id="mobile-menu-wrap"></div>
        <div class="header__top__right__social">
          <a href="<?= BASE_URL ?>/"><i class="fa fa-facebook"></i></a>
          <a href="<?= BASE_URL ?>/"><i class="fa fa-twitter"></i></a>
          <a href="<?= BASE_URL ?>/"><i class="fa fa-linkedin"></i></a>
          <a href="<?= BASE_URL ?>/"><i class="fa fa-pinterest-p"></i></a>
        </div>
        <div class="humberger__menu__contact">
          <ul>
            <li><i class="fa fa-envelope"></i> hello@colorlib.com</li>
            <li>Free Shipping for all Order of $99</li>
          </ul>
        </div>
      </div>
      <!-- Humberger End -->

      <!-- Header Section Begin -->
      <header class="header">
        <div class="header__top">
          <div class="container">
            <div class="row">
              <div class="col-lg-6 col-md-6">
                <div class="header__top__left">
                  <ul>
                    <li><i class="fa fa-envelope"></i> hello@colorlib.com</li>
                    <li>Free Shipping for all Order of $99</li>
                  </ul>
                </div>
              </div>
              <div class="col-lg-6 col-md-6">
                <div class="header__top__right">
                  <div class="header__top__right__social">
                    <?php if (isset($_SESSION['account'])) { ?>
                      <?php if ($_SESSION["account"]["role"] === "admin") { ?>
                        <a href="<?= BASE_URL ?>/dashboard">
                          <i class="fa fa-user-secret"></i> Trang quản lý
                        </a>
                      <?php } else { ?>
                        <a href="<?= BASE_URL ?>/my_user">
                          <i class="fa fa-user-circle"></i> Tài khoản của tôi
                        </a>
                    <?php }} else { ?>
                      <a href="<?= BASE_URL ?>/register">
                        <i class="fa fa-user-plus"></i> Đăng ký
                      </a>
                    <?php } ?>
                  </div>
                  
                  <div class="header__top__right__auth">
                    <?php if (isset($_SESSION['account'])) { ?>
                      <a href="<?= BASE_URL ?>/logout">
                        <i class="fa fa-sign-out"></i> Đăng xuất
                      </a>
                    <?php } else { ?>
                      <a href="<?= BASE_URL ?>/login">
                        <i class="fa fa-sign-in"></i> Đăng nhập
                      </a>
                    <?php } ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="container">
          <div class="row">
            <div class="col-lg-3">
              <div class="header__logo">
                <a href="<?= BASE_URL ?>/"><img src="<?= BASE_URL ?>/public/assets/img/logo.png" alt="" /></a>
              </div>
            </div>
            <div class="col-lg-6">
              <nav class="header__menu">
                <ul>
                  <li><a href="<?= BASE_URL ?>/">Trang chủ</a></li>
                  <li><a href="<?= BASE_URL ?>/shop">Sản phẩm</a></li>
                  <li><a href="<?= BASE_URL ?>/blog">Tin tức</a></li>
                  <li><a href="<?= BASE_URL ?>/contact">Liên hệ</a></li>
                </ul>
              </nav>
            </div>
            <div class="col-lg-3">
              <div class="header__cart">
                <?php
                  require_once BASE_PATH . '/app/controllers/Layouts.php';
                  $myCart = Layouts::getMyCart();
                ?>
                <ul>
                    <li>
                        <a href="<?= BASE_URL ?>/cart">
                            <i class="fa fa-shopping-bag"></i>
                            <span><?= $myCart["quantity"] ?></span>
                        </a>
                    </li>
                </ul>
                <div class="header__cart__price">
                    Tổng tiền: <span><?= number_format($myCart["total"]) ?> đ</span>
                </div>
              </div>
            </div>
          </div>
          <div class="humberger__open">
            <i class="fa fa-bars"></i>
          </div>
        </div>
      </header>

      <section class="hero">
        <div class="container">
          <div class="row">
            <div class="col-lg-3">
              <div class="hero__categories <?= ($active == "Trang chủ") ? 'active' : '' ?>">
                <div class="hero__categories__all">
                  <i class="fa fa-bars"></i>
                  <span>Tất cả nhãn hàng</span>
                </div>
                <ul>
                  <?php
                    require_once BASE_PATH . '/app/controllers/Layouts.php';
                    $brands = Layouts::getAllBrand();
                    foreach($brands as $item) {
                  ?>
                  <li><a href="<?= BASE_URL ?>/shop?brand=<?php echo $item['id']; ?>"><?php echo $item['ten_nhan_hang']; ?></a></li>
                  <?php } ?>
                </ul>
              </div>
            </div>
            <div class="col-lg-9">
              <div class="hero__search">
                <div class="hero__search__form">
                  <form action="<?= BASE_URL ?>/shop" method="get">
                    <input type="text" name="search" placeholder="Tìm kiếm sản phẩm bạn cần?" />
                    <button type="submit" class="site-btn">Tìm kiếm</button>
                  </form>
                </div>
                <div class="hero__search__phone">
                  <div class="hero__search__phone__icon">
                    <i class="fa fa-phone"></i>
                  </div>
                  <div class="hero__search__phone__text">
                    <h5>+65 11.188.888</h5>
                    <span>Hổ trợ 24/7</span>
                  </div>
                </div>
              </div>
              <?php if ($active == "Trang chủ"): ?>
                  <div class="hero__item set-bg"
                      data-setbg="<?= BASE_URL ?>/public/assets/img/logo/panel.avif">
                  </div>
              <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- Hero Section End -->

      <?php ($viewPath != null)? require_once($viewPath) :""; ?>


      <!-- Footer Section Begin -->
      <footer class="footer spad">
    <div class="container">

        <div class="row">

            <!-- Thông tin cửa hàng -->
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="footer__about">

                    <div class="footer__about__logo">
                        <a href="<?= BASE_URL ?>/">
                            <img src="<?= BASE_URL ?>/public/assets/img/logo.png" alt="Aroma Oil">
                        </a>
                    </div>

                    <ul>
                        <li>Địa chỉ: TP. Hồ Chí Minh, Việt Nam</li>
                        <li>Điện thoại: 0123 456 789</li>
                        <li>Email: support@aromaoil.com</li>
                    </ul>

                </div>
            </div>

            <!-- Liên kết nhanh -->
            <div class="col-lg-4 col-md-6 col-sm-6 offset-lg-1">
                <div class="footer__widget">

                    <h6>Liên kết nhanh</h6>

                    <ul>
                        <li><a href="<?= BASE_URL ?>">Giới thiệu</a></li>
                        <li><a href="<?= BASE_URL ?>">Cửa hàng</a></li>
                        <li><a href="<?= BASE_URL ?>">Chính sách bảo mật</a></li>
                        <li><a href="<?= BASE_URL ?>">Thông tin vận chuyển</a></li>
                        <li><a href="<?= BASE_URL ?>">Chính sách đổi trả</a></li>
                        <li><a href="<?= BASE_URL ?>">Sơ đồ website</a></li>
                    </ul>

                    <ul>
                        <li><a href="<?= BASE_URL ?>">Tin tức</a></li>
                        <li><a href="<?= BASE_URL ?>">Dịch vụ</a></li>
                        <li><a href="<?= BASE_URL ?>">Sản phẩm</a></li>
                        <li><a href="<?= BASE_URL ?>">Liên hệ</a></li>
                        <li><a href="<?= BASE_URL ?>">Khuyến mãi</a></li>
                        <li><a href="<?= BASE_URL ?>">Đánh giá khách hàng</a></li>
                    </ul>

                </div>
            </div>

            <!-- Đăng ký nhận tin -->
            <div class="col-lg-4 col-md-12">
                <div class="footer__widget">

                    <h6>Đăng ký nhận tin</h6>

                    <p>
                        Nhận thông tin về sản phẩm mới và các chương trình khuyến mãi hấp dẫn từ Aroma Oil.
                    </p>

                    <form action="">
                        <input type="text" placeholder="Nhập email của bạn">
                        <button type="submit" class="site-btn">Đăng ký</button>
                    </form>

                    <div class="footer__widget__social">
                        <a href="#"><i class="fa fa-facebook"></i></a>
                        <a href="#"><i class="fa fa-instagram"></i></a>
                        <a href="#"><i class="fa fa-twitter"></i></a>
                        <a href="#"><i class="fa fa-pinterest"></i></a>
                    </div>

                </div>
            </div>

        </div>

        <!-- Copyright -->
        <div class="row">
            <div class="col-lg-12">
                <div class="footer__copyright">

                    <div class="footer__copyright__text">
                        <p>
                            ©
                            <script>
                                document.write(new Date().getFullYear());
                            </script>
                            Aroma Oil. Tất cả các quyền được bảo lưu.
                        </p>
                    </div>

                    <div class="footer__copyright__payment">
                        <img src="<?= BASE_URL ?>/public/assets/img/payment-item.png" alt="Phương thức thanh toán">
                    </div>

                </div>
            </div>
        </div>

    </div>
</footer>
      <!-- Footer Section End -->

      <!-- Js Plugins -->
      <script src="<?= BASE_URL ?>/public/assets/js/jquery-3.3.1.min.js"></script>
      <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.min.js"></script>
      <script src="<?= BASE_URL ?>/public/assets/js/jquery.nice-select.min.js"></script>
      <script src="<?= BASE_URL ?>/public/assets/js/jquery-ui.min.js"></script>
      <script src="<?= BASE_URL ?>/public/assets/js/jquery.slicknav.js"></script>
      <script src="<?= BASE_URL ?>/public/assets/js/mixitup.min.js"></script>
      <script src="<?= BASE_URL ?>/public/assets/js/owl.carousel.min.js"></script>
      <script src="<?= BASE_URL ?>/public/assets/js/main.js"></script>
    </body>
</html>
