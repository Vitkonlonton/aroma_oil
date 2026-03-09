<?php
class PayOSService
{
    public static function taoThanhToanQRCode($orderCode, $amount)
    {
        $description = "DH $orderCode";
        $returnUrl   = "http://localhost".BASE_URL."/checkOut?pay=true&method=qr";
        $cancelUrl   = "http://localhost".BASE_URL."/checkOut";

        $clientId    = "5af509ec-8261-4be1-ba35-624e1ba7ea83";
        $apiKey      = "8f8e20be-633a-42a1-bd4c-994a8423e9fb";
        $checksumKey = "710181b9211c98a20e458f4b6318c2d0634e54f68503d7116c0c875be6968c9a";

        // ✅ Tạo chuỗi ký theo đúng thứ tự A-Z của key
        $dataToSign = "amount=$amount"
                    . "&cancelUrl=$cancelUrl"
                    . "&description=$description"
                    . "&orderCode=$orderCode"
                    . "&returnUrl=$returnUrl";

        echo "✅ Chuỗi ký: $dataToSign<br>";

        $signature = hash_hmac('sha256', $dataToSign, $checksumKey);

        $payload = [
            'orderCode'   => (int)$orderCode,
            'amount'      => (int)$amount,
            'description' => $description,
            'returnUrl'   => $returnUrl,
            'cancelUrl'   => $cancelUrl,
            'signature'   => $signature
        ];

        echo "<pre>";
        print_r($payload);
        echo "</pre>";

        // Gửi request
        $ch = curl_init("https://api-merchant.payos.vn/v2/payment-requests");
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_HTTPHEADER     => [
                "x-client-id: $clientId",
                "x-api-key: $apiKey",
                "Content-Type: application/json"
            ],
            CURLOPT_SSL_VERIFYPEER => false
        ]);

        $response   = curl_exec($ch);
        $httpCode   = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError  = curl_error($ch);
        curl_close($ch);

        if ($response === false) {
            die("❌ CURL thất bại: $curlError");
        }

        if ($httpCode !== 200) {
            die("❌ Gửi request thất bại. HTTP $httpCode. Response: $response");
        }

        $result = json_decode($response, true);

        if (!empty($result['data']['checkoutUrl'])) {
            return $result['data']['checkoutUrl'];
        } else {
            die("❌ Không có checkoutUrl! Response: " . print_r($result, true));
        }
    }
}