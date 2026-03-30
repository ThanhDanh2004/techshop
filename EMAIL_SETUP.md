# Hướng Dẫn Gửi Email Mã Xác Thực - TechShop

## 📋 Tổng Quan

Ứng dụng TechShop đã tích hợp chức năng gửi email tự động. Khi khách hàng đặt hàng, hệ thống sẽ:
1. ✅ Tạo mã xác thực unique
2. 📧 Gửi email chứa mã xác thực
3. 💾 Lưu vào database
4. 📱 Hiển thị trên giao diện

## 🔧 Thiết Lập Ban Đầu

### Bước 1: Cấu Hình Email (File .env)

Mở file `.env` trong thư mục gốc và cấu hình:

```env
# Email Configuration - Gmail SMTP
MAIL_DRIVER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=nguyenthithuylinh0815@gmail.com
MAIL_PASSWORD=jlkb nkfa irva lobn
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=nguyenthithuylinh0815@gmail.com
MAIL_FROM_NAME=TechShop
```

**Giải thích:**
- `MAIL_HOST`: SMTP server của Gmail
- `MAIL_PORT`: Port SMTP (587 cho TLS)
- `MAIL_USERNAME`: Email Gmail gửi đi
- `MAIL_PASSWORD`: **App Password** (không phải mật khẩu Gmail thường)
- `MAIL_ENCRYPTION`: Loại encryption (tls hoặc ssl)

### Bước 2: Lấy App Password từ Gmail

1. Truy cập: [https://myaccount.google.com/security](https://myaccount.google.com/security)
2. Bật **"2-Step Verification"** (nếu chưa)
3. Vào **"App passwords"**
4. Chọn "Mail" + "Windows Computer"
5. Copy mật khẩu 16 ký tự
6. Dán vào `.env` → `MAIL_PASSWORD`

### Bước 3: Test Email (Optional)

Tạo file test sau để kiểm tra:

```php
<?php
require_once __DIR__ . '/services/EmailService.php';

$emailService = new EmailService();

// Test data
$order = [
    'id' => 1,
    'name' => 'Nguyễn Thị Thúy Linh',
    'verification_code' => 'ABC123XYZ789',
    'total' => 1500000,
    'payment_method' => 'vnpay',
    'status' => 'pending'
];

$result = $emailService->sendVerificationCode($order, 'test@example.com');

if ($result) {
    echo "✅ Email sent successfully!";
} else {
    echo "❌ Email failed to send!";
    echo "<pre>";
    print_r($emailService->getErrors());
    echo "</pre>";
}
?>
```

## 📧 Các Loại Email

### 1. **Verification Code Email** (📋 Mã Xác Thực)
**Khi nào gửi:** Ngay sau khi khách hàng đặt hàng  
**Nội dung:** Mã xác thực, thông tin đơn hàng  
**File:** `templates/email/verification_code.html`

### 2. **Payment Confirmation Email** (💳 Xác Nhận Thanh Toán)
**Khi nào gửi:** Khi thanh toán VNPay thành công  
**Nội dung:** Xác nhận giao dịch, chi tiết đơn hàng

### 3. **Order Shipped Email** (🚚 Thông Báo Giao Hàng)
**Khi nào gửi:** Admin cập nhật trạng thái "shipping"  
**Nội dung:** Địa chỉ giao, mã theo dõi (nếu có)

## 🔐 Bảo Mật

### ⚠️ Lưu Ý Quan Trọng

1. **Không commit .env lên Git:**
   ```bash
   # File .env đã được thêm vào .gitignore
   # Không đẩy thông tin nhạy cảm lên repository
   ```

2. **App Password không phải mật khẩu Gmail:**
   - Không dùng mật khẩu Gmail thường
   - Chỉ dùng App Password được tạo từ Google Account

3. **Giới hạn gửi email:**
   - Gmail cho phép gửi ~500 email/ngày từ App
   - Nếu vượt quá, cần nâng cấp

## 📠 Cad Sử Dụng EmailService

```php
require_once __DIR__ . '/services/EmailService.php';

$emailService = new EmailService();

// 1. Gửi mã xác thực
$emailService->sendVerificationCode($order, $customerEmail);

// 2. Gửi xác nhận thanh toán
$emailService->sendPaymentConfirmation($order, $customerEmail);

// 3. Gửi thông báo giao hàng
$emailService->sendOrderShipped($order, $customerEmail, $trackingCode);

// 4. Gửi email liên hệ
$emailService->sendContactUs($name, $email, $subject, $message);

// 5. Kiểm tra lỗi
$errors = $emailService->getErrors();
```

## 🧪 Troubleshooting

### ❌ Lỗi: "SMTP Connection Failed"

**Nguyên nhân:** Sai cấu hình SMTP hoặc firewall block

**Giải pháp:**
```php
// Kiểm tra .env
echo EmailConfig::get('MAIL_HOST'); // Phải là smtp.gmail.com
echo EmailConfig::get('MAIL_PORT'); // Phải là 587

// Kiểm tra firewall allow port 587
// Windows: Check Windows Firewall
// Linux: Check iptables
```

### ❌ Lỗi: "Password incorrect"

**Nguyên nhân:** Dùng mật khẩu Gmail thường thay vì App Password

**Giải pháp:**
- Loại bỏ mật khẩu Gmail cũ
- Tạo App Password mới từ Google Account
- Copy đúng 16 ký tự vào `.env`

### ❌ Lỗi: "Class PHPMailer not found"

**Nguyên nhân:** Subclass PHPMailer chưa cài

**Giải pháp:** System sẽ fallback sang native SMTP (email sẽ được log)

```bash
# Cài PHPMailer (optional - nếu có Composer)
composer require phpmailer/phpmailer
```

### ✅ Email không gửi nhưng không lỗi

**Kiểm tra logs:**
- Mở file `/logs/emails.log`
- Xem email đã được log chưa
- Kiểm tra file `/logs/` tìm error

## 📱 Kiểm Tra Email Gửi/Nhận

### Gửi Test Email:

```php
// Thêm vào file bất kỳ
require_once __DIR__ . '/services/EmailService.php';

$emailService = new EmailService();
$testOrder = [
    'id' => 999,
    'name' => 'Test User',
    'verification_code' => 'TEST123456789',
    'total' => 100000,
    'payment_method' => 'cod',
    'status' => 'pending'
];

$emailService->sendVerificationCode($testOrder, 'your-test-email@gmail.com');
```

## 🔄 Tích Hợp Với Các Tính Năng Khác

### Email Event Listeners

Thêm vào `OrderController.php`:

```php
// Khi tạo đơn hàng
$emailService->sendVerificationCode($order, $user['email']);

// Khi thanh toán VNPay thành công
if ($order['payment_status'] === 'paid') {
    $emailService->sendPaymentConfirmation($order, $user['email']);
}

// Khi admin cập nhật status thành 'shipping'
if ($newStatus === 'shipping') {
    $emailService->sendOrderShipped($order, $user['email'], $trackingCode);
}
```

### Admin Panel Integration

Thêm vào `AdminController.php`:

```php
// Khi admin cập nhật trạng thái đơn hàng
public function updateOrderStatus($orderId, $newStatus) {
    // ... update logic ...
    
    // Gửi email nếu cần
    if ($newStatus === 'shipping') {
        $emailService = new EmailService();
        $emailService->sendOrderShipped($order, $customerEmail);
    }
}
```

## 📊 Monitoring & Stats

### Kiểm Tra Email Log

```bash
# Xem tất cả email đã gửi
tail -f /techshop/logs/emails.log

# Đếm số email gửi hôm nay
grep "$(date +%Y-%m-%d)" /techshop/logs/emails.log | wc -l
```

## 🚀 Deployment (Production)

### Khi Deploy Lên Server Thực:

1. **Update .env:**
   ```env
   MAIL_HOST=smtp.gmail.com  # Giữ nguyên
   MAIL_PORT=587            # Giữ nguyên
   MAIL_USERNAME=your-email@gmail.com
   MAIL_PASSWORD=xxxx xxxx xxxx xxxx  # App Password
   APP_ENV=production       # Đổi thành production
   ```

2. **Cấp quyền folder logs:**
   ```bash
   chmod 755 /var/www/techshop/logs
   chmod 755 /var/www/techshop/templates
   ```

3. **Test từ production:**
   ```php
   // SSH vào server
   php -r "require 'services/EmailService.php'; $e = new EmailService(); $e->sendVerificationCode(...);"
   ```

## 📞 Support

- **Gmail Support:** https://support.google.com/mail
- **PHPMailer Docs:** https://github.com/PHPMailer/PHPMailer
- **Check Logs:** `/logs/emails.log` và PHP error log

---

**Phiên Bản:** 1.0  
**Ngày Update:** March 24, 2026  
**Status:** ✅ Ready to Use
