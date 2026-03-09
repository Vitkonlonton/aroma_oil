<section class="breadcrumb-section set-bg"
    data-setbg="<?= BASE_URL ?>/public/assets/img/breadcrumb.jpg">

    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="breadcrumb__text">
                    <h2>Thanh toán</h2>
                    <div class="breadcrumb__option">
                        <a href="<?= BASE_URL ?>">Trang chủ</a>
                        <span>Thanh toán</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="checkout spad">
    <div class="container">    
        <div class="checkout__form">
            <h4>Thông tin sản phẩm</h4>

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
                                <?= number_format($item['quantity']) ?>
                            </td>

                            <td class="shoping__cart__total">
                                <?= number_format($item['total_price']) ?>đ
                            </td>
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

            <h4>Thông tin thanh toán</h4>

                <div class="row">

                    <div class="col-lg-8 col-md-6">
                        <form action="" method="POST">
                            <div class="checkout__input">
                                <p>Họ và Tên<span>*</span></p>
                                <input type="text" name="full_name" value="<?php echo $address['full_name'] ?>" required>
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="checkout__input">
                                        <p>Số điện thoại<span>*</span></p>
                                        <input type="text" name="phone" value="<?php echo $address['phone'] ?>" required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="checkout__input">
                                        <p>Email<span>*</span></p>
                                        <input type="email" name="email" value="<?php echo $address['email'] ?>" required>
                                    </div>
                                </div>
                            </div> 
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="checkout__input">
                                        <p>Tỉnh / Thành phố<span>*</span></p>
                                        <input type="text" name="city" value="<?php echo $address['city'] ?>" required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="checkout__input">
                                        <p>Quận / Huyện<span>*</span></p>
                                        <input type="text" name="district" value="<?php echo $address['district'] ?>" required>
                                    </div>
                                </div>
                            </div>
                            <div class="checkout__input">
                                <p>Địa chỉ<span>*</span></p>
                                <input type="text" name="specific" value="<?php echo $address['specific'] ?>" required>
                            </div>
                            <div class="checkout__input">
                                <p>Ghi chú đơn hàng</p>
                                <input type="text"
                                    name="note"
                                    placeholder="Ví dụ: Giao giờ hành chính..."
                                    value="<?php echo $address['note'] ?>">
                            </div>
                             <!-- <button type="submit" name="order" class="site-btn">
                                    ĐẶT HÀNG
                                </button> -->
                            <button type="submit" class="site-btn" name="send_address">
                                <?php echo empty($_SESSION['address'])? 'Gửi thông tin': 'Cập nhật thông tin'; ?>
                            </button>

                        </form>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <form action="" method="POST">
                            <div class="checkout__order">

                                <h4>Đơn hàng của bạn</h4>

                                <div class="checkout__order__products">
                                    Tổng tiền hàng <span><?= number_format($subtotal) ?></span>
                                </div>

                                <div class="checkout__order__subtotal">
                                    Phí vận chuyển <span><?= number_format($shipping_fee) ?>đ</span>
                                </div>

                                <div class="checkout__order__total">
                                    Tổng thanh toán <span><?= number_format($total) ?>đ</span>
                                </div>

                                <div class="checkout__input__checkbox">
                                    <label for="payment_cod">
                                        <input 
                                            type="radio"
                                            id="payment_cod"
                                            name="payment"
                                            value="COD"
                                            checked
                                        >
                                        Thanh toán khi nhận hàng (COD)
                                        <span class="checkmark"></span>
                                    </label>
                                </div>
                                <div class="checkout__input__checkbox">

                                    <label for="payment_qr">
                                        <input 
                                            type="radio"
                                            id="payment_qr"
                                            name="payment"
                                            value="QR"
                                        >
                                        Thanh toán online (QR / PayOS)
                                        <span class="checkmark"></span>
                                    </label>
                                </div>
                                <p>
                                    Thông tin cá nhân của bạn sẽ được sử dụng để xử lý đơn hàng
                                    và nâng cao trải nghiệm mua sắm.
                                </p>

                                <button type="submit" name="order" class="site-btn">
                                    ĐẶT HÀNG
                                </button>

                            </div>
                        </form>
                    </div>

                </div>
            </form>
        </div>
    </div>
</section>
