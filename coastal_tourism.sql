--
-- هيكل قاعدة البيانات coastal_tourism
--

-- إنشاء قاعدة البيانات
CREATE DATABASE IF NOT EXISTS coastal_tourism;
USE coastal_tourism;

--
-- هيكل الجدول `destinations`
--

CREATE TABLE IF NOT EXISTS destinations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  price DECIMAL(10, 2) NOT NULL,
  image_url VARCHAR(255)
);

--
-- إدخال بيانات في الجدول `destinations`
--

INSERT INTO destinations (name, description, price, image_url) VALUES
('شاطئ الجميرا، دبي', 'شاطئ رملي أبيض جميل مع إطلالة على برج العرب.', 500.00, 'jumeirah.jpg'),
('ساحل أمالفي، إيطاليا', 'مناظر خلابة للبحر الأبيض المتوسط والقرى الملونة.', 1200.00, 'amalfi.jpg'),
('جزر المالديف', 'منتجعات فاخرة وأكواخ فوق الماء ومياه فيروزية صافية.', 2500.00, 'maldives.jpg');

--
-- هيكل الجدول `bookings`
--

CREATE TABLE IF NOT EXISTS bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  destination_id INT NOT NULL,
  user_name VARCHAR(255) NOT NULL,
  user_email VARCHAR(255) NOT NULL,
  booking_date DATE NOT NULL,
  FOREIGN KEY (destination_id) REFERENCES destinations(id)
);

--
-- ملاحظة: جدول bookings فارغ مبدئياً، سيتم ملؤه عند قيام المستخدمين بالحجز.
--
