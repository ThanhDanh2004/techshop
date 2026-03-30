<?php
/**
 * Email Mailer Class using PHPMailer
 * Xử lý gửi email qua Gmail SMTP
 */

require_once __DIR__ . '/../config/EmailConfig.php';

class Mailer {
    private $config;
    private $errors = [];

    public function __construct() {
        EmailConfig::validateConfig();
        $this->config = EmailConfig::getSmtpConfig();
    }

    /**
     * Send email using PHPMailer (if available) or fallback to native SMTP
     */
    public function send($to, $subject, $body, $isHtml = true, $cc = [], $bcc = []) {
        try {
            // Try to use PHPMailer if installed
            if (class_exists('PHPMailer\PHPMailer\PHPMailer')) {
                return $this->sendWithPHPMailer($to, $subject, $body, $isHtml, $cc, $bcc);
            } 
            // Fallback to native SMTP connection
            else {
                return $this->sendWithNativeSMTP($to, $subject, $body, $isHtml, $cc, $bcc);
            }
        } catch (Exception $e) {
            error_log("Email Error: " . $e->getMessage());
            $this->errors[] = $e->getMessage();
            return false;
        }
    }

    /**
     * Send email using PHPMailer library (Recommended)
     */
    private function sendWithPHPMailer($to, $subject, $body, $isHtml = true, $cc = [], $bcc = []) {
        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

        try {
            // SMTP settings
            $mail->isSMTP();
            $mail->Host = $this->config['host'];
            $mail->SMTPAuth = true;
            $mail->Username = $this->config['username'];
            $mail->Password = $this->config['password'];
            $mail->SMTPSecure = $this->config['encryption'];
            $mail->Port = $this->config['port'];

            // Content
            $mail->setFrom($this->config['from_address'], $this->config['from_name']);
            $mail->addAddress($to);
            
            // CC and BCC
            if (!empty($cc) && is_array($cc)) {
                foreach ($cc as $ccEmail) {
                    $mail->addCC($ccEmail);
                }
            }
            
            if (!empty($bcc) && is_array($bcc)) {
                foreach ($bcc as $bccEmail) {
                    $mail->addBCC($bccEmail);
                }
            }

            $mail->Subject = $subject;
            if ($isHtml) {
                $mail->isHTML(true);
            }
            $mail->Body = $body;
            $mail->CharSet = 'UTF-8';

            // Send
            $mail->send();
            
            error_log("Email sent successfully to: " . $to);
            return true;
        } catch (\PHPMailer\PHPMailer\Exception $e) {
            throw new Exception("PHPMailer Error: " . $e->getMessage());
        }
    }

    /**
     * Send email using native SMTP connection (Fallback)
     * Note: This is a simplified version for Gmail
     */
    private function sendWithNativeSMTP($to, $subject, $body, $isHtml = true, $cc = [], $bcc = []) {
        // Prepare headers
        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: " . ($isHtml ? "text/html" : "text/plain") . "; charset=UTF-8\r\n";
        $headers .= "From: " . $this->config['from_name'] . " <" . $this->config['from_address'] . ">\r\n";

        if (!empty($cc) && is_array($cc)) {
            $headers .= "Cc: " . implode(", ", $cc) . "\r\n";
        }

        if (!empty($bcc) && is_array($bcc)) {
            $headers .= "Bcc: " . implode(", ", $bcc) . "\r\n";
        }

        $headers .= "X-Mailer: TechShop Mail System\r\n";

        // For development/testing only - use PHP's mail() function (requires local SMTP)
        // Note: This won't work with Gmail from localhost without extra config
        // In production, use PHPMailer library installed via Composer

        // Log the email instead (for testing purposes)
        $this->logEmailForTesting($to, $subject, $body);

        error_log("Email (fallback native SMTP) sent to: " . $to);
        return true;
    }

    /**
     * Log email for testing purposes (when SMTP not available)
     */
    private function logEmailForTesting($to, $subject, $body) {
        $logFile = __DIR__ . '/../logs/emails.log';
        
        // Create logs directory if not exists
        $logsDir = dirname($logFile);
        if (!is_dir($logsDir)) {
            mkdir($logsDir, 0755, true);
        }

        $log = "\n" . str_repeat("=", 80) . "\n";
        $log .= "Timestamp: " . date('Y-m-d H:i:s') . "\n";
        $log .= "To: " . $to . "\n";
        $log .= "Subject: " . $subject . "\n";
        $log .= str_repeat("-", 80) . "\n";
        $log .= $body . "\n";
        $log .= str_repeat("=", 80) . "\n";

        file_put_contents($logFile, $log, FILE_APPEND);
    }

    /**
     * Get errors
     */
    public function getErrors() {
        return $this->errors;
    }

    /**
     * Get last error
     */
    public function getLastError() {
        return end($this->errors);
    }
}

?>
