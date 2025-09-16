<?php
require_once __DIR__ . 
'/../config/config.php';
require_once __DIR__ . 
'/../includes/functions.php';

$lang = isset($_GET['lang']) ? $_GET['lang'] : 'en';
$dir = ($lang === 'ar') ? 'rtl' : 'ltr';

$shipping_options = get_shipping_options();

// Content for bilingual support
$page_content = [
    'en' => [
        'title' => 'Shipping Policy',
        'section1_title' => '1. Shipping Costs',
        'section1_text' => 'Shipping costs are calculated based on your location and the weight/dimensions of your order. You can view the exact shipping cost during checkout before finalizing your purchase.',
        'table_region' => 'Region',
        'table_standard' => 'Standard Shipping (Estimated)',
        'table_express' => 'Express Shipping (Estimated)',
        'cairo_giza' => 'Cairo & Giza',
        'other_gov' => 'Other Governorates (Egypt)',
        'international' => 'International',
        'calculated_checkout' => 'Calculated at Checkout',
        'section2_title' => '2. International Shipping Rules',
        'section2_text1' => 'For international orders, customers are responsible for any customs duties, taxes, or import fees imposed by the destination country. PrintHub Egypt is not responsible for delays caused by customs clearance processes.',
        'section2_text2' => 'Please ensure you are aware of your country\'s import regulations before placing an international order.',
        'section3_title' => '3. Processing Times',
        'section3_text1' => 'Order processing times vary depending on the product type and customization requirements. Standard products are typically processed within 1-3 business days. Custom orders, such as personalized prints or specialized materials, may require 3-7 business days for processing.',
        'section3_text2' => 'You will receive a confirmation email with tracking information once your order has been shipped.',
        'section4_title' => '4. Returns, Refunds, and Cancellations',
        'section4_text' => 'Please refer to our <a href="/public/returns_policy.php">Returns & Refunds Policy</a> for detailed information on how to return items, request refunds, or cancel an order.',
        'section5_title' => '5. Delivery Times',
        'section5_text1' => 'Estimated delivery times are as follows:',
        'section5_list1' => 'Within Egypt: 3-7 business days after shipping.',
        'section5_list2' => 'International: 7-21 business days after shipping, depending on destination and customs processing.',
        'section5_text2' => 'Please note that these are estimates and actual delivery times may vary due to unforeseen circumstances.'
    ],
    'ar' => [
        'title' => 'سياسة الشحن',
        'section1_title' => '1. تكاليف الشحن',
        'section1_text' => 'يتم احتساب تكاليف الشحن بناءً على موقعك ووزن/أبعاد طلبك. يمكنك عرض تكلفة الشحن الدقيقة أثناء الدفع قبل إتمام عملية الشراء.',
        'table_region' => 'المنطقة',
        'table_standard' => 'الشحن العادي (تقديري)',
        'table_express' => 'الشحن السريع (تقديري)',
        'cairo_giza' => 'القاهرة والجيزة',
        'other_gov' => 'محافظات أخرى (مصر)',
        'international' => 'دولي',
        'calculated_checkout' => 'تحسب عند الدفع',
        'section2_title' => '2. قواعد الشحن الدولي',
        'section2_text1' => 'بالنسبة للطلبات الدولية، يتحمل العملاء مسؤولية أي رسوم جمركية أو ضرائب أو رسوم استيراد تفرضها دولة الوجهة. PrintHub Egypt ليست مسؤولة عن التأخيرات الناتجة عن عمليات التخليص الجمركي.',
        'section2_text2' => 'يرجى التأكد من أنك على دراية بلوائح الاستيراد في بلدك قبل تقديم طلب دولي.',
        'section3_title' => '3. أوقات التجهيز',
        'section3_text1' => 'تختلف أوقات تجهيز الطلبات حسب نوع المنتج ومتطلبات التخصيص. تتم معالجة المنتجات القياسية عادةً في غضون 1-3 أيام عمل. قد تتطلب الطلبات المخصصة، مثل المطبوعات الشخصية أو المواد المتخصصة، 3-7 أيام عمل للتجهيز.',
        'section3_text2' => 'ستتلقى رسالة تأكيد بالبريد الإلكتروني تحتوي على معلومات التتبع بمجرد شحن طلبك.',
        'section4_title' => '4. الإرجاع، استرداد الأموال، والإلغاء',
        'section4_text' => 'يرجى الرجوع إلى <a href="/public/returns_policy.php">سياسة الإرجاع واسترداد الأموال</a> الخاصة بنا للحصول على معلومات مفصلة حول كيفية إرجاع المنتجات أو طلب استرداد الأموال أو إلغاء الطلب.',
        'section5_title' => '5. أوقات التسليم',
        'section5_text1' => 'أوقات التسليم المقدرة هي كما يلي:',
        'section5_list1' => 'Within Egypt: 3-7 business days after shipping.',
        'section5_list2' => 'International: 7-21 business days after shipping, depending on destination and customs processing.',
        'section5_text2' => 'Please note that these are estimates and actual delivery times may vary due to unforeseen circumstances.'
    ]
];

$current_content = $page_content[$lang];

?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $current_content['title']; ?> - PrintHub Egypt</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/shipping_policy.css">
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>

    <main class="container">
        <h1 class="page-title"><?php echo $current_content['title']; ?></h1>
        
        <section class="policy-section">
            <h2><?php echo $current_content['section1_title']; ?></h2>
            <p><?php echo $current_content['section1_text']; ?></p>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th><?php echo $current_content['table_region']; ?></th>
                            <th><?php echo $current_content['table_standard']; ?></th>
                            <th><?php echo $current_content['table_express']; ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($shipping_options as $option): ?>
                        <tr>
                            <td><?php echo ($lang === 'ar' && isset($current_content[str_replace(' ', '_', strtolower($option['region']))])) ? $current_content[str_replace(' ', '_', strtolower($option['region']))] : $option['region']; ?></td>
                            <td><?php echo ($lang === 'ar' && $option['standard'] === 'Calculated at Checkout') ? $current_content['calculated_checkout'] : $option['standard']; ?></td>
                            <td><?php echo ($lang === 'ar' && $option['express'] === 'Calculated at Checkout') ? $current_content['calculated_checkout'] : $option['express']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="policy-section">
            <h2><?php echo $current_content['section2_title']; ?></h2>
            <p><?php echo $current_content['section2_text1']; ?></p>
            <p><?php echo $current_content['section2_text2']; ?></p>
        </section>

        <section class="policy-section">
            <h2><?php echo $current_content['section3_title']; ?></h2>
            <p><?php echo $current_content['section3_text1']; ?></p>
            <p><?php echo $current_content['section3_text2']; ?></p>
        </section>

        <section class="policy-section">
            <h2><?php echo $current_content['section4_title']; ?></h2>
            <p><?php echo $current_content['section4_text']; ?></p>
        </section>

        <section class="policy-section">
            <h2><?php echo $current_content['section5_title']; ?></h2>
            <p><?php echo $current_content['section5_text1']; ?></p>
            <ul>
                <li><strong><?php echo ($lang === 'ar') ? 'داخل مصر:' : 'Within Egypt:'; ?></strong> <?php echo ($lang === 'ar') ? '3-7 أيام عمل بعد الشحن.' : '3-7 business days after shipping.'; ?></li>
                <li><strong><?php echo ($lang === 'ar') ? 'دولي:' : 'International:'; ?></strong> <?php echo ($lang === 'ar') ? '7-21 يوم عمل بعد الشحن، حسب الوجهة والتخليص الجمركي.' : '7-21 business days after shipping, depending on destination and customs processing.'; ?></li>
            </ul>
            <p><?php echo $current_content['section5_text2']; ?></p>
        </main>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <script src="../assets/js/main.js"></script>
    <script src="../assets/js/shipping_policy.js"></script>
</body>
</html>