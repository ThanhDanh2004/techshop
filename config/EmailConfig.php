<?php
/**
 * Email Configuration using PHPMailer
 * Cấu hình gửi email qua Gmail SMTP
 */

class EmailConfig {
    // Đọc từ .env file
    private static $config = [];

    /**
     * Load environment variables from .env file
     */
    public static function loadEnv() {
        $envFile = __DIR__ . '/../.env';
        
        if (!file_exists($envFile)) {
            throw new Exception('.env file not found at ' . $envFile);
        }

        $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        
        foreach ($lines as $line) {
            // Bỏ qua comment lines
            if (strpos(trim($line), '#') === 0) {
                continue;
            }

            // Parse KEY=VALUE
            if (strpos($line, '=') !== false) {
                list($key, $value) = explode('=', $line, 2);
                $key = trim($key);
                $value = trim($value);
                
                // Loại bỏ quote nếu có
                if ((substr($value, 0, 1) === '"' && substr($value, -1) === '"') ||
                    (substr($value, 0, 1) === "'" && substr($value, -1) === "'")) {
                    $value = substr($value, 1, -1);
                }
                
                self::$config[$key] = $value;
            }
        }
    }

    /**
     * Get environment variable
     */
    public static function get($key, $default = null) {
        if (empty(self::$config)) {
            self::loadEnv();
        }
        return isset(self::$config[$key]) ? self::$config[$key] : $default;
    }

    /**
     * Get SMTP configuration
     */
    public static function getSmtpConfig() {
        return [
            'host' => self::get('MAIL_HOST', 'smtp.gmail.com'),
            'port' => intval(self::get('MAIL_PORT', 587)),
            'username' => self::get('MAIL_USERNAME'),
            'password' => self::get('MAIL_PASSWORD'),
            'encryption' => self::get('MAIL_ENCRYPTION', 'tls'),
            'from_address' => self::get('MAIL_FROM_ADDRESS'),
            'from_name' => self::get('MAIL_FROM_NAME', 'TechShop'),
        ];
    }

    /**
     * Validate SMTP configuration
     */
    public static function validateConfig() {
        $config = self::getSmtpConfig();
        
        if (empty($config['username'])) {
            throw new Exception('MAIL_USERNAME not configured in .env file');
        }
        
        if (empty($config['password'])) {
            throw new Exception('MAIL_PASSWORD not configured in .env file');
        }
        
        if (empty($config['from_address'])) {
            throw new Exception('MAIL_FROM_ADDRESS not configured in .env file');
        }
        
        return true;
    }
}

// Load environment variables at startup
try {
    EmailConfig::loadEnv();
} catch (Exception $e) {
    error_log("Warning: " . $e->getMessage());
}

?>
