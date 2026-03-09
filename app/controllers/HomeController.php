<?php
class HomeController extends Controller {
    public function index() {
        $db_brand = $this->model("Brand");
        $brandALL = $db_brand->getAllBrand();
        $db_product = $this->model("Product");
        $prodALL = $db_product->getProducts();
        $dbNews = $this->model("News");
        $NewsLatest = $dbNews->getNewsLatest();
        $this->view("layouts/client","client/home/index",[
            "prodALL" => $prodALL, 
            "brandALL" => $brandALL,
            "NewsLatest" => $NewsLatest
        ]);
    }
    
    public function error() {
        $this->view("layouts/client","client/home/error-404",[]);
    }

    public function contact() {
        $userId = $_SESSION['account']['id'] ?? 0;
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['feedback'])) {
            $fullname = trim($_POST['fullname']);
            $email = trim($_POST['email']);
            $phone = trim($_POST['phone']);
            $content = trim($_POST['content']);

            $db = $this->model('Feedback');
            $result = $db->themFeedback($userId, $fullname, $email, $phone, $content);
            if ($result) {
                echo "<script>alert('Cảm ơn bạn đã đóng góp ý kiến!');</script>";
            } else {
                echo "<script>alert('Đã xãy ra lỗi. Vui lòng đóng góp lại!');</script>";
            }               
        }
        $this->view("layouts/client","client/home/contact",[]);
    }


}