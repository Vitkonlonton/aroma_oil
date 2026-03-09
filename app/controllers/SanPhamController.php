<?php
class SanPhamController extends Controller {

    public function index() {
        $db_brand = $this->model("Brand");
        $db_product = $this->model("Product");

        $brandALL = $db_brand->getAllBrand();

        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $limit = 6;
        $offset = ($page - 1) * $limit;

        $filter = [];

        if (!empty($_GET['search'])) {
            $filter['search'] = trim($_GET['search']);
        }

        if (!empty($_GET['brand'])) {
            $filter['brand'] = (int)$_GET['brand'];
        }

        $prod = $db_product->getProducts($filter, $limit, $offset);
        $total = $db_product->getProducts($filter, 0, 0, true);

        $totalPage = ceil($total / $limit);

        $this->view("layouts/client","client/sanPham/shop",[
            "prod" => $prod,
            "brand" => $brandALL,
            "page" => $page,
            "totalPage" => $totalPage
        ]);
    }
    
    public function detail($slug, $id) {
        if (!isset($id[0]) || empty($id[0]) || !is_numeric($id[0])) {
            return $this->view("layouts/client", "client/error/404", []);
        }

        $product_id = intval($id[0]);

        $db = $this->model("Product");
        $sp = $db->getProductsById($product_id);

        if (!$sp) {
            return $this->view("layouts/client", "client/error/404", []);
        }

        $cungMua = $db->layCungMua($sp['mua'], $product_id);

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!checkLogin()) {
                echo "<script>
                    alert('Bạn chưa đăng nhập!');
                    window.location.href='" . BASE_URL . "';
                </script>";
                exit;
            } elseif(isset($_POST["addCart"])) {
                $quantily = ($_POST["quantity"]);
                $id_prod = $_POST["id"] ?? $id[0];
                $db_cart = $this->model("Cart");
                $result = $db_cart->checkCart($_SESSION['account']['id'], $id_prod);
                if ($result) {
                    if ($db_cart->update_cart_quantity($result['id'], $quantily)) {
                        echo "<script>alert('Cập nhật sản phẩm thành công');</script>";
                    } else {
                        echo "<script>alert('Cập nhật thất bại. Thử lại sau!');</script>";
                    }
                } else {
                    if ($db_cart->createCart($_SESSION['account']['id'], $id_prod, $quantily)) {
                        echo "<script>alert('Cập nhật sản phẩm thành công');</script>";
                    } else {
                        echo "<script>alert('Cập nhật thất bại. Thử lại sau!');</script>";
                    }
                }
            }
        }

        return $this->view("layouts/client", "client/sanPham/shop-detail", [
            "sp" => $sp,
            "cungMua" => $cungMua
        ]);
    }

    public function cart() {
        if (!checkLogin()) {
            echo "<script>
                alert('Bạn chưa đăng nhập!');
                window.location.href='" . BASE_URL . "';
            </script>";
            exit;
        }

        $dbCart = $this->model("Cart");
        $userId = $_SESSION['account']['id'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $cartId = $_POST['cart_id'] ?? null;

            if (!$cartId) {
                header("Location: " . BASE_URL . "/cart");
                exit;
            }

            if (isset($_POST['remove'])) {

                $result = $dbCart->delete_cart_once($cartId);

                $_SESSION['success'] = $result
                    ? "Xóa sản phẩm thành công"
                    : "Xóa thất bại";

            } elseif (isset($_POST['increment'])) {

                $result = $dbCart->update_cart_quantity($cartId, 1);

                $_SESSION['success'] = $result
                    ? "Đã tăng số lượng"
                    : "Cập nhật thất bại";
            } elseif (isset($_POST['decrement'])) {

                $cartItem = $dbCart->getCartById($cartId);
                // $_SESSION['success'] = $cartItem['quantity'];

                if ($cartItem && $cartItem['quantity'] <= 1) {

                    $result = $dbCart->delete_cart_once($cartId);

                    $_SESSION['success'] = "Sản phẩm đã được xoá";

                } else {

                    $result = $dbCart->update_cart_quantity($cartId, -1);

                    $_SESSION['success'] = $result
                        ? "Đã giảm số lượng"
                        : "Cập nhật thất bại";
                }
            }

            header("Location: " . BASE_URL . "/cart");
            exit;
        }

        $carts = $dbCart->getCartById_user($userId);
        $subtotal = tinhTongCart($carts);

        $this->view(
            "layouts/client",
            "client/sanPham/cart",
            ['carts' => $carts, 'subtotal' => $subtotal]
        );
    }

    public function pay() {
        if (!checkLogin()) {
            echo "<script>
                alert('Bạn chưa đăng nhập!');
                window.location.href='" . BASE_URL . "';
            </script>";
            exit;
        }

        $dbCart = $this->model("Cart");
        $userId = $_SESSION['account']['id'];
        $carts = $dbCart->getCartById_user($userId);
        if (!$carts) {
            echo "<script>
                alert('Hãy thêm sản phẩm vào giỏ hàng!');
                window.location.href='" . BASE_URL . "';
            </script>";
            exit;
        }
        $shipping_fee = 0;
        $subtotal = tinhTongCart($carts);
        $total = $subtotal + $shipping_fee;
        $address = [
            'full_name' => $_SESSION['account']['full_name'],
            'email' => $_SESSION['account']['email'],
            'phone' => $_SESSION['account']['phone'],
            'city' => $_SESSION['address']['city'] ?? "",
            'district' => $_SESSION['address']['district']?? "",
            'specific' => $_SESSION['address']['specific']?? "",
            'note' => $_SESSION['address']['note']?? "",
        ];
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (isset($_POST['send_address'])) {
                $address['full_name'] = trim($_POST["full_name"]);
                $address['email'] = trim($_POST["email"]);
                $address['phone'] = trim($_POST["phone"]);
                $address['city'] = $_POST["city"];
                $address['district'] = $_POST["district"];
                $address['specific'] = trim($_POST["specific"]);
                $address['note'] = trim($_POST["note"]);

                $_SESSION['address'] = $address;
                // $shipping_fee = calculateShippingFee($address['district']);
                $shipping_fee = 0;
                $_SESSION['shipping_fee'] = $shipping_fee;
                $total = $subtotal + $shipping_fee;
            }
            if (isset($_POST['order'])) {
                $payment = $_POST['payment'] ?? 'COD';

                if (empty($_SESSION['address'])) {
                    echo "<script>alert('Vui lòng điền thông tin nhận hàng!');</script>";
                    return;
                }

                // Tính toán tổng tiền
                $total_amount = $subtotal;
                // $total_amount = $subtotal + $shipping_fee;

                // Nếu là thanh toán COD
                if ($payment === 'COD') {
                    try {
                        $db_bill = $this->model("Bill");
                        // $id_bill = $db_bill->createBill($userId, $subtotal, $shipping_fee, $note);
                        $id_bill = $db_bill->createBill($userId, $subtotal, 0, $address['note']);

                        $db_billDetail = $this->model("Bill_detail");
                        foreach ($carts as $i) {
                            $db_billDetail->createBillDetail($id_bill, $i["id_prod"], $i["quantity"], $i["product_price"]);
                        }

                        $db_customer = $this->model("Customer");
                        $addr = $_SESSION['address'];
                        $db_customer->createCustomers(
                            $addr['full_name'], $addr['email'], $addr['phone'],
                            $addr['city'], $addr['district'],
                            $addr['specific'], $id_bill
                        );

                        // Xoá giỏ hàng & session liên quan
                        $db_cart = $this->model("Cart");
                        $db_cart->delete_cart_all($userId);
                        unset($_SESSION['address'], $_SESSION['shipping_fee'], $_SESSION['discount_code']);

                        showAlert("Cảm ơn bạn đã đặt hàng! Mã đơn hàng: $id_bill", BASE_URL, "Xem chi tiết đơn hàng", "success");

                    } catch (PDOException $e) {
                        echo "Lỗi SQL: " . $e->getMessage();
                    }
                }

                // Nếu là thanh toán bằng QR
                else if ($payment === 'QR') {
                    $orderCode = time() . $userId; // OrderCode duy nhất

                    // Gọi hàm tạo thanh toán QR
                    $checkoutUrl = PayOSService::taoThanhToanQRCode($orderCode, $total_amount/100);

                    if ($checkoutUrl) {
                        header("Location: $checkoutUrl");
                        exit();
                    } else {
                        echo "<script>alert('Không tạo được mã QR thanh toán!');</script>";
                    }
                }
            }
        }
        $pay = $_GET['pay'] ?? null;
        $method = $_GET['method'] ?? null;
        if ($pay == 'true' && $method  == 'qr') {
            try {
                $db_bill = $this->model("Bill");
                // $id_bill = $db_bill->createBill($userId, $subtotal, $shipping_fee, $note);
                $id_bill = $db_bill->createBill($userId, $subtotal, 0, $address['note']);

                $db_billDetail = $this->model("Bill_detail");
                foreach ($carts as $i) {
                    $db_billDetail->createBillDetail($id_bill, $i["id_prod"], $i["quantity"], $i["product_price"]);
                }

                $db_customer = $this->model("Customer");
                $addr = $_SESSION['address'];
                $db_customer->createCustomers(
                    $addr['full_name'], $addr['email'], $addr['phone'],
                    $addr['city'], $addr['district'],
                    $addr['specific'], $id_bill
                );

                // Xoá giỏ hàng & session liên quan
                $db_cart = $this->model("Cart");
                $db_cart->delete_cart_all($userId);
                unset($_SESSION['address'], $_SESSION['shipping_fee'], $_SESSION['discount_code']);

                showAlert("Cảm ơn bạn đã đặt hàng! Mã đơn hàng: $id_bill", BASE_URL, "Xem chi tiết đơn hàng", "success");

            } catch (PDOException $e) {
                echo "Lỗi SQL: " . $e->getMessage();
            }
        }
        $this->view("layouts/client","client/sanPham/pay",[
            'carts' => $carts,
            'address' => $address,
            // 'errors' => $errors,
            'subtotal' => $subtotal,
            'shipping_fee' => $shipping_fee,
            // 'discount' => $discount,
            'total' => $total,
        ]);
    }

}