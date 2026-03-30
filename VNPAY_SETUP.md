# Hướng Dẫn Tích Hợp VNPay Thanh Toán - TechShop

## 📋 Tổng Quan

Ứng dụng TechShop đã được tích hợp chức năng thanh toán VNPay với mã xác thực đơn hàng. Người dùng có thể thanh toán trực tuyến qua VNPay và mỗi đơn hàng sẽ có một mã xác thực riêng.

## 🔧 Cấu Hình VNPay

### Bước 1: Đăng Ký Tài Khoản VNPay
1. Truy cập: [https://www.vnpayment.vn](https://www.vnpayment.vn)
2. Đăng ký tài khoản Merchant
3. Xác minh email và thông tin doanh nghiệp
4. Chờ phê duyệt (thường 1-3 ngày làm việc)

### Bước 2: Lấy Thông Tin Merchant
Sau khi tài khoản được phê duyệt:
1. Đăng nhập vào [https://merchant.vnpayment.vn](https://merchant.vnpayment.vn)
2. Vào mục **"Cấu hình"** → **"Công ty"**
3. Tìm các thông tin sau:
   - **Mã Merchant (TMN CODE)**: Dùng để xác định cửa hàng
   - **Secret Key**: Dùng để ký xác thực giao dịch
   - **Mã API**: Dùng cho các gọi API

### Bước 3: Cấu Hình Trong Ứng Dụng

#### File: `config/VNPayConfig.php`

```php
// Dòng 6-8: Cập nhật với thông tin của bạn
const VNPAY_TMN_CODE = "2QXER94D";  // Thay bằng Mã Merchant của bạn
const VNPAY_HASH_SECRET = "AJBFQP7Z9S0H7F4M8K3L1P0Q5R6T7U8V";  // Thay bằng Secret Key
const VNPAY_URL = "https://www.vnpayment.vn/paygate/pay.html";  // Sandbox để test
```

#### Các Giá Trị Cấu Hình:

| Thông Số | Giá Trị | Ghi Chú |
|----------|--------|--------|
| **VNPAY_TMN_CODE** | Mã Merchant của bạn | Lấy từ portal VNPay |
| **VNPAY_HASH_SECRET** | Secret Key | Lấy từ portal VNPay, bảo mật cao |
| **VNPAY_URL** (Sandbox) | `https://sandbox.vnpayment.vn/paygate/pay.html` | Dùng để test |
| **VNPAY_URL** (Production) | `https://www.vnpayment.vn/paygate/pay.html` | Dùng khi chính thức |
| **VNPAY_API_URL** (Sandbox) | `https://api.vnpayment.vn/merchant_confirm/ajaxQueryTransactionStatus` | Để kiểm tra trạng thái |
| **VNPAY_API_URL** (Production) | `https://api.vnpayment.vn/merchant_confirm/queryTransactionStatus` | Để kiểm tra trạng thái |

### Bước 4: Cấu Hình Return URL
Trong cấu hình VNPay Portal:
1. Vào **"Cấu hình"** → **"Thông tin cấu hình"**
2. Đặt **"Return URL"**:
   ```
   http://localhost/techshop/order/vnpay-return
   ```
   Hoặc trên production:
   ```
   https://your-domain.com/techshop/order/vnpay-return
   ```
3. Đặt **"IPN URL"** (Instant Payment Notification):
   ```
   http://localhost/techshop/order/vnpay-callback
   ```
   Hoặc trên production:
   ```
   https://your-domain.com/techshop/order/vnpay-callback
   ```

## 💳 Các Bước Thanh Toán

### Luồng Thanh Toán:
```
Khách hàng chọn VNPay
        ↓
Xem trang xác nhận (mã xác thực được tạo)
        ↓
Người dùng nhấn "THANH TOÁN VNPAY"
        ↓
Chuyển hướng đến VNPay
        ↓
Khách hàng chọn ngân hàng / ví
        ↓
Nhập thông tin thanh toán
        ↓
VNPay xác thực giao dịch
        ↓
Quay lại trang confirm hoặc lịch sử đơn
        ↓
Cập nhật trạng thái đơn hàng
```

### Dữ Liệu Được Lưu:
- **verification_code**: Mã xác thực duy nhất cho mỗi đơn hàng
- **payment_method**: Phương thức thanh toán (vnpay, momo, paypal, cod)
- **payment_status**: Trạng thái thanh toán (unpaid, pending, paid, failed)
- **transaction_id**: Mã giao dịch từ VNPay

## 🧪 Test Với Sandbox

### Tài Khoản Test
VNPay cung cấp tài khoản test:
- **Ngân hàng test**: VTPay International
- **Thẻ test**: 9704198526191432198 (thường được hỗ trợ)
- **Hạn sử dụng**: 12/31
- **CVC**: 123
- **OTP**: 123456

### Kiểm Tra Sandbox
1. Xác nhận `VNPAY_URL` là URL Sandbox
2. Đặt `VNPAY_TMN_CODE` và `VNPAY_HASH_SECRET` là của tài khoản Sandbox
3. Thực hiện thanh toán test

## 📱 Các Phương Thức Thanh Toán Được Hỗ Trợ

VNPay hỗ trợ:
- **Thẻ Tín Dụng / Ghi Nợ** (Domestic & International)
- **Tài Khoản Ngân Hàng** (Internet Banking)
- **Ví Điện Tử**:
  - VNPay
  - Momo
  - Zalo Pay
  - Và nhiều ví khác

## 🔐 Bảo Mật

### Các Biện Pháp Bảo Mật Đã Triển Khai:

1. **HMAC SHA512**: Tất cả giao dịch được ký nhằm ngăn chặn giả mạo
2. **Xác Minh Chữ Ký**: Hệ thống xác minh chữ ký từ VNPay trước khi cập nhật
3. **HTTPS**: Sử dụng SSL/TLS cho tất cả liên lạc
4. **IPN Callback**: Server-to-server xác thực chứ không chỉ rely trên user redirect
5. **Mã Xác Thực**: Mỗi đơn hàng có mã riêng để xác thực độc lập

## 📊 Trạng Thái Thanh Toán

### Enum: payment_status
| Giá Trị | Ý Nghĩa | Khi Nào |
|--------|--------|--------|
| **unpaid** | Chưa thanh toán | Đơn hàng COD hoặc thanh toán online chưa bắt đầu |
| **pending** | Chờ xử lý | Đang chờ VNPay xác nhận giao dịch |
| **paid** | Đã thanh toán | VNPay confirm thành công |
| **failed** | Thất bại | Giao dịch bị từ chối hoặc hủy |

## 🛠️ Debugging & Troubleshooting

### Kiểm Tra Logs
VNPay không sinh ra giao dịch:
```php
error_log("VNPay Payment URL: " . $paymentUrl);
error_log("Order ID: " . $orderId);
error_log("Amount: " . $order['total']);
```

### Lỗi Thường Gặp

#### 1. "Chữ ký không hợp lệ"
- **Nguyên nhân**: Secret Key sai
- **Giải pháp**: Kiểm tra lại `VNPAY_HASH_SECRET` trong VNPayConfig.php

#### 2. "Mã merchant không hợp lệ"
- **Nguyên nhân**: TMN Code sai
- **Giải pháp**: Kiểm tra lại `VNPAY_TMN_CODE` từ portal

#### 3. "Không kết nối được VNPay"
- **Nguyên nhân**: Firewall, URL sai, hoặc server không thể outbound
- **Giải pháp**:
  - Kiểm tra URL VNPay (Sandbox vs Production)
  - Kiểm tra firewall allow HTTPS port 443
  - Test curl: `curl https://sandbox.vnpayment.vn`

#### 4. IPN Callback không nhận được
- **Nguyên nhân**: IPN URL sai hoặc không accessible
- **Giải pháp**:
  - Kiểm tra IPN URL trong VNPay Portal
  - Đảm bảo `/order/vnpay-callback` có thể gọi từ bên ngoài
  - Kiểm tra logs: `/techshop/logs/vnpay.log`

## 📈 Database Schema

### Bảng: orders
```sql
ALTER TABLE orders ADD COLUMN IF NOT EXISTS payment_method ENUM('cod','vnpay','momo','paypal') NOT NULL DEFAULT 'cod';
ALTER TABLE orders ADD COLUMN IF NOT EXISTS payment_status ENUM('unpaid','pending','paid','failed') NOT NULL DEFAULT 'unpaid';
ALTER TABLE orders ADD COLUMN IF NOT EXISTS verification_code VARCHAR(50);
ALTER TABLE orders ADD COLUMN IF NOT EXISTS transaction_id VARCHAR(100);
```

**Chạy một lần**:
```bash
mysql -u root -p techshop < setup.sql
```

## 📞 Liên Hệ Hỗ Trợ

### VNPay Support:
- **Website**: https://www.vnpayment.vn
- **Hotline**: 1900 5555 (giờ hành chính)
- **Email**: support@vnpayment.vn

### TechShop Support:
- Kiểm tra `config/VNPayConfig.php` đã cấu hình đúng chưa
- Xem logs trong `views/order/*.php`
- Kiểm tra database: `SELECT * FROM orders WHERE id = X`

## 📚 Tài Liệu Thêm

- [VNPay Integration Document](https://vnpay.vn/merchants)
- [VNPay API Docs](https://sandbox.vnpayment.vn/apis/docs)
- [Payment Gateway Security Best Practices](https://owasp.org/www-community/attacks/Payment_Card_Industry_Data_Security_Standard)

---

**Phiên Bản**: 1.0  
**Ngày Cập Nhật**: March 24, 2026  
**Trạng Thái**: ✅ Production Ready
