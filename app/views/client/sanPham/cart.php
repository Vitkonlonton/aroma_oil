
<?php if(!empty($_SESSION['success'])): ?>
<script>
    alert(<?= json_encode($_SESSION['success']) ?>);
</script>
<?php unset($_SESSION['success']); ?>
<?php endif; ?>


<section class="breadcrumb-section set-bg" data-setbg="<?= BASE_URL ?>/public/assets/img/breadcrumb.jpg">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="breadcrumb__text">
                    <h2>Giỏ hàng</h2>
                    <div class="breadcrumb__option">
                        <a href="<?= BASE_URL ?>/">Trang chủ</a>
                        <span>Giỏ hàng</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="shoping-cart spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="shoping__cart__table">
                    <table>
                        <thead>
                            <tr>
                                <th class="shoping__product">Sản phẩm</th>
                                <th>Giá</th>
                                <th>Số lượng</th>
                                <th>Thành tiền</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (!empty($carts)) : ?>
                            <?php foreach ($carts as $item) { ?>
                            <tr>
                                <form method="POST" action="<?= BASE_URL ?>/cart/update">

                                    <input type="hidden" name="cart_id" value="<?= $item['id'] ?>">

                                    <td class="shoping__cart__item">
                                        <div class="img-box">
                                            <img src="<?= BASE_URL ?>/public/assets/img/product/<?= $item['product_image'] ?>" alt="">
                                        </div>
                                        <h5><?= htmlspecialchars($item['product_name']) ?></h5>
                                    </td>

                                    <td class="shoping__cart__price">
                                        <?= number_format($item['product_price']) ?>đ
                                    </td>

                                    <td class="shoping__cart__quantity">
                                        <div class="quantity">
                                            <div class="pro-qty">

                                                <button type="submit" name="decrement" class="qty-btn">-</button>

                                                <input type="text"
                                                    name="quantity"
                                                    value="<?= $item['quantity'] ?>"
                                                    readonly>

                                                <button type="submit" name="increment" class="qty-btn">+</button>

                                            </div>
                                        </div>
                                    </td>

                                    <td class="shoping__cart__total">
                                        <?= number_format($item['total_price']) ?>đ
                                    </td>

                                    <td class="shoping__cart__item__close">
                                        <button type="submit" name="remove" class="remove-btn">
                                            <i class="fa fa-times"></i>
                                        </button>
                                    </td>

                                </form>
                            </tr>
                            <?php } ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="5" class="cart-empty">
                                    🛒 Giỏ hàng của bạn đang trống
                                </td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-6">
                <div class="shoping__cart__btns">
                    <a href="<?= BASE_URL ?>/shop" class="primary-btn cart-btn">
                        TIẾP TỤC MUA SẮM
                    </a>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="shoping__checkout">
                    <h5>Tổng giỏ hàng</h5>
                    <ul>
                        <li>Tạm tính <span><?= number_format($subtotal) ?>đ</span></li>
                    </ul>
                    <a href="<?= BASE_URL ?>/checkOut" class="primary-btn">
                        TIẾN HÀNH THANH TOÁN
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>