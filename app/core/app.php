<?php
class App {
    protected $controller = 'HomeController';
    protected $method = 'index';
    protected $params = [];

    public function __construct() {
        try {
            $this->parse_url();
            
            $router = require_once BASE_PATH . "/app/core/router.php";
            $params = $this->controller;
            if (isset($router[$params])) {
                list($this->controller, $this->method) = explode("@", $router[$params] );
            }

            //Thêm controller theo đúng đường dẫn
            if (!file_exists(BASE_PATH . "/app/controllers/$this->controller.php")) {
                throw new Exception("Trang web bạn tìm kiếm không tồn tại");
            } 
            require_once BASE_PATH . "/app/controllers/$this->controller.php";

            //Khởi tạo controller đó
            if(!class_exists($this->controller)) {
                throw new Exception("Trang web bạn tìm kiếm không tồn tại");
            }
            $con = new $this->controller;
            
            //Gọi hàm trong controller đó
            $method = $this->method;
            if(!method_exists($con, $method)) {
                throw new Exception("Trang web bạn tìm kiếm không tồn tại");
            }
            $con -> $method($params, $this->params);
            // call_user_func_array([$con, $this->method], $this->params);
        } catch (Exception $e) {
            require_once BASE_PATH . "/app/controllers/HomeController.php";
            $con = new HomeController();
            $con->error();
        }
    }

    public function parse_url(){ //Tách dử liệu đường link
        $url = $_GET['url']??'';
        $url = rtrim($url, '/');
        if(!empty($url)){
            $path = explode('/',$url);
            $this->controller = $path[0]??'HomeController';
            // $this->method = $path[1]??'index';
            $this->params = array_slice($path, 1)??[];
        } 
    }
}