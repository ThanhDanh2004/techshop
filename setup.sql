-- Bảng người dùng
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('customer', 'admin') NOT NULL DEFAULT 'customer',
  address TEXT,
  phone VARCHAR(20),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bảng danh mục
CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL
);

-- Bảng sản phẩm
CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  specs TEXT,
  price DECIMAL(13,2) NOT NULL DEFAULT 0,
  stock INT NOT NULL DEFAULT 0,
  category_id INT,
  brand VARCHAR(100),
  image VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id)
);

-- Nếu đã có table cũ thì thêm cột specs (chạy 1 lần):
ALTER TABLE products ADD COLUMN IF NOT EXISTS specs TEXT;

-- Bảng đơn hàng
CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  name VARCHAR(255) NOT NULL,
  address TEXT NOT NULL,
  phone VARCHAR(20) NOT NULL,
  total DECIMAL(13,2) NOT NULL,
  status ENUM('pending','processing','shipping','completed','cancelled') NOT NULL DEFAULT 'pending',
  payment_method ENUM('cod','vnpay','momo','paypal') NOT NULL DEFAULT 'cod',
  payment_status ENUM('unpaid','pending','paid','failed') NOT NULL DEFAULT 'unpaid',
  verification_code VARCHAR(50),
  transaction_id VARCHAR(100),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Bảng chi tiết đơn hàng
CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL,
  price DECIMAL(13,2) NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id),
  FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Dữ liệu mẫu danh mục
INSERT INTO categories (name) VALUES
('Điện thoại'),
('Laptop'),
('Phụ kiện');

-- Dữ liệu mẫu sản phẩm (chạy một lần)
INSERT INTO products (name, description, price, stock, category_id, brand, image, created_at) VALUES
('iPhone 15 Pro', 'Điện thoại iPhone 15 Pro chính hãng', 25000000, 50, 1, 'Apple', 'iphone15pro.jpg', NOW()),
('iPhone 15', 'Điện thoại iPhone 15 chính hãng', 20000000, 70, 1, 'Apple', 'iphone15.jpg', NOW()),
('iPhone 14 Plus', 'iPhone 14 Plus pin trâu, hàng mới', 17000000, 40, 1, 'Apple', 'iphone14plus.jpg', NOW()),
('Samsung Galaxy S24', 'Điện thoại Galaxy S24 mới nhất', 18000000, 80, 1, 'Samsung', 'galaxy_s24.jpg', NOW()),
('Samsung Galaxy S24 Ultra', 'Galaxy S24 Ultra 5G, camera cực nét', 25000000, 45, 1, 'Samsung', 'galaxy_s24_ultra.jpg', NOW()),
('Samsung Galaxy A55', 'Đối thủ giá rẻ cấu hình tốt', 8400000, 120, 1, 'Samsung', 'galaxy_a55.jpg', NOW()),
('Xiaomi Redmi Note 15', 'Smartphone giá rẻ màn lớn', 6500000, 95, 1, 'Xiaomi', 'redmi_note15.jpg', NOW()),
('Xiaomi 14T Pro', 'Hiệu năng cao, camera 50MP', 14900000, 60, 1, 'Xiaomi', 'xiaomi_14tpro.jpg', NOW()),
('OPPO Reno 12', 'OPPO Reno 12 thiết kế mỏng nhẹ', 9300000, 70, 1, 'OPPO', 'oppo_reno12.jpg', NOW()),
('OPPO Find N6', 'Flagship màn gập xịn', 27900000, 20, 1, 'OPPO', 'oppo_findn6.jpg', NOW()),
('Vivo V29', 'Vivo V29 chụp ảnh đẹp', 8900000, 80, 1, 'Vivo', 'vivo_v29.jpg', NOW()),
('Nokia G62', 'Nokia bền bỉ, Android gốc', 5200000, 140, 1, 'Nokia', 'nokia_g62.jpg', NOW()),
('Realme 12 Pro+', 'Realme 12 Pro+ màn 120Hz', 10400000, 100, 1, 'Realme', 'realme_12proplus.jpg', NOW()),
('MacBook Air M2', 'Laptop MacBook Air chip M2', 32900000, 25, 2, 'Apple', 'macbook_air_m2.jpg', NOW()),
-- (nếu muốn demo) Cập nhật specs mẫu cho Realme 12 Pro+
-- UPDATE products SET specs = 'Màn hình: 6.7 inch 120Hz\nChip: Dimensity 7050\nRAM: 12GB\nBộ nhớ: 512GB\nPin: 5000mAh\nCamera: 50MP' WHERE name = 'Realme 12 Pro+';
('Dell XPS 13', 'Laptop Dell XPS 13 cấu hình cao', 27000000, 30, 2, 'Dell', 'dell_xps13.jpg', NOW()),
('Sony WH-1000XM5', 'Tai nghe chống ồn Sony', 8500000, 100, 3, 'Sony', 'sony_wh1000xm5.jpg', NOW());

-- Tạo admin mẫu nếu chưa tồn tại (password là 'admin123')
INSERT IGNORE INTO users (name, email, password, role) VALUES
('Admin', 'admin@techshop.local', '$2y$10$zQeP.2ijfmHqGaN9T1.QYeBlLZVDAYfLwCIFeeaQ/hnNLgEFLMp5S', 'admin');

-- Thêm trường thanh toán VNPay nếu chưa tồn tại (chạy 1 lần cho database cũ)
ALTER TABLE orders ADD COLUMN IF NOT EXISTS payment_method ENUM('cod','vnpay','momo','paypal') NOT NULL DEFAULT 'cod';
ALTER TABLE orders ADD COLUMN IF NOT EXISTS payment_status ENUM('unpaid','pending','paid','failed') NOT NULL DEFAULT 'unpaid';
ALTER TABLE orders ADD COLUMN IF NOT EXISTS verification_code VARCHAR(50);
ALTER TABLE orders ADD COLUMN IF NOT EXISTS transaction_id VARCHAR(100);
