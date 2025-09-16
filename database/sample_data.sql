-- PrintHub Egypt - Sample Data
-- Comprehensive test data for the printing marketplace
-- Created: September 2025

USE `printing_marketplace`;

-- Insert sample users
INSERT INTO `users` (`id`, `email`, `password`, `first_name`, `last_name`, `phone`, `role`, `status`, `email_verified`, `language_preference`) VALUES
(1, 'admin@printhub.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin', 'User', '+20100123456', 'admin', 'active', 1, 'en'),
(2, 'vendor1@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Ahmed', 'Hassan', '+20101234567', 'vendor', 'active', 1, 'ar'),
(3, 'vendor2@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Mohamed', 'Ali', '+20102345678', 'vendor', 'active', 1, 'en'),
(4, 'customer1@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Fatma', 'Mahmoud', '+20103456789', 'customer', 'active', 1, 'ar'),
(5, 'customer2@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Omar', 'Khaled', '+20104567890', 'customer', 'active', 1, 'en'),
(6, 'vendor3@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Sara', 'Ahmed', '+20105678901', 'vendor', 'pending', 1, 'ar'),
(7, 'customer3@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Youssef', 'Ibrahim', '+20106789012', 'customer', 'active', 1, 'en');

-- Insert sample vendors
INSERT INTO `vendors` (`id`, `user_id`, `business_name`, `business_type`, `description`, `address`, `city`, `state`, `country`, `rating`, `total_reviews`, `total_orders`, `verification_status`, `subscription_plan`, `is_featured`, `processing_time`) VALUES
(1, 2, 'Cairo Print Solutions', 'Digital Printing', 'Professional digital printing services with over 10 years of experience in Cairo.', '123 Tahrir Square, Downtown', 'Cairo', 'Cairo Governorate', 'Egypt', 4.8, 156, 342, 'verified', 'premium', 1, '2-3 business days'),
(2, 3, 'Alexandria Graphics', 'Offset Printing', 'High-quality offset printing and graphic design services in Alexandria.', '456 Corniche Road, Alexandria', 'Alexandria', 'Alexandria Governorate', 'Egypt', 4.6, 89, 198, 'verified', 'basic', 1, '3-5 business days'),
(3, 6, 'Giza Print House', 'Large Format Printing', 'Specialized in large format printing, banners, and outdoor advertising.', '789 Pyramid Street, Giza', 'Giza', 'Giza Governorate', 'Egypt', 0.0, 0, 0, 'pending', 'free', 0, '1-2 business days');

-- Insert sample customers
INSERT INTO `customers` (`id`, `user_id`, `company_name`, `job_title`, `industry`, `address`, `city`, `state`, `country`, `total_spent`, `total_orders`, `loyalty_points`) VALUES
(1, 4, 'Tech Startup Egypt', 'Marketing Manager', 'Technology', '321 New Cairo, Fifth Settlement', 'Cairo', 'Cairo Governorate', 'Egypt', 2500.00, 8, 250),
(2, 5, 'Freelance Designer', 'Graphic Designer', 'Design', '654 Maadi, Cairo', 'Cairo', 'Cairo Governorate', 'Egypt', 1200.00, 5, 120),
(3, 7, 'Local Restaurant', 'Owner', 'Food & Beverage', '987 Zamalek, Cairo', 'Cairo', 'Cairo Governorate', 'Egypt', 800.00, 3, 80);

-- Insert sample categories
INSERT INTO `categories` (`id`, `name_en`, `name_ar`, `slug`, `description_en`, `description_ar`, `icon`, `sort_order`, `is_active`, `is_featured`) VALUES
(1, 'Business Cards', 'كروت شخصية', 'business-cards', 'Professional business cards for networking and branding', 'كروت شخصية احترافية للتواصل والعلامة التجارية', 'fas fa-id-card', 1, 1, 1),
(2, 'Brochures & Flyers', 'كتيبات ومنشورات', 'brochures-flyers', 'Marketing materials and promotional content', 'مواد تسويقية ومحتوى ترويجي', 'fas fa-book-open', 2, 1, 1),
(3, 'Banners & Signs', 'لافتات وعلامات', 'banners-signs', 'Large format printing for advertising and events', 'طباعة كبيرة الحجم للإعلان والفعاليات', 'fas fa-flag', 3, 1, 1),
(4, 'Packaging & Boxes', 'تغليف وصناديق', 'packaging-boxes', 'Custom packaging solutions for products', 'حلول تغليف مخصصة للمنتجات', 'fas fa-box', 4, 1, 1),
(5, 'Promotional Products', 'منتجات ترويجية', 'promotional-products', 'Branded merchandise and corporate gifts', 'بضائع ذات علامة تجارية وهدايا الشركات', 'fas fa-gift', 5, 1, 1),
(6, 'Stationery', 'قرطاسية', 'stationery', 'Office supplies and branded stationery items', 'لوازم مكتبية وقرطاسية ذات علامة تجارية', 'fas fa-pen', 6, 1, 1);

-- Insert sample services
INSERT INTO `services` (`id`, `vendor_id`, `category_id`, `name_en`, `name_ar`, `slug`, `description_en`, `description_ar`, `min_quantity`, `base_price`, `price_per_unit`, `currency`, `processing_time`, `status`, `is_featured`, `views_count`, `orders_count`, `rating`) VALUES
(1, 1, 1, 'Premium Business Cards', 'كروت شخصية فاخرة', 'premium-business-cards', 'High-quality business cards with premium finishes', 'كروت شخصية عالية الجودة مع لمسات نهائية فاخرة', 100, 50.00, 0.50, 'EGP', '2-3 business days', 'active', 1, 245, 67, 4.8),
(2, 1, 2, 'Marketing Brochures', 'كتيبات تسويقية', 'marketing-brochures', 'Professional tri-fold and bi-fold brochures', 'كتيبات احترافية ثلاثية ومزدوجة الطي', 50, 100.00, 2.00, 'EGP', '3-4 business days', 'active', 1, 189, 34, 4.7),
(3, 2, 3, 'Outdoor Banners', 'لافتات خارجية', 'outdoor-banners', 'Weather-resistant banners for outdoor advertising', 'لافتات مقاومة للطقس للإعلان الخارجي', 1, 200.00, 15.00, 'EGP', '2-3 business days', 'active', 1, 156, 28, 4.6),
(4, 2, 4, 'Custom Packaging', 'تغليف مخصص', 'custom-packaging', 'Branded packaging boxes and bags', 'صناديق وأكياس تغليف ذات علامة تجارية', 25, 150.00, 6.00, 'EGP', '5-7 business days', 'active', 0, 98, 15, 4.5),
(5, 1, 5, 'Promotional T-Shirts', 'تيشيرتات ترويجية', 'promotional-tshirts', 'Custom printed t-shirts for events and promotions', 'تيشيرتات مطبوعة مخصصة للفعاليات والترويج', 10, 80.00, 8.00, 'EGP', '4-5 business days', 'active', 1, 134, 22, 4.4),
(6, 2, 6, 'Corporate Stationery', 'قرطاسية الشركات', 'corporate-stationery', 'Complete stationery sets for businesses', 'مجموعات قرطاسية كاملة للشركات', 100, 300.00, 3.00, 'EGP', '3-4 business days', 'active', 0, 76, 12, 4.3);

-- Insert sample quotes
INSERT INTO `quotes` (`id`, `quote_number`, `customer_id`, `service_id`, `category_id`, `quantity`, `specifications`, `budget_range`, `status`, `total_responses`, `expires_at`) VALUES
(1, 'QT-2025-001', 1, 1, 1, 500, 'Double-sided business cards with matte finish', '500-1000', 'received_responses', 2, '2025-10-15 23:59:59'),
(2, 'QT-2025-002', 2, 3, 3, 2, '3x2 meter outdoor banner for event', '1000-5000', 'customer_reviewing', 1, '2025-10-20 23:59:59'),
(3, 'QT-2025-003', 3, 2, 2, 100, 'Tri-fold brochures for restaurant menu', 'under-500', 'pending', 0, '2025-10-25 23:59:59');

-- Insert sample quote responses
INSERT INTO `quote_responses` (`id`, `quote_id`, `vendor_id`, `total_price`, `unit_price`, `setup_fee`, `processing_time`, `valid_until`, `status`) VALUES
(1, 1, 1, 275.00, 0.55, 25.00, '2-3 business days', '2025-10-15 23:59:59', 'sent'),
(2, 1, 2, 290.00, 0.58, 0.00, '3-4 business days', '2025-10-15 23:59:59', 'sent'),
(3, 2, 2, 450.00, 225.00, 50.00, '2-3 business days', '2025-10-20 23:59:59', 'sent');

-- Insert sample orders
INSERT INTO `orders` (`id`, `order_number`, `quote_id`, `quote_response_id`, `customer_id`, `vendor_id`, `service_id`, `service_name`, `quantity`, `unit_price`, `subtotal`, `setup_fee`, `total_amount`, `status`, `payment_status`, `estimated_delivery`) VALUES
(1, 'ORD-2025-001', 1, 1, 1, 1, 1, 'Premium Business Cards', 500, 0.55, 275.00, 25.00, 300.00, 'in_production', 'paid', '2025-09-20'),
(2, 'ORD-2025-002', NULL, NULL, 2, 2, 5, 'Promotional T-Shirts', 25, 8.00, 200.00, 0.00, 200.00, 'completed', 'paid', '2025-09-15'),
(3, 'ORD-2025-003', NULL, NULL, 3, 1, 2, 'Marketing Brochures', 100, 2.00, 200.00, 50.00, 250.00, 'shipped', 'paid', '2025-09-18');

-- Insert sample reviews
INSERT INTO `reviews` (`id`, `order_id`, `customer_id`, `vendor_id`, `service_id`, `rating`, `quality_rating`, `communication_rating`, `delivery_rating`, `title`, `comment`, `status`) VALUES
(1, 2, 2, 2, 5, 5, 5, 4, 5, 'Excellent Quality T-Shirts', 'The t-shirts came out perfect! Great quality printing and fast delivery. Highly recommended.', 'approved'),
(2, 3, 3, 1, 2, 4, 4, 5, 4, 'Good Brochures, Fast Service', 'Professional looking brochures. The team was very responsive and delivered on time.', 'approved');

-- Insert sample messages
INSERT INTO `messages` (`id`, `conversation_id`, `sender_id`, `recipient_id`, `order_id`, `subject`, `message`, `message_type`, `is_read`) VALUES
(1, 'CONV-1-2', 4, 2, 1, 'Order Update Request', 'Hi, could you please provide an update on my business cards order?', 'order', 1),
(2, 'CONV-1-2', 2, 4, 1, 'Re: Order Update Request', 'Hello! Your order is currently in production and will be ready by tomorrow. Thank you for your patience.', 'order', 0);

-- Insert sample notifications
INSERT INTO `notifications` (`id`, `user_id`, `type`, `title_en`, `title_ar`, `message_en`, `message_ar`, `is_read`) VALUES
(1, 4, 'order_update', 'Order Status Updated', 'تم تحديث حالة الطلب', 'Your order #ORD-2025-001 is now in production.', 'طلبك رقم ORD-2025-001 قيد الإنتاج الآن.', 0),
(2, 2, 'new_quote', 'New Quote Request', 'طلب عرض سعر جديد', 'You have received a new quote request for business cards.', 'لقد تلقيت طلب عرض سعر جديد للكروت الشخصية.', 1),
(3, 5, 'welcome', 'Welcome to PrintHub Egypt', 'أهلاً بك في PrintHub Egypt', 'Welcome to our printing marketplace! Start exploring services now.', 'أهلاً بك في سوق الطباعة الخاص بنا! ابدأ في استكشاف الخدمات الآن.', 0);

-- Insert sample settings
INSERT INTO `settings` (`id`, `category`, `key_name`, `value`, `type`, `description`, `is_public`) VALUES
(1, 'general', 'site_name', 'PrintHub Egypt', 'string', 'Website name', 1),
(2, 'general', 'site_description', 'Egypt\'s Leading Printing Marketplace', 'string', 'Website description', 1),
(3, 'general', 'default_language', 'en', 'string', 'Default language', 1),
(4, 'general', 'default_currency', 'EGP', 'string', 'Default currency', 1),
(5, 'email', 'smtp_host', 'smtp.gmail.com', 'string', 'SMTP host', 0),
(6, 'email', 'smtp_port', '587', 'integer', 'SMTP port', 0),
(7, 'business', 'commission_rate', '10.00', 'decimal', 'Default commission rate percentage', 0),
(8, 'business', 'min_order_amount', '50.00', 'decimal', 'Minimum order amount', 1),
(9, 'business', 'quote_expiry_days', '7', 'integer', 'Quote expiry in days', 1),
(10, 'business', 'max_file_size', '10485760', 'integer', 'Maximum file upload size in bytes (10MB)', 1);

-- Insert sample analytics data
INSERT INTO `analytics` (`date`, `metric_type`, `entity_type`, `entity_id`, `metric_name`, `metric_value`) VALUES
('2025-09-01', 'daily', 'site', NULL, 'page_views', 1250.00),
('2025-09-01', 'daily', 'site', NULL, 'unique_visitors', 340.00),
('2025-09-01', 'daily', 'site', NULL, 'quote_requests', 15.00),
('2025-09-01', 'daily', 'site', NULL, 'orders_placed', 8.00),
('2025-09-01', 'daily', 'site', NULL, 'revenue', 2400.00),
('2025-09-02', 'daily', 'site', NULL, 'page_views', 1180.00),
('2025-09-02', 'daily', 'site', NULL, 'unique_visitors', 320.00),
('2025-09-02', 'daily', 'site', NULL, 'quote_requests', 12.00),
('2025-09-02', 'daily', 'site', NULL, 'orders_placed', 6.00),
('2025-09-02', 'daily', 'site', NULL, 'revenue', 1800.00);

-- Insert sample promotions
INSERT INTO `promotions` (`id`, `code`, `name_en`, `name_ar`, `description_en`, `description_ar`, `type`, `value`, `minimum_order_amount`, `usage_limit`, `start_date`, `end_date`, `is_active`) VALUES
(1, 'WELCOME10', 'Welcome Discount', 'خصم الترحيب', 'Get 10% off your first order', 'احصل على خصم 10% على طلبك الأول', 'percentage', 10.00, 100.00, 100, '2025-09-01 00:00:00', '2025-12-31 23:59:59', 1),
(2, 'BULK20', 'Bulk Order Discount', 'خصم الطلبات الكبيرة', 'Save 20% on orders over 1000 EGP', 'وفر 20% على الطلبات التي تزيد عن 1000 جنيه', 'percentage', 20.00, 1000.00, 50, '2025-09-01 00:00:00', '2025-10-31 23:59:59', 1);

-- Update auto-increment values
ALTER TABLE `users` AUTO_INCREMENT = 8;
ALTER TABLE `vendors` AUTO_INCREMENT = 4;
ALTER TABLE `customers` AUTO_INCREMENT = 4;
ALTER TABLE `categories` AUTO_INCREMENT = 7;
ALTER TABLE `services` AUTO_INCREMENT = 7;
ALTER TABLE `quotes` AUTO_INCREMENT = 4;
ALTER TABLE `quote_responses` AUTO_INCREMENT = 4;
ALTER TABLE `orders` AUTO_INCREMENT = 4;
ALTER TABLE `reviews` AUTO_INCREMENT = 3;
ALTER TABLE `messages` AUTO_INCREMENT = 3;
ALTER TABLE `notifications` AUTO_INCREMENT = 4;
ALTER TABLE `settings` AUTO_INCREMENT = 11;
ALTER TABLE `promotions` AUTO_INCREMENT = 3;

COMMIT;

