<?php
/**
 * Email Service for TechShop
 * Xử lý các email cụ thể của TechShop
 */

require_once __DIR__ . '/../utils/Mailer.php';
require_once __DIR__ . '/../config/EmailConfig.php';

class EmailService {
    private $mailer;
    private $appUrl;

    public function __construct() {
        $this->mailer = new Mailer();
        $this->appUrl = 'http://' . $_SERVER['HTTP_HOST'] . '/techshop';
    }

    /**
     * Send verification code email
     * Gửi email mã xác thực đơn hàng
     */
    public function sendVerificationCode($order, $customerEmail) {
        try {
            // Load template
            $template = $this->loadTemplate('verification_code');

            // Replace placeholders
            $body = $this->replacePlaceholders($template, [
                'CUSTOMER_NAME' => htmlspecialchars($order['name']),
                'ORDER_ID' => $order['id'],
                'VERIFICATION_CODE' => htmlspecialchars($order['verification_code']),
                'TOTAL_AMOUNT' => number_format($order['total']),
                'PAYMENT_METHOD' => $this->getPaymentMethodName($order['payment_method']),
                'ORDER_STATUS' => $this->getOrderStatusName($order['status']),
                'APP_URL' => $this->appUrl,
            ]);

            // Send email
            $subject = "TechShop - Xác nhận đơn hàng #" . $order['id'];
            $success = $this->mailer->send($customerEmail, $subject, $body, true);

            if ($success) {
                error_log("Verification email sent to: " . $customerEmail . " for order #" . $order['id']);
            } else {
                error_log("Failed to send verification email to: " . $customerEmail);
            }

            return $success;
        } catch (Exception $e) {
            error_log("Email Service Error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Send payment confirmation email
     * Gửi email xác nhận thanh toán
     */
    public function sendPaymentConfirmation($order, $customerEmail) {
        try {
            $subject = "TechShop - Thanh toán thành công #" . $order['id'];
            
            $body = "<h2>Thanh toán thành công!</h2>";
            $body .= "<p>Xin chào " . htmlspecialchars($order['name']) . ",</p>";
            $body .= "<p>Giao dịch thanh toán của bạn đã được xác nhận. Đơn hàng sẽ được xử lý ngay.</p>";
            $body .= "<p>Mã đơn hàng: <strong>#" . $order['id'] . "</strong></p>";
            $body .= "<p>Tổng tiền: <strong>" . number_format($order['total']) . " VNĐ</strong></p>";
            $body .= "<p><a href='" . $this->appUrl . "/order/history'>Xem lịch sử đơn hàng</a></p>";

            return $this->mailer->send($customerEmail, $subject, $body, true);
        } catch (Exception $e) {
            error_log("Payment Email Error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Send order shipped email
     * Gửi email thông báo đơn hàng đã giao
     */
    public function sendOrderShipped($order, $customerEmail, $trackingCode = '') {
        try {
            $subject = "TechShop - Đơn hàng #" . $order['id'] . " đang giao";
            
            $body = "<h2>Đơn hàng của bạn đã bắt đầu giao!</h2>";
            $body .= "<p>Xin chào " . htmlspecialchars($order['name']) . ",</p>";
            $body .= "<p>Đơn hàng của bạn hiện đang trên đường giao đến địa chỉ:</p>";
            $body .= "<p><strong>" . htmlspecialchars($order['address']) . "</strong></p>";
            
            if (!empty($trackingCode)) {
                $body .= "<p>Mã theo dõi: <strong>" . htmlspecialchars($trackingCode) . "</strong></p>";
            }
            
            $body .= "<p><a href='" . $this->appUrl . "/order/view/" . $order['id'] . "'>Xem chi tiết đơn hàng</a></p>";

            return $this->mailer->send($customerEmail, $subject, $body, true);
        } catch (Exception $e) {
            error_log("Shipped Email Error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Send contact us email
     * Gửi email liên hệ
     */
    public function sendContactUs($name, $email, $subject, $message) {
        try {
            $adminEmail = EmailConfig::get('MAIL_FROM_ADDRESS');
            
            $body = "<h2>Tin nhắn liên hệ mới từ TechShop</h2>";
            $body .= "<p><strong>Từ:</strong> " . htmlspecialchars($name) . " (" . htmlspecialchars($email) . ")</p>";
            $body .= "<p><strong>Chủ đề:</strong> " . htmlspecialchars($subject) . "</p>";
            $body .= "<p><strong>Tin nhắn:</strong></p>";
            $body .= "<p>" . nl2br(htmlspecialchars($message)) . "</p>";

            return $this->mailer->send($adminEmail, "Contact: " . $subject, $body, true);
        } catch (Exception $e) {
            error_log("Contact Email Error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Load email template
     */
    private function loadTemplate($templateName) {
        $templateFile = __DIR__ . '/../templates/email/' . $templateName . '.html';
        
        if (!file_exists($templateFile)) {
            throw new Exception("Template file not found: " . $templateFile);
        }

        return file_get_contents($templateFile);
    }

    /**
     * Replace placeholders in template
     */
    private function replacePlaceholders($template, $replacements) {
        foreach ($replacements as $key => $value) {
            $template = str_replace('{{' . $key . '}}', $value, $template);
        }
        return $template;
    }

    /**
     * Get payment method name
     */
    private function getPaymentMethodName($method) {
        $methods = [
            'cod' => '💵 Thanh toán khi nhận hàng',
            'vnpay' => '💳 VNPay',
            'momo' => '📱 MoMo',
            'paypal' => '🌐 PayPal'
        ];
        return isset($methods[$method]) ? $methods[$method] : $method;
    }

    /**
     * Get order status name
     */
    private function getOrderStatusName($status) {
        $statuses = [
            'pending' => '⏳ Chờ xử lý',
            'processing' => '📦 Đang xử lý',
            'shipping' => '🚚 Đang giao hàng',
            'completed' => '✓ Hoàn thành',
            'cancelled' => '✗ Đã hủy'
        ];
        return isset($statuses[$status]) ? $statuses[$status] : $status;
    }

    /**
     * Get mailer errors
     */
    public function getErrors() {
        return $this->mailer->getErrors();
    }
}

?>
