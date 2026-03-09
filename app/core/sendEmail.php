<?php
require_once BASE_PATH . "/public/assets/PHPMailer-master/src/PHPMailer.php";
require_once BASE_PATH . "/public/assets/PHPMailer-master/src/SMTP.php";
require_once BASE_PATH . "/public/assets/PHPMailer-master/src/Exception.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Hàm mẫu dùng để gửi mail
function sendEmail($toEmail, $toName, $subject, $htmlContent, $plainText = '') {
    $mail = new PHPMailer(true);

    // Cấu hình bảo mật SSL
    $mail->SMTPOptions = [
        'ssl' => [
            'verify_peer'       => false,
            'verify_peer_name'  => false,
            'allow_self_signed' => true
        ]
    ];

    try {
        // Cấu hình SMTP
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'tinhtrong10112004@gmail.com';
        $mail->Password   = 'hfso culp louy tmze'; // App password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;

        // Cấu hình người gửi
        $mail->setFrom('tinhtrong10112004@gmail.com', 'Aroma Oil');
        $mail->addAddress($toEmail, $toName);

        // Nội dung email
        $mail->isHTML(true);
        $mail->CharSet = 'UTF-8';
        $mail->Subject = $subject;
        $mail->Body    = $htmlContent;
        $mail->AltBody = $plainText;

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Lỗi gửi email: " . $mail->ErrorInfo);
        return false;
    }
}

// Hàm gửi mã xác nhận qua email
function sendVerificationEmail($toEmail, $toName, $code) {
    $subject = 'Xác thực tài khoản';
    $htmlContent = "
        <h3>Xin chào $toName!</h3>
        <p>Mã xác thực tài khoản của bạn là: <strong>$code</strong></p>
        <p style='color:red;'>Không chia sẻ mã này dưới mọi hình thức.</p>
    ";
    $plainText = "Xin chào $toName!\nMã xác thực tài khoản của bạn là: $code\nKhông chia sẻ mã này dưới mọi hình thức.";

    return sendEmail($toEmail, $toName, $subject, $htmlContent, $plainText);
}

// Hàm gửi voucher 
function sendCouponEmail($toEmail, $toName, $totalThisMonth, $couponCode) {
    $subject = 'Tri ân khách hàng';

    $htmlContent = "
        <h3>Xin chào $toName!</h3>
        <p>Cảm ơn quý khách đã tin tưởng và sử dụng dịch vụ của quán trong thời gian qua.</p>
        <p>Chi tiêu của quý khách trong tháng này là: <strong>" . number_format($totalThisMonth, 0, ',', '.') . " VNĐ</strong>.</p>
        <p>Chúng tôi xin gửi tặng quý khách mã giảm giá sau: <strong style='color:green;'>$couponCode</strong></p>
        <p><em>Lưu ý: Mã này chỉ có giá trị sử dụng một lần.</em></p>
        <p>Trân trọng,<br>Đội ngũ quán LoveSick Coffe</p>
    ";

    $plainText = "Xin chào $toName!\n"
        . "Cảm ơn quý khách đã sử dụng dịch vụ của quán.\n"
        . "Chi tiêu của quý khách trong tháng là: " . number_format($totalThisMonth, 0, ',', '.') . " VNĐ\n"
        . "Mã giảm giá của quý khách là: $couponCode\n"
        . "Lưu ý: Mã này chỉ có giá trị sử dụng một lần.\n"
        . "Trân trọng,\nLoveSick Coffe";

    return sendEmail($toEmail, $toName, $subject, $htmlContent, $plainText);
}