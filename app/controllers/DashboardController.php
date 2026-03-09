<?php
class DashboardController extends Controller {

    public function index() {

        $db_dashboard = $this->model("Dashboard");

        $today      = [];
        $week       = [];
        $month      = [];
        $processing = [];
        $bestProducts = [];



        $today      = $db_dashboard->getTodayRevenue();
        $week       = $db_dashboard->getWeekRevenue();
        $month      = $db_dashboard->getMonthRevenue();
        $processing = $db_dashboard->getProcessingOrders();       
        $bestProducts = $db_dashboard->getBestSellingProducts();

        $this->view("layouts/server","server/index",[
            'today' => $today,
            'week' => $week,
            'month' => $month,
            'processing' => $processing,
            'bestProducts' => $bestProducts
        ]);
    }

    public function brand($slug) {
        $model = $this->model("Brand");

        $isModal  = false;
        $modeEdit = false;
        $message = null;
        $messageType = 'success';

        $brands = $model->getAllBrand();

        $brandModal = [
            'id' => null,
            'ten_nhan_hang' => '',
            'quoc_gia' => '',
            'mo_ta' => '',
            'hinh_anh' => '',
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (isset($_POST['submitModal'])) {

                $fileName = $brandModal['hinh_anh'];

                if (!empty($_FILES['hinh_anh']['name'])) {
                    $fileName = time() . '_' . $_FILES['hinh_anh']['name'];
                    move_uploaded_file(
                        $_FILES['hinh_anh']['tmp_name'],
                        './public/assets/img/brands/' . $fileName
                    );
                }

                if (!empty($_POST['id'])) {
                    // UPDATE
                    $result = !empty($_FILES['hinh_anh']['name'])
                        ? $model->updateBrand(
                            $_POST['id'],
                            $_POST['ten_nhan_hang'],
                            $_POST['quoc_gia'],
                            $_POST['mo_ta'],
                            $fileName
                        )
                        : $model->updateBrandNoImage(
                            $_POST['id'],
                            $_POST['ten_nhan_hang'],
                            $_POST['quoc_gia'],
                            $_POST['mo_ta']
                        );
                } else {
                    // CREATE
                    $result = $model->createBrand(
                        $_POST['ten_nhan_hang'],
                        $_POST['quoc_gia'],
                        $_POST['mo_ta'],
                        $fileName
                    );
                }

                if ($result) {
                    $message = "✅ Thao tác thành công!";
                } else {
                    $message = "❌ Không thành công, vui lòng thử lại!";
                    $messageType = "error";
                }
            }

            if (isset($_POST['delete'])) {
                if ($model->deleteBrand($_POST['id'])) {
                    $message = "🗑️ Xóa nhãn hàng thành công!";
                } else {
                    $message = "❌ Xóa thất bại, thử lại!";
                    $messageType = "error";
                }
            }

            if (isset($_POST['edit'])) {
                $modeEdit = true;
                $item = $model->getBrandByID($_POST['id']);

                if ($item) {
                    $brandModal = $item;
                    $isModal = true;
                }
            }

            if (isset($_POST['new'])) {
                $isModal = true;
            }

            if (isset($_POST['close_modal'])) {
                $isModal = false;
                $modeEdit = false;
            }

            $brands = $model->getAllBrand();
        }

        $this->view("layouts/server", "server/brand", [
            'brands' => $brands,
            'brandModal' => $brandModal,
            'modeEdit' => $modeEdit,
            'isModal' => $isModal,
            'message' => $message,
            'messageType' => $messageType,
        ]);
    }

    public function product($slug) {
        $db_product = $this->model("Product");
        $db_brand   = $this->model("Brand");

        $products = $db_product->getProducts_admin();
        $brands   = $db_brand->getAllBrand();

        $isModal = false;
        $modeEdit = false;
        $message = "";
        $messageType = "success";

        $productModal = [];

        if (isset($_POST['new'])) {
            $isModal = true;
        }

        if (isset($_POST['edit'])) {
            $modeEdit = true;
            $item = $db_product->getProductsById($_POST['id']);

            if ($item) {
                $productModal = $item;
                $isModal = true;
            }
        }

        if (isset($_POST['close_modal'])) {
            $isModal = false;
            $modeEdit = false;
        }

        if (isset($_POST['delete'])) {
            $result = $db_product->deleteProduct($_POST['id']);
            if ($result) {
                $message = "✅ Xóa sản phẩm thành công!";
            } else {
                $message = "❌ Xóa thất bại!";
                $messageType = "error";
            }
        }

        if (isset($_POST['submitModal'])) {

            $imgName = $productModal['hinh_anh'] ?? "";

            if (!empty($_FILES['hinh_anh']['name'])) {
                $imgName = time() . '_' . basename($_FILES['hinh_anh']['name']);
                move_uploaded_file(
                    $_FILES['hinh_anh']['tmp_name'],
                    "public/assets/img/product/" . $imgName
                );
            }

            if (!empty($_POST['id'])) {
                // UPDATE
                $result = !empty($_FILES['hinh_anh']['name'])
                    ? $db_product->updateProduct(
                        $_POST['id'],
                        $_POST['ten_san_pham'],
                        $_POST['id_nhan_hang'],
                        $_POST['mua'],
                        $_POST['gia'],
                        $_POST['mo_ta'],
                        $imgName,
                        $_POST['so_luong_con_lai'],
                    )
                    : $db_product->updateProductNoImage(
                        $_POST['id'],
                        $_POST['ten_san_pham'],
                        $_POST['id_nhan_hang'],
                        $_POST['mua'],
                        $_POST['gia'],
                        $_POST['mo_ta'],
                        $_POST['so_luong_con_lai']
                    );
            } else {
                // CREATE
                $result = $db_product->createProduct(
                    $_POST['ten_san_pham'],
                    $_POST['id_nhan_hang'],
                    $_POST['mua'],
                    $_POST['gia'],
                    $_POST['mo_ta'],
                    $imgName,
                    $_POST['so_luong_con_lai']
                );
            }

            if ($result) {
                $message = "✅ Thao tác thành công!";
            } else {
                $message = "❌ Không thành công, vui lòng thử lại!";
                $messageType = "error";
            }

        }
        $products = $db_product->getProducts_admin();

        $this->view("layouts/server", "server/product", [
            "products"     => $products,
            "brands"       => $brands,
            "isModal"      => $isModal,
            "modeEdit"     => $modeEdit,
            "productModal" => $productModal,
            "message"      => $message
        ]);
    }

    public function order($slug) {

        $status_options = [
            0 => 'Chưa xác nhận',
            1 => 'Đã xác nhận',
            2 => 'Đang giao hàng',
            3 => 'Đã hoàn thành',
            4 => 'Hủy đơn hàng',
        ];

        $isModal  = false;
        $detailModal = [];
        $message = null;
        $messageType = 'success';

        $db_bill = $this->model("Bill");
        $db_billDetail = $this->model("Bill_detail");
        $db_customer = $this->model("Customer");

        if (isset($_POST['close_modal'])) {
            $isModal = false;
            $modeEdit = false;
        }

        if (isset($_POST['detail'])) {

            $isModal = true;
            $billId = $_POST['id'];
                        // echo "CHi tiêt hóa đơn";
                        // echo $billId;
            $detailModal = $db_bill->getBillsById($billId);

            if ($detailModal) {
                $detailModal['customer'] =
                    $db_customer->getCustomer($billId);

                $detailModal['details'] =
                    $db_billDetail->getBillDetails($billId);
            }

            // print_r($detailModal);
        }

        if(isset($_POST['update_status'])){
            $result = $db_bill->updateStatus(
                $_POST['id'],
                $_POST['status']
            );

            if ($result) {
                $message = "✅ Cập nhật thành công!";
            } else {
                $message = "❌ Cập nhật không thành công!";
                $messageType = "error";
            }
        }

        $orders = $db_bill->getProcessingOrders();

        $this->view("layouts/server","server/order",[
            "orders"=>$orders,
            "status_options"=>$status_options,
            'isModal' => $isModal,
            'detailModal' => $detailModal,
            "message"      => $message,
            'messageType' => $messageType,
        ]);
    }

    public function user($slug) {
        $db_user = $this->model("User");

        $isModal = false;
        $modeEdit = false;
        $message = null;
        $messageType = 'success';

        $users = $db_user->getAllUsers();

        $userModal = [
            'id' => null,
            'full_name' => '',
            'email' => '',
            'phone' => '',
            'role' => 'user'
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (isset($_POST['edit'])) {
                $modeEdit = true;
                $isModal = true;

                $userModal = $db_user->getUserById($_POST['id']);
            }

            if (isset($_POST['submitModal'])) {
                echo $_POST['role'];

                $result = $db_user->updateUser(
                    $_POST['id'],
                    $_POST['full_name'],
                    $_POST['email'],
                    $_POST['phone'],
                    $_POST['role']
                );

                if ($result) {
                    $message = "✅ Cập nhật thành công!";
                } else {
                    $message = "❌ Cập nhật thất bại!";
                    $messageType = "error";
                }
            }

            if (isset($_POST['delete'])) {

                $result = $db_user->deleteUser($_POST['id']);

                $message = $result
                    ? "🗑️ Xóa tài khoản thành công!"
                    : "❌ Xóa thất bại!";
            }

            if (isset($_POST['close_modal'])) {
                $isModal = false;
                $modeEdit = false;
            }

            $users = $db_user->getAllUsers();
        }

        $this->view("layouts/server", "server/user", [
            'users' => $users,
            'userModal' => $userModal,
            'modeEdit' => $modeEdit,
            'isModal' => $isModal,
            'message' => $message,
            'messageType' => $messageType,
        ]);
    }



   
    public function feedback($slug) {
        $db = $this->model("Feedback");
        $feedbacks = $db->getAllFeedback();
        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['mark_seen'])) {
            $id = $_POST['id'];
            $db->updateStatusFeedback($id);
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_custom_email'])) {
            $toEmail = $_POST['email_to'];
            $toName = $_POST['name_to'];
            $subject = $_POST['email_subject'];
            $body = $_POST['email_body'];

            // Gọi hàm gửi mail tùy chỉnh
            sendEmail($toEmail, $toName, $subject, $body);
        }

        $this->view("layouts/server","server/feedback",[
            'feedbacks' => $feedbacks,
        ]);
    }

    public function bill($slug) {
        $dbBill = $this->model("Bill");
        $dbCustomer = $this->model("Customer");
        $dbDetail = $this->model("Bill_detail");

        $bills = $dbBill->getAllBills();

        foreach ($bills as $i => $bill) {
            $bills[$i]['customer'] = $dbCustomer->getCustomerInfo($bill["id"]);
            $bills[$i]['details'] = $dbDetail->getBillDetails($bill["id"]);
        }

        $this->view("layouts/server","server/bill",[
            'bills' => $bills,
        ]);
    }

    public function coupon($slug) {
        $model = $this->model("Coupon");
        $isModal = false;
        $modeEdit = false;
        $coupons = $model->getAllCoupon();
        $couponModal = [
            'id' => null,
            'code' => '',
            'discount_percent' => 0,
            'expires_at' => '',
            'is_active' => 0,
        ];
        $error = [];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Gộp tạo & cập nhật
            if (isset($_POST['submitModal'])) {
                $data = [
                    'code' => $_POST['code'],
                    'discount_percent' => $_POST['discount_percent'],
                    'expires_at' => $_POST['expires_at'] === '' ?? null,
                    'is_active' => $_POST['is_active'] ?? 0,
                ];

                if (isset($_POST['id']) && trim($_POST['id']) !== '') {
                    // Update
                    $model->updateCoupon(
                        $_POST['id'],
                        $data['code'],
                        $data['discount_percent'],
                        $data['expires_at'],
                        $data['is_active']
                    );
                } else {
                    // Create
                    $model->themCoupon(
                        $data['code'],
                        $data['discount_percent'],
                        $data['expires_at'],
                        $data['is_active']
                    );
                }

            }

            // Mở modal với dữ liệu khi nhấn nút sửa
            if (isset($_POST['edit'])) {
                $modeEdit = true;
                $item = $model->getCouponById($_POST['id']);
                $couponModal = [
                    'id' => $item['id'],
                    'code' => $item['code'],
                    'discount_percent' => $item['discount_percent'],
                    'expires_at' => $item['expires_at'],
                    'is_active' => $item['is_active'],
                ];
                $isModal = true;
            }

            // Xoá coupon
            if (isset($_POST['delete'])) {
                $model->deleteCoupon($_POST['id']);
            }

            // Mở modal thêm mới
            if (isset($_POST['new'])) {
                $isModal = true;
            }

            // Đóng modal (reset dữ liệu)
            if (isset($_POST['close_modal'])) {
                $isModal = false;
                $modeEdit = false;
                $couponModal = [
                    'id' => null,
                    'code' => '',
                    'discount_percent' => 0,
                    'expires_at' => '',
                    'is_active' => 0,
                ];
            }

            // Refresh lại danh sách
            $coupons = $model->getAllCoupon();

        }

        $this->view("layouts/server","server/coupon",[
            'coupons' => $coupons,
            'couponModal' => $couponModal,
            'modeEdit' => $modeEdit,
            'isModal' => $isModal,
        ]);
    }

}