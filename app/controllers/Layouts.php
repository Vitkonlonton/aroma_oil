<?php
class Layouts{

    public static function getAllBrand() {
        require_once BASE_PATH . "/app/models/Brand.php";
        $db_brand = new Brand();
        $brands = $db_brand->getAllBrand();
        return $brands;
    }

    public static function getMyCart() {
        require_once BASE_PATH . "/app/models/Cart.php";
        $myCart = [
            "quantity" => 0,
            "total" => 0
        ];

        if (isset($_SESSION['account'])) {

            $db_cart = new Cart();

            $cart = $db_cart->getCartById_user($_SESSION['account']['id']); 

            if (!empty($cart)) {

                $myCart['quantity'] = array_reduce($cart, function($carry, $item) {
                    return $carry + $item['quantity'];
                }, 0);

                $myCart['total'] = array_reduce($cart, function($carry, $item) {
                    return $carry + $item['total_price'];
                }, 0);
                
            }
        }

        return $myCart;
    }
} 