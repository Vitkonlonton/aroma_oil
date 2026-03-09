<?php
return [
    "contact" => "HomeController@contact",

    "shop" => "SanPhamController@index",
    "product" => "SanPhamController@detail",
    "cart" => "SanPhamController@cart",
    "checkOut" => "SanPhamController@pay",
    
    "blog" => "NewsController@index",
    "blog-detail" => "NewsController@detail",

    "login" => "AccountController@login",
    "logout" => "AccountController@logout",
    "register" => "AccountController@register",
    "forgotPass" => "AccountController@forgotPass",

    "dashboard" => "DashboardController@index",
    "product_ad" => "DashboardController@product",
    "user_ad" => "DashboardController@user",
    "brand_ad" => "DashboardController@brand",
    "order_ad" => "DashboardController@order",
    "bill_ad" => "DashboardController@bill",
    "coupon_ad" => "DashboardController@coupon",

    "my_user" => "UserController@index",
    "my_order" => "UserController@order",
    "my_order_detail" => "UserController@orderDetail",
    "my_change_password" => "UserController@changePassword",

];