<?php
// file tiện ích chứa các funtion

$status_options = [
    0 => 'Chưa xác nhận',
    1 => 'Đã xác nhận',
    2 => 'Đang giao hàng',
    3 => 'Đã hoàn thành'
];

function showAlert($message, $url, $button = "OK", $icon = "warning") {
echo '
<html>
<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
    .my-confirm-btn {
        background-color: #5F4842 !important;
        color: white !important;
        font-weight: bold;
        padding: 8px 16px;
        border-radius: 5px;
    }
    </style>
</head>
<body>
    <script>
    Swal.fire({
        icon: "' . $icon . '",
        title: "Thông báo",
        html: "<strong style=\'font-size: 18px\'>' . $message . '</strong>",
        confirmButtonText: "' . $button . '",
        customClass: {
            confirmButton: "my-confirm-btn"
        }
    }).then(() => {
        window.location.href = "' . $url . '";
    });
    </script>
</body>
</html>';
exit();
}

function tinhTongCart($carts) {
    $tong = 0;
    foreach ($carts as $cart) {
        $tong += $cart['total_price'];
    }
    return $tong;
}

function calculateShippingFee($district) {

    $shipping_zones = [
        'near' => ['Quận Tân Phú', 'Quận Tân Bình', 'Quận Bình Tân', 'Quận 11'],
        'medium' => ['Quận 10', 'Quận 5', 'Quận 6', 'Phú Nhuận'],
        'far' => ['Quận 1', 'Quận 3', 'Quận 4', 'Quận 7', 'Bình Thạnh', 'Gò Vấp'],
        'very_far' => ['Thủ Đức', 'Nhà Bè', 'Hóc Môn', 'Củ Chi', 'Cần Giờ']
    ];

    $shipping_fees = [
        'near' => 10000,
        'medium' => 20000,
        'far' => 35000,
        'very_far' => 40000
    ];

    // Mặc định nếu không nằm trong danh sách, tính xa nhất
    $shipping_fee = 50000;

    foreach ($shipping_zones as $zone => $districts) {
        if (in_array($district, $districts)) {
            $shipping_fee = $shipping_fees[$zone];
            break;
        }
    }

    return $shipping_fee;
}