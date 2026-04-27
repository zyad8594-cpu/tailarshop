CREATE DATABASE IF NOT EXISTS tailorshop;
USE tailorshop;
-- ============================================================
-- نظام إدارة مشغل خياطة الملابس - قاعدة بيانات متكاملة
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ------------------------------------------------------------
-- 1. جدول العملاء
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS customers (
    customer_id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    alternative_phone VARCHAR(20),
    address TEXT,
    email VARCHAR(100),
    registration_date DATE DEFAULT CURRENT_DATE,
    notes TEXT,
    is_active BOOLEAN DEFAULT TRUE
);

-- ------------------------------------------------------------
-- 2. جدول أنواع الملابس
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS garment_types (
    type_id INT PRIMARY KEY AUTO_INCREMENT,
    type_name VARCHAR(50) NOT NULL,
    base_price DECIMAL(10,2),
    estimated_days INT,
    description TEXT
);

-- ------------------------------------------------------------
-- 3. جدول الأقمشة
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS fabrics (
    fabric_id INT PRIMARY KEY AUTO_INCREMENT,
    fabric_name VARCHAR(100) NOT NULL,
    color VARCHAR(50),
    price_per_meter DECIMAL(10,2),
    stock_quantity DECIMAL(10,2) DEFAULT 0,
    supplier VARCHAR(100),
    reorder_level DECIMAL(10,2)
);

-- ------------------------------------------------------------
-- 4. جدول المقاسات
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS measurements (
    measurement_id INT PRIMARY KEY AUTO_INCREMENT,
    customer_id INT NOT NULL,
    garment_type_id INT NOT NULL,
    measurement_date DATE DEFAULT CURRENT_DATE,
    chest DECIMAL(5,1),
    waist DECIMAL(5,1),
    hips DECIMAL(5,1),
    shoulder_width DECIMAL(5,1),
    arm_length DECIMAL(5,1),
    total_length DECIMAL(5,1),
    neck DECIMAL(5,1),
    sleeve_opening DECIMAL(5,1),
    custom_measurements JSON,
    notes TEXT,
    FOREIGN KEY (customer_id) REFERENCES customers(customer_id) ON DELETE CASCADE,
    FOREIGN KEY (garment_type_id) REFERENCES garment_types(type_id)
);

-- ------------------------------------------------------------
-- 5. جدول المستخدمين
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    role ENUM('مدير', 'خياط', 'مندوب استقبال', 'قاطع') DEFAULT 'خياط',
    phone VARCHAR(20),
    email VARCHAR(100),
    is_active BOOLEAN DEFAULT TRUE,
    last_login DATETIME
);

-- ------------------------------------------------------------
-- 6. جدول الطلبات الرئيسي
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS orders (
    order_id INT PRIMARY KEY AUTO_INCREMENT,
    order_number VARCHAR(20) UNIQUE NOT NULL,
    customer_id INT NOT NULL,
    order_date DATE DEFAULT CURRENT_DATE,
    delivery_date DATE,
    actual_delivery_date DATE,
    status ENUM('قيد الانتظار', 'تم القياس', 'قص', 'خياطة', 'تجهيز', 'جاهز', 'مسلم', 'ملغي') DEFAULT 'قيد الانتظار',
    total_amount DECIMAL(10,2),
    paid_amount DECIMAL(10,2) DEFAULT 0,
    discount DECIMAL(10,2) DEFAULT 0,
    tax DECIMAL(10,2) DEFAULT 0,
    notes TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(customer_id),
    FOREIGN KEY (created_by) REFERENCES users(user_id)
);

-- إضافة عمود محسوب للمبلغ المتبقي (MySQL 5.7+ لا يدعم GENERATED محسوب بهذه الطريقة إلا في الإصدارات الأحدث - نعتمد على التطبيق أو استخدام VIEW)
ALTER TABLE orders ADD COLUMN remaining_amount DECIMAL(10,2) GENERATED ALWAYS AS (total_amount - paid_amount) STORED;

-- ------------------------------------------------------------
-- 7. جدول تفاصيل الطلب
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS order_details (
    detail_id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    garment_type_id INT NOT NULL,
    fabric_id INT,
    measurement_id INT,
    quantity INT DEFAULT 1,
    unit_price DECIMAL(10,2),
    total_price DECIMAL(10,2),
    special_requests TEXT,
    has_embroidery BOOLEAN DEFAULT FALSE,
    embroidery_text VARCHAR(200),
    status VARCHAR(20) DEFAULT 'قيد العمل',
    notes TEXT,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (garment_type_id) REFERENCES garment_types(type_id),
    FOREIGN KEY (fabric_id) REFERENCES fabrics(fabric_id),
    FOREIGN KEY (measurement_id) REFERENCES measurements(measurement_id)
);

-- ------------------------------------------------------------
-- 8. جدول المدفوعات
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS payments (
    payment_id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    payment_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    amount DECIMAL(10,2) NOT NULL,
    payment_method ENUM('نقدي', 'بطاقة ائتمان', 'تحويل بنكي', 'شيك') DEFAULT 'نقدي',
    reference_number VARCHAR(50),
    notes TEXT,
    received_by INT,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (received_by) REFERENCES users(user_id)
);

-- ------------------------------------------------------------
-- 9. جدول توزيع المهام
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS tasks (
    task_id INT PRIMARY KEY AUTO_INCREMENT,
    order_detail_id INT NOT NULL,
    assigned_to INT,
    task_type ENUM('قص', 'خياطة', 'تطريز', 'تجهيز', 'مراجعة') NOT NULL,
    start_date DATETIME,
    end_date DATETIME,
    status ENUM('معلق', 'قيد التنفيذ', 'مكتمل', 'متأخر') DEFAULT 'معلق',
    notes TEXT,
    FOREIGN KEY (order_detail_id) REFERENCES order_details(detail_id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_to) REFERENCES users(user_id)
);

-- ------------------------------------------------------------
-- 10. جدول سجل حركة الأقمشة
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS fabric_transactions (
    transaction_id INT PRIMARY KEY AUTO_INCREMENT,
    fabric_id INT NOT NULL,
    order_detail_id INT,
    transaction_type ENUM('شراء', 'استهلاك', 'مرتجع') NOT NULL,
    quantity DECIMAL(10,2) NOT NULL,
    transaction_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    notes TEXT,
    FOREIGN KEY (fabric_id) REFERENCES fabrics(fabric_id),
    FOREIGN KEY (order_detail_id) REFERENCES order_details(detail_id) ON DELETE SET NULL
);

-- ------------------------------------------------------------
-- إنشاء الفهارس (Indexes) لتحسين الأداء
-- ------------------------------------------------------------
CREATE INDEX idx_orders_status ON orders(status);
CREATE INDEX idx_orders_order_date ON orders(order_date);
CREATE INDEX idx_customers_phone ON customers(phone);
CREATE INDEX idx_payments_order_id ON payments(order_id);
CREATE INDEX idx_tasks_assigned_to ON tasks(assigned_to);
CREATE INDEX idx_tasks_status ON tasks(status);
CREATE INDEX idx_fabric_transactions_fabric_id ON fabric_transactions(fabric_id);
CREATE INDEX idx_fabric_transactions_type ON fabric_transactions(transaction_type);
CREATE INDEX idx_order_details_order ON order_details(order_id);
CREATE INDEX idx_measurements_customer ON measurements(customer_id);

-- ------------------------------------------------------------
-- عرض للمبالغ المتبقية (بديل للعمود المحسوب في الإصدارات الأقدم)
-- ------------------------------------------------------------
CREATE OR REPLACE VIEW order_balances AS
SELECT 
    order_id,
    order_number,
    total_amount,
    paid_amount,
    (total_amount - paid_amount) AS remaining_amount
FROM orders;

-- ------------------------------------------------------------
-- بيانات تجريبية (اختيارية - يمكنك حذفها)
-- ------------------------------------------------------------
INSERT INTO garment_types (type_name, base_price, estimated_days) VALUES
('بنطلون رجالي', 150.00, 3),
('قميص رجالي', 120.00, 2),
('جاكيت رجالي', 350.00, 7),
('فستان سهرة', 400.00, 10),
('بدلة كاملة', 700.00, 14);

INSERT INTO fabrics (fabric_name, color, price_per_meter, stock_quantity, supplier, reorder_level) VALUES
('قماش صوفي', 'رمادي', 80.00, 50.5, 'مؤسسة النسيج', 10.0),
('قطن فاخر', 'أبيض', 40.00, 120.0, 'شركة القطن', 20.0),
('حرير طبيعي', 'أسود', 200.00, 30.0, 'مستوردات الحرير', 5.0),
('كتان', 'بيج', 60.00, 75.0, 'الكتان العربي', 15.0);

INSERT INTO users (username, password_hash, full_name, role, phone, is_active) VALUES
('admin', 'dummy_hash_change_me', 'مدير النظام', 'مدير', '0500000000', TRUE),
('tailor1', 'dummy_hash', 'أحمد الخياط', 'خياط', '0511111111', TRUE);

SET FOREIGN_KEY_CHECKS = 1;

-- ------------------------------------------------------------
-- نهاية ملف SQL
-- ------------------------------------------------------------