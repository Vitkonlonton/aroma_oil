<?php
class UserController extends Controller {

    public function index() {
        if(!checkLogin()) {
            echo "<script>
                alert('Bạn chưa đăng nhập, không thể sử dụng trang này!');
                window.location.href = '" . BASE_URL . "';
            </script>";
        }
        $userId = $_SESSION['account']['id'];
        $dbUser = $this->model("User");
        $user = $dbUser -> getUserById($userId);
        $errors = [];
        $success = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['update'])) {
                $fullname = trim($_POST["fullname"] ?? '');
                $email    = trim($_POST["email"] ?? '');
                $phone    = trim($_POST["phone"] ?? '');

                // if ($fullname === '') {
                //     $errors['fullname'] = "Vui lòng nhập họ tên!";
                // }

                // if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                //     $errors['email'] = "Email không hợp lệ!";
                // } elseif ($dbUser->getUserByEmail($email)) {
                //     $errors['email'] = "Email đã tồn tại!";
                // }

                // if (!preg_match('/^[0-9]{10}$/', $phone)) {
                //     $errors['phone'] = "Số điện thoại không hợp lệ!";
                // } elseif ($dbUser->getUserByPhone($phone)) {
                //     $errors['phone'] = "Số điện thoại đã tồn tại!";
                // }

                if (empty($errors)) {
                    $dbUser->updateUser(
                        $userId,
                        $fullname,
                        $email,
                        $phone
                    );
                    $user = $dbUser->getUserById($userId);
                    $success = "Cập nhật thông tin thành công!";
                }
            }
        }
        $this->view("layouts/client", "client/user/index", [
            'user' => $user,
            'errors' => $errors,
            'success' => $success
        ]);
    }

    public function order() {
        if(!checkLogin()) {
            echo "<script>
                alert('Bạn chưa đăng nhập, không thể sử dụng trang này!');
                window.location.href = '" . BASE_URL . "';
            </script>";
        }
        $userId = $_SESSION['account']['id'];
        $db_bill = $this->model("Bill");
        $bills = $db_bill -> getAllBillsByUserId($userId);
        foreach ($bills as $i => $bill) {
            $db_billDetail = $this->model("Bill_detail");
            $bills[$i]['details'] = $db_billDetail->getBillDetails($bill["id"]);
        }
        $this->view("layouts/client","client/user/order",[
            "bills" => $bills
        ]);
    }

    public function orderDetail($lug, $id) {
        if(!checkLogin()){
            echo "<script>
                alert('Bạn chưa đăng nhập!');
                window.location.href='" . BASE_URL . "';
            </script>";
            exit;
        }

        $idBill = $id[0];
        $userId = $_SESSION['account']['id'];

        $db_bill       = $this->model("Bill");
        $db_customer   = $this->model("Customer");
        $db_billDetail = $this->model("Bill_detail");

        $bill = $db_bill->getBillsById($idBill);
        // if(empty($bill) || $bill['user_id'] != $userId){
        //     echo "<script>
        //         alert('Không có quyền truy cập!');
        //         window.location.href='" . BASE_URL . "';
        //     </script>";
        //     exit;
        // }

        $customer = $db_customer->getCustomer($idBill);
        $details = $db_billDetail->getBillDetails($idBill);


        $this->view("layouts/client","client/user/orderDetail",[
            "bill" => $bill,
            "customer" => $customer,
            "details" => $details
        ]);
    }

    public function changePassword() {
        if(!checkLogin()) {
            echo "<script>
                alert('Bạn chưa đăng nhập, không thể sử dụng trang này!');
                window.location.href = '" . BASE_URL . "';
            </script>";
        }

        $errors = [];
        $success = '';

        if(isset($_POST['change_password'])){

            $oldPassword = $_POST['old_password'];
            $newPassword = $_POST['new_password'];
            $confirmPassword = $_POST['confirm_password'];

            $db_user = $this->model("User");
            $user = $db_user->getUserById($_SESSION['account']['id']);
            
            if(!password_verify($oldPassword, $user['password'])){
                $errors['old_password'] = "Mật khẩu hiện tại không đúng";  
            }
            
            if(strlen($newPassword) < 6){
                $errors['new_password'] = "Mật khẩu tối thiểu 6 ký tự";
            }

            if($newPassword !== $confirmPassword){
                $errors['confirm_password'] = "Mật khẩu xác nhận không khớp";
            }

            if(empty($errors)){
                $hashPassword = password_hash($newPassword, PASSWORD_DEFAULT);

                $db_user->updatePassword(
                    $_SESSION['account']['id'],
                    $hashPassword
                );

                $success = "Đổi mật khẩu thành công!";
            }
        }

        $this->view("layouts/client","client/user/changePassword",[
            "errors" => $errors,
            "success" => $success
        ]);
    }

}