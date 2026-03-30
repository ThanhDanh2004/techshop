<?php
class VNPayConfig {
    const VNPAY_TMN_CODE = "X4PYJWLW"; //
    const VNPAY_HASH_SECRET = "PG3GSYBW4WOY6FVQZL39J7S11WF97W1D"; //
    const VNPAY_URL = "https://sandbox.vnpayment.vn/paymentv2/vpcpay.html";
    // Đảm bảo URL này khớp với URL bạn chạy thực tế trên máy
    const VNPAY_RETURN_URL = "http://localhost/techshop/order/vnpay-return"; 

    public static function createPaymentUrl($orderId, $amount, $returnUrl) {
        $vnp_Amount = (int)($amount * 100); 
        $vnp_CreateDate = date('YmdHis');
        $vnp_IpAddr = $_SERVER['REMOTE_ADDR'] === '::1' ? '127.0.0.1' : $_SERVER['REMOTE_ADDR'];

        $inputData = array(
            "vnp_Version" => "2.1.0",
            "vnp_TmnCode" => self::VNPAY_TMN_CODE,
            "vnp_Amount" => $vnp_Amount,
            "vnp_Command" => "pay",
            "vnp_CreateDate" => $vnp_CreateDate,
            "vnp_CurrCode" => "VND",
            "vnp_IpAddr" => $vnp_IpAddr,
            "vnp_Locale" => "vn",
            "vnp_OrderInfo" => "Thanh toan don hang " . $orderId,
            "vnp_OrderType" => "other",
            "vnp_ReturnUrl" => $returnUrl,
            "vnp_TxnRef" => (string)$orderId
        );

        ksort($inputData);
        $query = "";
        $i = 0;
        $hashData = "";
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashData .= '&' . rawurlencode($key) . "=" . rawurlencode($value);
            } else {
                $hashData .= rawurlencode($key) . "=" . rawurlencode($value);
                $i = 1;
            }
            $query .= urlencode($key) . "=" . urlencode($value) . '&';
        }

        $vnp_Url = self::VNPAY_URL . "?" . $query;
        $vnpSecureHash = hash_hmac('sha512', $hashData, self::VNPAY_HASH_SECRET);
        $vnp_Url .= 'vnp_SecureHash=' . $vnpSecureHash;
        return $vnp_Url;
    }

    public static function verifyIpnResponse($responseData) {
        $vnp_SecureHash = $responseData['vnp_SecureHash'] ?? '';
        unset($responseData['vnp_SecureHash'], $responseData['vnp_SecureHashType']);
        ksort($responseData);
        $hashData = "";
        $i = 0;
        foreach ($responseData as $key => $value) {
            if ($i == 1) {
                $hashData .= '&' . rawurlencode($key) . "=" . rawurlencode($value);
            } else {
                $hashData .= rawurlencode($key) . "=" . rawurlencode($value);
                $i = 1;
            }
        }
        $secureHash = hash_hmac('sha512', $hashData, self::VNPAY_HASH_SECRET);
        return hash_equals(strtolower($secureHash), strtolower((string)$vnp_SecureHash));
    }

    public static function getReturnUrl() { return self::VNPAY_RETURN_URL; }
    public static function generateVerificationCode($id) { return strtoupper(substr(md5($id . time()), 0, 10)); }
}