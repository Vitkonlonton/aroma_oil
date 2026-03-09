<?php
class AccountController extends Controller {
    
    public function login() {
        if(checkLogin()) {
            echo "<script>
                alert('Bạn đã đăng nhập rồi!');
                window.location.href = '" . BASE_URL . "';
            </script>";
        }
        $message = "";
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $phone = trim($_POST['phone']);
            $pass  = trim($_POST['password']);
            $db = $this->model('User');
            $account = $db->getUserByPhone($phone);
            if (!$account || !password_verify($pass, $account['password'])) {
                $message = 'Số điện hoặc mật khẩu không đúng';
            } else {
                $_SESSION['account'] = $account;
                echo "<script>
                    alert('Đã đăng nhập thành công!');
                    window.location.href = '" . BASE_URL . "';
                </script>";
                exit;
            }
        }

        $this->view("layouts/client","client/account/login",['message' => $message]
        );
    }
    
    public function logout() {
        session_unset();
        session_destroy();
        echo "<script>
            alert('Đã đăng xuất thành công!');
            window.location.href = '" . BASE_URL . "';
        </script>";
        exit;
        exit();
    }

    public function register() {
        if (checkLogin()) {
            echo "<script>
                alert('Bạn đã đăng nhập rồi!');
                window.location.href = '" . BASE_URL . "';
            </script>";
            exit;
        }

        $errors  = [];
        // Xử lý đăng ký và gửi mã xác thực
        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['register'])) {

            $fullname = trim($_POST["fullname"] ?? '');
            $email    = trim($_POST["email"] ?? '');
            $phone    = trim($_POST["phone"] ?? '');
            $password = trim($_POST["password"] ?? '');
            $confirm  = trim($_POST["confirm_password"] ?? '');

            $db = $this->model('User');

            if ($fullname === '') {
                $errors['fullname'] = "Vui lòng nhập họ tên!";
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = "Email không hợp lệ!";
            } elseif ($db->getUserByEmail($email)) {
                $errors['email'] = "Email đã tồn tại!";
            }

            if (!preg_match('/^[0-9]{10}$/', $phone)) {
                $errors['phone'] = "Số điện thoại không hợp lệ!";
            } elseif ($db->getUserByPhone($phone)) {
                $errors['phone'] = "Số điện thoại đã tồn tại!";
            }

            if (strlen($password) < 6) {
                $errors['password'] = "Mật khẩu tối thiểu 6 ký tự!";
            } elseif (!preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) {
                $errors['password'] = "Mật khẩu phải chứa chữ và số!";
            } elseif ($password !== $confirm) {
                $errors['password'] = "Mật khẩu xác nhận không khớp!";
            }

            if (empty($errors)) {
                $code = rand(100000, 999999);
                // Lưu thông tin tạm vào session
                $_SESSION['register_name'] = $fullname;
                $_SESSION['register_phone'] = $phone;
                $_SESSION['register_email'] = $email;
                $_SESSION['register_pass'] = password_hash($password, PASSWORD_DEFAULT);
                $_SESSION['verify_code'] = $code;

                if (sendVerificationEmail($email, $fullname, $code)) {
                    $_SESSION['step'] = 'verify';
                } else {
                    $errors['sendMail'] = "❌ Gửi email thất bại. Vui lòng thử lại.";
                }
            }
        }
        // Xác minh mã
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['verify'])) {
            $inputCode = $_POST['code'] ?? '';
            if ($inputCode == $_SESSION['verify_code']) {
                $db = $this->model('user');
                $result = $db->createUser(
                    $_SESSION['register_name'],
                    $_SESSION['register_email'],
                    $_SESSION['register_phone'],
                    $_SESSION['register_pass']);
                if ($result) {
                    session_unset(); // Xóa các biến phiên hiện tại
                    session_destroy(); // Kết thúc session
                    echo "<script>
                        alert('Đăng ký thành công! Vui lòng đăng nhập');
                        window.location.href = '" . BASE_URL . "/login';
                    </script>";
                    exit;
                } else {
                    session_unset();
                    session_destroy();
                    echo "<script>
                        alert('Đăng ký tài khoản không thành công. Vui lòng thử lại!');
                        window.location.href= '" . BASE_URL . "/register';
                    </script>";
                    exit;
                }
            } else {
                $errors['verify'] = "⚠️ Mã xác thực không đúng. Vui lòng kiểm tra lại.";
            }
        }
        // Thoát xác minh mã về trang register
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_verify'])) {
            session_unset(); // hoặc chỉ unset các trường liên quan
            // unset($_SESSION['step']);
            // unset($_SESSION['verify_code']);
            // unset($_SESSION['register_name']);
            // unset($_SESSION['register_email']);
            // unset($_SESSION['register_phone']);
            // unset($_SESSION['register_pass']);
        }

        $this->view("layouts/client","client/account/register",[
            'errors'  => $errors
        ]);
    }
    
    public function forgotPass() {
        if (checkLogin()) {
            echo "<script>
                alert('Bạn đã đăng nhập rồi!');
                window.location.href = '" . BASE_URL . "';
            </script>";
            exit;
        }
        $errors = [];
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['send_email'])) {
            $email = trim($_POST["email"]);
            
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = "Email không hợp lệ!";
            } else {
                $db = $this->model('user');
                $account = $db->getUserByEmail($email);
                if (!$account) {
                    $errors['email'] = 'Email chưa được đăng ký!';
                }
            }

            if (empty($errors)) {
                $code = rand(100000, 999999);
                $_SESSION['register_email'] = $email;
                $_SESSION['verify_code'] = $code;

                if (sendVerificationEmail($email, $account['full_name'], $code)) {
                    $_SESSION['step'] = 'verify';
                } else {
                    $errors['sendMail'] = "❌ Gửi email thất bại. Vui lòng thử lại.";
                }    
            }
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['resetPass'])) {
            $inputCode = trim($_POST['code']);
            $password = trim($_POST["password"]);
            $confirmPassword = trim($_POST["confirm_password"]);

            if ($inputCode != $_SESSION['verify_code']) {
                $errors['verify'] = "Vui lòng kiểm tra lại mã xác thực!";
            }

            if (strlen($password) < 6) {
                $errors['password'] = "Mật khẩu phải có ít nhất 6 ký tự!";
            } elseif (!preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) {
                $errors['password'] = "Mật khẩu phải chứa ít nhất một chữ cái và một số!";
            } elseif ($password !== $confirmPassword) {
                $errors['password'] = "Mật khẩu xác nhận không khớp!";
            }

            if (empty($errors)) {
                $db = $this->model('user');
                $result = $db->updatePasswordByEmail($_SESSION['register_email'], password_hash($password, PASSWORD_DEFAULT));
                if ($result) {
                    session_unset();
                    session_destroy();
                    echo "<script>
                        alert('Cập nhật mật khẩu thành công!');
                        window.location.href = '" . BASE_URL . "/login';
                    </script>";
                    exit;
                } else {
                    session_unset();
                    session_destroy();
                    echo "<script>
                        alert('Cập nhật mật khẩu không thành công. Hãy thử lại sao!');
                        window.location.href = '" . BASE_URL . "/forgotPass';
                    </script>";
                    exit;
                }
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_resetPass'])) {
            session_unset(); // hoặc chỉ unset các trường liên quan
            // unset($_SESSION['step']);
            // unset($_SESSION['verify_code']);
            // unset($_SESSION['register_name']);
            // unset($_SESSION['register_email']);
            // unset($_SESSION['register_phone']);
            // unset($_SESSION['register_pass']);
        }
        $this->view("layouts/client","client/account/forgotPass",['errors' => $errors]);
    }
    
}