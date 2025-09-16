<?php
// Start session for language preference or other user data
session_start();

// Default language
$lang = 'en';

// Check if language is set in GET or session
if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'ar'])) {
    $lang = $_GET['lang'];
    $_SESSION['lang'] = $lang;
} elseif (isset($_SESSION['lang']) && in_array($_SESSION['lang'], ['en', 'ar'])) {
    $lang = $_SESSION['lang'];
} else {
    // Detect browser language or set a default
    // In a real application, more robust detection would be used
    $lang = 'en';
}

// Placeholder for database connection and dynamic content retrieval
// In a real application, you would connect to your database here
// For example:
// $servername = "localhost";
// $username = "username";
// $password = "password";
// $dbname = "printhub_db";
// $conn = new mysqli($servername, $username, $password, $dbname);
// if ($conn->connect_error) {
//     die("Connection failed: " . $conn->connect_error);
// }

// Function to get dynamic content from database (placeholder)
function getDynamicContent($key, $lang, $conn = null) {
    // In a real scenario, this would query the database
    // For example: SELECT content FROM privacy_policy_content WHERE content_key = $key AND language = $lang
    // For now, we'll use static content based on the language array
    global $privacy_content_data;
    return $privacy_content_data[$lang][$key] ?? "";
}

// Static content data for privacy policy (would ideally come from a database)
$privacy_content_data = [
    'en' => [
        'title' => 'Privacy Policy - PrintHub Egypt',
        'last_updated' => 'Last Updated: September 14, 2025',
        'introduction_heading' => '1. Introduction',
        'introduction_p1' => 'Welcome to PrintHub Egypt. We are committed to protecting your privacy and handling your data in an open and transparent manner. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you visit our website, use our services, or interact with us.',
        'introduction_p2' => 'Please read this Privacy Policy carefully. If you do not agree with the terms of this Privacy Policy, please do not access the site.',
        'info_collection_heading' => '2. Information We Collect',
        'personal_info_subheading' => '2.1 Personal Information',
        'personal_info_p' => 'We collect personally identifiable information, such as your name, shipping address, email address, and telephone number, and demographic information, such as your age, gender, hometown, and interests, that you voluntarily give to us when you register with the Site or when you choose to participate in various activities related to the Site, such as online chat and message boards.',
        'derivative_data_subheading' => '2.2 Derivative Data',
        'derivative_data_p' => 'Information our servers automatically collect when you access the Site, such as your IP address, your browser type, your operating system, your access times, and the pages you have viewed directly before and after accessing the Site.',
        'financial_data_subheading' => '2.3 Financial Data',
        'financial_data_p' => 'Financial information, such as data related to your payment method (e.g., valid credit card number, card brand, expiration date) that we may collect when you purchase, order, return, exchange, or request information about our services from the Site.',
        'how_we_use_heading' => '3. How We Use Your Information',
        'how_we_use_p' => 'Having accurate information about you permits us to provide you with a smooth, efficient, and customized experience. Specifically, we may use information collected about you via the Site to:',
        'how_we_use_li1' => 'Create and manage your account.',
        'how_we_use_li2' => 'Process your transactions and send you related information, including purchase confirmations and invoices.',
        'how_we_use_li3' => 'Enable user-to-user communications.',
        'how_we_use_li4' => 'Generate a personal profile about you to make your visit to the Site more personalized.',
        'how_we_use_li5' => 'Increase the efficiency and operation of the Site.',
        'how_we_use_li6' => 'Monitor and analyze usage and trends to improve your experience with the Site.',
        'how_we_use_li7' => 'Notify you of updates to the Site.',
        'how_we_use_li8' => 'Offer new products, services, mobile applications, and/or recommendations to you.',
        'how_we_use_li9' => 'Perform other business activities as needed.',
        'sharing_info_heading' => '4. Sharing Your Information',
        'sharing_info_p' => 'We may share information we have collected about you in certain situations. Your information may be disclosed as follows:',
        'by_law_subheading' => '4.1 By Law or to Protect Rights',
        'by_law_p' => 'If we believe the release of information about you is necessary to respond to legal process, to investigate or remedy potential violations of our policies, or to protect the rights, property, and safety of others, we may share your information as permitted or required by any applicable law, rule, or regulation.',
        'third_party_subheading' => '4.2 Third-Party Service Providers',
        'third_party_p' => 'We may share your information with third parties that perform services for us or on our behalf, including payment processing, data analysis, email delivery, hosting services, customer service, and marketing assistance.',
        'marketing_subheading' => '4.3 Marketing Communications',
        'marketing_p' => 'With your consent, or with an opportunity for you to withdraw consent, we may share your information with third parties for marketing purposes, as permitted by law.',
        'your_rights_heading' => '5. Your Rights and Choices',
        'your_rights_p' => 'You have certain rights regarding the personal information we hold about you. These may include the right to:',
        'your_rights_li1' => 'Request access to your personal information.',
        'your_rights_li2' => 'Request correction of your personal information.',
        'your_rights_li3' => 'Request erasure of your personal information.',
        'your_rights_li4' => 'Object to processing of your personal information.',
        'your_rights_li5' => 'Request restriction of processing your personal information.',
        'your_rights_li6' => 'Request transfer of your personal information.',
        'your_rights_li7' => 'Withdraw consent at any time where we are relying on consent to process your personal information.',
        'data_security_heading' => '6. Data Security',
        'data_security_p' => 'We use administrative, technical, and physical security measures to help protect your personal information. While we have taken reasonable steps to secure the personal information you provide to us, please be aware that despite our efforts, no security measures are perfect or impenetrable, and no method of data transmission can be guaranteed against any interception or other type of misuse.',
        'data_retention_heading' => '7. Data Retention',
        'data_retention_p' => 'We retain personal information for as long as necessary to fulfill the purposes for which it was collected, including for the purposes of satisfying any legal, accounting, or reporting requirements.',
        'international_transfers_heading' => '8. International Data Transfers',
        'international_transfers_p' => 'Your information, including personal data, may be transferred to — and maintained on — computers located outside of your state, province, country or other governmental jurisdiction where the data protection laws may differ than those from your jurisdiction.',
        'childrens_privacy_heading' => '9. Children\'s Privacy',
        'childrens_privacy_p' => 'Our Services are not intended for use by children under the age of 13. We do not knowingly collect personally identifiable information from children under 13. If you become aware that a child has provided us with Personal Data, please contact us. If we become aware that we have collected Personal Data from children without verification of parental consent, we take steps to remove that information from our servers.',
        'changes_policy_heading' => '10. Changes to This Privacy Policy',
        'changes_policy_p' => 'We may update our Privacy Policy from time to time. We will notify you of any changes by posting the new Privacy Policy on this page. You are advised to review this Privacy Policy periodically for any changes. Changes to this Privacy Policy are effective when they are posted on this page.',
        'contact_us_heading' => '11. Contact Us',
        'contact_us_p' => 'If you have any questions about this Privacy Policy, please contact us:',
        'contact_us_li1' => 'By email: privacy@printhubegypt.com',
        'contact_us_li2' => 'By visiting this page on our website: [Link to Contact Us page]',
        'footer_text' => '© 2025 PrintHub Egypt. All rights reserved.',
    ],
    'ar' => [
        'title' => 'سياسة الخصوصية - برنت هب مصر',
        'last_updated' => 'آخر تحديث: 14 سبتمبر 2025',
        'introduction_heading' => '1. مقدمة',
        'introduction_p1' => 'مرحبًا بكم في برنت هب مصر. نحن ملتزمون بحماية خصوصيتك والتعامل مع بياناتك بطريقة مفتوحة وشفافة. توضح سياسة الخصوصية هذه كيفية جمعنا لمعلوماتك واستخدامها والكشف عنها وحمايتها عندما تزور موقعنا أو تستخدم خدماتنا أو تتفاعل معنا.',
        'introduction_p2' => 'يرجى قراءة سياسة الخصوصية هذه بعناية. إذا كنت لا توافق على شروط سياسة الخصوصية هذه، يرجى عدم الوصول إلى الموقع.',
        'info_collection_heading' => '2. المعلومات التي نجمعها',
        'personal_info_subheading' => '2.1 المعلومات الشخصية',
        'personal_info_p' => 'نقوم بجمع معلومات تعريف شخصية، مثل اسمك وعنوان الشحن وعنوان البريد الإلكتروني ورقم الهاتف، ومعلومات ديموغرافية، مثل عمرك وجنسك ومسقط رأسك واهتماماتك، والتي تقدمها لنا طواعية عند التسجيل في الموقع أو عندما تختار المشاركة في أنشطة مختلفة تتعلق بالموقع، مثل الدردشة عبر الإنترنت ولوحات الرسائل.',
        'derivative_data_subheading' => '2.2 البيانات المشتقة',
        'derivative_data_p' => 'المعلومات التي تجمعها خوادمنا تلقائيًا عند الوصول إلى الموقع، مثل عنوان IP الخاص بك، ونوع المتصفح الخاص بك، ونظام التشغيل الخاص بك، وأوقات الوصول الخاصة بك، والصفحات التي شاهدتها مباشرة قبل وبعد الوصول إلى الموقع.',
        'financial_data_subheading' => '2.3 البيانات المالية',
        'financial_data_p' => 'المعلومات المالية، مثل البيانات المتعلقة بطريقة الدفع الخاصة بك (مثل رقم بطاقة ائتمان صالح، علامة البطاقة التجارية، تاريخ انتهاء الصلاحية) التي قد نجمعها عند الشراء أو الطلب أو الإرجاع أو الاستبدال أو طلب معلومات حول خدماتنا من الموقع.',
        'how_we_use_heading' => '3. كيف نستخدم معلوماتك',
        'how_we_use_p' => 'يسمح لنا امتلاك معلومات دقيقة عنك بتزويدك بتجربة سلسة وفعالة ومخصصة. على وجه التحديد، قد نستخدم المعلومات التي تم جمعها عنك عبر الموقع من أجل:',
        'how_we_use_li1' => 'إنشاء وإدارة حسابك.',
        'how_we_use_li2' => 'معالجة معاملاتك وإرسال المعلومات ذات الصلة إليك، بما في ذلك تأكيدات الشراء والفواتير.',
        'how_we_use_li3' => 'تمكين الاتصالات بين المستخدمين.',
        'how_we_use_li4' => 'إنشاء ملف تعريف شخصي عنك لجعل زيارتك للموقع أكثر تخصيصًا.',
        'how_we_use_li5' => 'زيادة كفاءة وتشغيل الموقع.',
        'how_we_use_li6' => 'مراقبة وتحليل الاستخدام والاتجاهات لتحسين تجربتك مع الموقع.',
        'how_we_use_li7' => 'إخطارك بالتحديثات على الموقع.',
        'how_we_use_li8' => 'تقديم منتجات وخدمات وتطبيقات جوال جديدة و/أو توصيات لك.',
        'how_we_use_li9' => 'القيام بأنشطة تجارية أخرى حسب الحاجة.',
        'sharing_info_heading' => '4. مشاركة معلوماتك',
        'sharing_info_p' => 'قد نشارك المعلومات التي جمعناها عنك في حالات معينة. قد يتم الكشف عن معلوماتك على النحو التالي:',
        'by_law_subheading' => '4.1 بموجب القانون أو لحماية الحقوق',
        'by_law_p' => 'إذا اعتقدنا أن الكشف عن معلوماتك ضروري للاستجابة لإجراء قانوني، أو للتحقيق في انتهاكات محتملة لسياساتنا أو معالجتها، أو لحماية حقوق الآخرين وممتلكاتهم وسلامتهم، فقد نشارك معلوماتك كما يسمح به أو يقتضيه أي قانون أو قاعدة أو لائحة معمول بها.',
        'third_party_subheading' => '4.2 مزودو الخدمة من الأطراف الثالثة',
        'third_party_p' => 'قد نشارك معلوماتك مع أطراف ثالثة تقدم خدمات لنا أو نيابة عنا، بما في ذلك معالجة الدفع، وتحليل البيانات، وتسليم البريد الإلكتروني، وخدمات الاستضافة، وخدمة العملاء، والمساعدة التسويقية.',
        'marketing_subheading' => '4.3 الاتصالات التسويقية',
        'marketing_p' => 'بموافقتك، أو مع إتاحة الفرصة لك لسحب الموافقة، قد نشارك معلوماتك مع أطراف ثالثة لأغراض التسويق، كما يسمح به القانون.',
        'your_rights_heading' => '5. حقوقك وخياراتك',
        'your_rights_p' => 'لديك حقوق معينة فيما يتعلق بالمعلومات الشخصية التي نحتفظ بها عنك. قد تشمل هذه الحقوق:',
        'your_rights_li1' => 'طلب الوصول إلى معلوماتك الشخصية.',
        'your_rights_li2' => 'طلب تصحيح معلوماتك الشخصية.',
        'your_rights_li3' => 'طلب مسح معلوماتك الشخصية.',
        'your_rights_li4' => 'الاعتراض على معالجة معلوماتك الشخصية.',
        'your_rights_li5' => 'طلب تقييد معالجة معلوماتك الشخصية.',
        'your_rights_li6' => 'طلب نقل معلوماتك الشخصية.',
        'your_rights_li7' => 'سحب الموافقة في أي وقت حيث نعتمد على الموافقة لمعالجة معلوماتك الشخصية.',
        'data_security_heading' => '6. أمن البيانات',
        'data_security_p' => 'نستخدم تدابير أمنية إدارية وفنية ومادية للمساعدة في حماية معلوماتك الشخصية. بينما اتخذنا خطوات معقولة لتأمين المعلومات الشخصية التي تقدمها لنا، يرجى العلم أنه على الرغم من جهودنا، لا توجد تدابير أمنية مثالية أو غير قابلة للاختراق، ولا يمكن ضمان أي طريقة لنقل البيانات ضد أي اعتراض أو نوع آخر من سوء الاستخدام.',
        'data_retention_heading' => '7. الاحتفاظ بالبيانات',
        'data_retention_p' => 'نحتفظ بالمعلومات الشخصية طالما كان ذلك ضروريًا لتحقيق الأغراض التي تم جمعها من أجلها، بما في ذلك لأغراض تلبية أي متطلبات قانونية أو محاسبية أو إبلاغ.',
        'international_transfers_heading' => '8. عمليات نقل البيانات الدولية',
        'international_transfers_p' => 'قد يتم نقل معلوماتك، بما في ذلك البيانات الشخصية، إلى - والاحتفاظ بها على - أجهزة كمبيوتر تقع خارج ولايتك أو مقاطعتك أو بلدك أو أي ولاية قضائية حكومية أخرى حيث قد تختلف قوانين حماية البيانات عن تلك الموجودة في ولايتك القضائية.',
        'childrens_privacy_heading' => '9. خصوصية الأطفال',
        'childrens_privacy_p' => 'خدماتنا ليست مخصصة للاستخدام من قبل الأطفال دون سن 13 عامًا. نحن لا نجمع عن علم معلومات تعريف شخصية من الأطفال دون سن 13 عامًا. إذا علمت أن طفلاً قد زودنا ببيانات شخصية، يرجى الاتصال بنا. إذا علمنا أننا جمعنا بيانات شخصية من الأطفال دون التحقق من موافقة الوالدين، فإننا نتخذ خطوات لإزالة تلك المعلومات من خوادمنا.',
        'changes_policy_heading' => '10. التغييرات على سياسة الخصوصية هذه',
        'changes_policy_p' => 'قد نقوم بتحديث سياسة الخصوصية الخاصة بنا من وقت لآخر. سنخطرك بأي تغييرات عن طريق نشر سياسة الخصوصية الجديدة على هذه الصفحة. ننصحك بمراجعة سياسة الخصوصية هذه بشكل دوري لأي تغييرات. تسري التغييرات على سياسة الخصوصية هذه عند نشرها على هذه الصفحة.',
        'contact_us_heading' => '11. اتصل بنا',
        'contact_us_p' => 'إذا كان لديك أي أسئلة حول سياسة الخصوصية هذه، يرجى الاتصال بنا:',
        'contact_us_li1' => 'عبر البريد الإلكتروني: privacy@printhubegypt.com',
        'contact_us_li2' => 'من خلال زيارة هذه الصفحة على موقعنا: [رابط لصفحة اتصل بنا]',
        'footer_text' => '© 2025 برنت هب مصر. جميع الحقوق محفوظة.',
    ]
];

// Get content for the current language
$current_content = $privacy_content_data[$lang];

// Set HTML direction based on language
$html_dir = ($lang === 'ar') ? 'rtl' : 'ltr';
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $html_dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $current_content['title']; ?></title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <style>
        /* Basic styling for the privacy policy page */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 960px;
            margin: 40px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        h1, h2, h3 {
            color: #0056b3; /* A shade of blue */
            margin-bottom: 15px;
        }
        h1 {
            text-align: center;
            font-size: 2.5em;
            margin-bottom: 30px;
        }
        h2 {
            font-size: 1.8em;
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 10px;
            margin-top: 30px;
        }
        h3 {
            font-size: 1.4em;
            margin-top: 20px;
        }
        p {
            margin-bottom: 10px;
        }
        ul {
            list-style-type: disc;
            margin-left: 20px;
            margin-bottom: 10px;
        }
        /* Adjust for RTL */
        html[dir="rtl"] ul {
            list-style-type: disc;
            margin-right: 20px;
            margin-left: 0;
        }
        a {
            color: #007bff;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        /* RTL support for Arabic */
        html[dir="rtl"] body {
            direction: rtl;
            text-align: right;
        }
        /* Mobile responsiveness */
        @media (max-width: 768px) {
            .container {
                margin: 20px;
                padding: 15px;
            }
            h1 {
                font-size: 2em;
            }
            h2 {
                font-size: 1.5em;
            }
            h3 {
                font-size: 1.2em;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1><?php echo $current_content['title']; ?></h1>
            <p class="text-center"><?php echo $current_content['last_updated']; ?></p>
            <!-- Language switcher -->
            <div style="text-align: center; margin-bottom: 20px;">
                <a href="?lang=en" style="margin-right: 10px;">English</a> |
                <a href="?lang=ar">العربية</a>
            </div>
        </header>

        <section id="introduction">
            <h2><?php echo $current_content['introduction_heading']; ?></h2>
            <p><?php echo $current_content['introduction_p1']; ?></p>
            <p><?php echo $current_content['introduction_p2']; ?></p>
        </section>

        <section id="information-collection">
            <h2><?php echo $current_content['info_collection_heading']; ?></h2>
            <h3><?php echo $current_content['personal_info_subheading']; ?></h3>
            <p><?php echo $current_content['personal_info_p']; ?></p>
            <h3><?php echo $current_content['derivative_data_subheading']; ?></h3>
            <p><?php echo $current_content['derivative_data_p']; ?></p>
            <h3><?php echo $current_content['financial_data_subheading']; ?></h3>
            <p><?php echo $current_content['financial_data_p']; ?></p>
        </section>

        <section id="how-we-use-information">
            <h2><?php echo $current_content['how_we_use_heading']; ?></h2>
            <p><?php echo $current_content['how_we_use_p']; ?></p>
            <ul>
                <li><?php echo $current_content['how_we_use_li1']; ?></li>
                <li><?php echo $current_content['how_we_use_li2']; ?></li>
                <li><?php echo $current_content['how_we_use_li3']; ?></li>
                <li><?php echo $current_content['how_we_use_li4']; ?></li>
                <li><?php echo $current_content['how_we_use_li5']; ?></li>
                <li><?php echo $current_content['how_we_use_li6']; ?></li>
                <li><?php echo $current_content['how_we_use_li7']; ?></li>
                <li><?php echo $current_content['how_we_use_li8']; ?></li>
                <li><?php echo $current_content['how_we_use_li9']; ?></li>
            </ul>
        </section>

        <section id="sharing-information">
            <h2><?php echo $current_content['sharing_info_heading']; ?></h2>
            <p><?php echo $current_content['sharing_info_p']; ?></p>
            <h3><?php echo $current_content['by_law_subheading']; ?></h3>
            <p><?php echo $current_content['by_law_p']; ?></p>
            <h3><?php echo $current_content['third_party_subheading']; ?></h3>
            <p><?php echo $current_content['third_party_p']; ?></p>
            <h3><?php echo $current_content['marketing_subheading']; ?></h3>
            <p><?php echo $current_content['marketing_p']; ?></p>
        </section>

        <section id="your-rights">
            <h2><?php echo $current_content['your_rights_heading']; ?></h2>
            <p><?php echo $current_content['your_rights_p']; ?></p>
            <ul>
                <li><?php echo $current_content['your_rights_li1']; ?></li>
                <li><?php echo $current_content['your_rights_li2']; ?></li>
                <li><?php echo $current_content['your_rights_li3']; ?></li>
                <li><?php echo $current_content['your_rights_li4']; ?></li>
                <li><?php echo $current_content['your_rights_li5']; ?></li>
                <li><?php echo $current_content['your_rights_li6']; ?></li>
                <li><?php echo $current_content['your_rights_li7']; ?></li>
            </ul>
        </section>

        <section id="data-security">
            <h2><?php echo $current_content['data_security_heading']; ?></h2>
            <p><?php echo $current_content['data_security_p']; ?></p>
        </section>

        <section id="data-retention">
            <h2><?php echo $current_content['data_retention_heading']; ?></h2>
            <p><?php echo $current_content['data_retention_p']; ?></p>
        </section>

        <section id="international-transfers">
            <h2><?php echo $current_content['international_transfers_heading']; ?></h2>
            <p><?php echo $current_content['international_transfers_p']; ?></p>
        </section>

        <section id="childrens-privacy">
            <h2><?php echo $current_content['childrens_privacy_heading']; ?></h2>
            <p><?php echo $current_content['childrens_privacy_p']; ?></p>
        </section>

        <section id="changes-to-policy">
            <h2><?php echo $current_content['changes_policy_heading']; ?></h2>
            <p><?php echo $current_content['changes_policy_p']; ?></p>
        </section>

        <section id="contact-us">
            <h2><?php echo $current_content['contact_us_heading']; ?></h2>
            <p><?php echo $current_content['contact_us_p']; ?></p>
            <ul>
                <li><?php echo $current_content['contact_us_li1']; ?></li>
                <li><?php echo $current_content['contact_us_li2']; ?></li>
            </ul>
        </section>

        <footer>
            <p class="text-center"><?php echo $current_content['footer_text']; ?></p>
        </footer>
    </div>
</body>
</html>