<?php
// Start session and include necessary configuration files
session_start();
require_once 'config/database.php'; // Assuming database config is here
require_once 'includes/functions.php'; // Assuming common functions are here
require_once 'includes/session_management.php'; // Assuming session management is here
require_once 'includes/authentication.php'; // Assuming authentication is here
require_once 'includes/language_switcher.php'; // Assuming language switcher is here

// Initialize language and direction (LTR/RTL)
$current_lang = getCurrentLanguage(); // Function from language_switcher.php
$direction = ($current_lang == 'ar') ? 'rtl' : 'ltr';

// Include header
include 'templates/header.php'; // Assuming header.php contains navigation and initial HTML structure
?>

<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>" dir="<?php echo $direction; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo ($current_lang == 'en') ? 'About Us - PrintHub Egypt' : 'من نحن - برنت هب مصر'; ?></title>
    <!-- Main CSS file - path confirmed by user in previous tasks -->
    <link rel="stylesheet" href="../assets/css/main.css">
    <!-- Additional CSS for about page if needed -->
    <link rel="stylesheet" href="../assets/css/about.css">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Custom styles for RTL if needed -->
    <?php if ($direction == 'rtl'): ?>
        <link rel="stylesheet" href="../assets/css/rtl.css">
    <?php endif; ?>
</head>
<body class="<?php echo $direction; ?>-layout">

    <main class="container">
        <section class="about-intro">
            <h1><?php echo ($current_lang == 'en') ? 'About PrintHub Egypt' : 'عن برنت هب مصر'; ?></h1>
            <p><?php echo ($current_lang == 'en') ? 
                'PrintHub Egypt is a leading online platform dedicated to connecting customers with high-quality printing services across Egypt. Our mission is to simplify the printing process, offering a wide range of products from business cards and flyers to large format prints, all with exceptional quality and competitive pricing.' : 
                'برنت هب مصر هي منصة رائدة عبر الإنترنت مخصصة لربط العملاء بخدمات الطباعة عالية الجودة في جميع أنحاء مصر. مهمتنا هي تبسيط عملية الطباعة، وتقديم مجموعة واسعة من المنتجات من بطاقات العمل والنشرات إلى المطبوعات كبيرة الحجم، كل ذلك بجودة استثنائية وأسعار تنافسية.'; 
            ?></p>
            <p><?php echo ($current_lang == 'en') ? 
                'We pride ourselves on our commitment to customer satisfaction, innovative technology, and a seamless user experience. Whether you are a business looking for professional marketing materials or an individual needing personalized prints, PrintHub Egypt is your trusted partner.' : 
                'نحن نفخر بالتزامنا برضا العملاء، والتكنولوجيا المبتكرة، وتجربة المستخدم السلسة. سواء كنت شركة تبحث عن مواد تسويقية احترافية أو فردًا يحتاج إلى مطبوعات مخصصة، فإن برنت هب مصر هي شريكك الموثوق به.'; 
            ?></p>
        </section>

        <section class="our-mission">
            <h2><?php echo ($current_lang == 'en') ? 'Our Mission' : 'مهمتنا'; ?></h2>
            <p><?php echo ($current_lang == 'en') ? 
                'To empower businesses and individuals with easy access to premium printing solutions, fostering creativity and efficiency through a reliable and user-friendly online platform.' : 
                'تمكين الشركات والأفراد من الوصول بسهولة إلى حلول الطباعة المتميزة، وتعزيز الإبداع والكفاءة من خلال منصة إلكترونية موثوقة وسهلة الاستخدام.'; 
            ?></p>
        </section>

        <section class="our-vision">
            <h2><?php echo ($current_lang == 'en') ? 'Our Vision' : 'رؤيتنا'; ?></h2>
            <p><?php echo ($current_lang == 'en') ? 
                'To be the leading online printing marketplace in Egypt, recognized for our quality, innovation, and unwavering dedication to our customers.' : 
                'أن نكون سوق الطباعة الرائد عبر الإنترنت في مصر، معترفًا به لجودتنا وابتكارنا وتفانينا الثابت لعملائنا.'; 
            ?></p>
        </section>

        <section class="our-team">
            <h2><?php echo ($current_lang == 'en') ? 'Our Team' : 'فريقنا'; ?></h2>
            <div class="team-members-grid">
                <?php
                // Placeholder for fetching team members from the database
                // Example: Using PDO to fetch data
                try {
                    $stmt = $pdo->query("SELECT name_en, name_ar, title_en, title_ar, bio_en, bio_ar, image_url FROM team_members ORDER BY display_order");
                    $team_members = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    if ($team_members) {
                        foreach ($team_members as $member) {
                            $name = ($current_lang == 'en') ? $member['name_en'] : $member['name_ar'];
                            $title = ($current_lang == 'en') ? $member['title_en'] : $member['title_ar'];
                            $bio = ($current_lang == 'en') ? $member['bio_en'] : $member['bio_ar'];
                            $image = $member['image_url'] ?: '../assets/images/placeholder_team.jpg'; // Placeholder image
                            ?>
                            <div class="team-member-card">
                                <img src="<?php echo $image; ?>" alt="<?php echo $name; ?>" class="team-member-photo">
                                <h3><?php echo $name; ?></h3>
                                <p class="team-member-title"><?php echo $title; ?></p>
                                <p class="team-member-bio"><?php echo $bio; ?></p>
                            </div>
                            <?php
                        }
                    } else {
                        echo '<p>' . (($current_lang == 'en') ? 'No team members found.' : 'لم يتم العثور على أعضاء الفريق.') . '</p>';
                    }
                } catch (PDOException $e) {
                    // Log error and display a user-friendly message
                    error_log("Database error fetching team members: " . $e->getMessage());
                    echo '<p class="error-message">' . (($current_lang == 'en') ? 'Could not load team information. Please try again later.' : 'تعذر تحميل معلومات الفريق. الرجاء المحاولة مرة أخرى لاحقًا.') . '</p>';
                }
                ?>
            </div>
        </section>

        <!-- Placeholder for a contact form or other interactive elements -->
        <section class="contact-section">
            <h2><?php echo ($current_lang == 'en') ? 'Contact Us' : 'اتصل بنا'; ?></h2>
            <p><?php echo ($current_lang == 'en') ? 'Have questions? Reach out to us!' : 'لديك أسئلة؟ تواصل معنا!'; ?></p>
            <!-- Example of a simple form (requires AJAX for dynamic updates and proper validation) -->
            <form id="contactForm" action="api/contact.php" method="POST">
                <?php 
                // CSRF Token generation and inclusion
                // Assuming generateCsrfToken() and validateCsrfToken() functions exist in includes/functions.php
                // $csrf_token = generateCsrfToken();
                // echo '<input type="hidden" name="csrf_token" value="' . $csrf_token . '">';
                ?>
                <div class="form-group">
                    <label for="name"><?php echo ($current_lang == 'en') ? 'Name:' : 'الاسم:'; ?></label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="email"><?php echo ($current_lang == 'en') ? 'Email:' : 'البريد الإلكتروني:'; ?></label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="message"><?php echo ($current_lang == 'en') ? 'Message:' : 'الرسالة:'; ?></label>
                    <textarea id="message" name="message" rows="5" required></textarea>
                </div>
                <button type="submit"><?php echo ($current_lang == 'en') ? 'Send Message' : 'إرسال الرسالة'; ?></button>
                <div id="formMessage"></div>
            </form>
        </section>

    </main>

<?php
// Include footer
include 'templates/footer.php'; // Assuming footer.php contains closing HTML tags and common JS
?>

<!-- JavaScript for AJAX form submission and other dynamic functionalities -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> <!-- Example: jQuery for AJAX -->
<script src="../assets/js/main.js"></script> <!-- Main JS file -->
<script src="../assets/js/about.js"></script> <!-- Specific JS for about page -->
<script>
    // Example AJAX for contact form
    $(document).ready(function() {
        $('#contactForm').on('submit', function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            
            $.ajax({
                type: 'POST',
                url: $(this).attr('action'),
                data: formData,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $('#formMessage').html('<p class="success">' + response.message + '</p>');
                        $('#contactForm')[0].reset();
                    } else {
                        $('#formMessage').html('<p class="error">' + response.message + '</p>');
                    }
                },
                error: function(xhr, status, error) {
                    $('#formMessage').html('<p class="error">An error occurred: ' + error + '</p>');
                    console.error("AJAX Error: ", status, error, xhr.responseText);
                }
            });
        });
    });

    // Placeholder for search/filtering or pagination if 'About Us' page were to display dynamic lists
    // For example, if displaying a list of company achievements or news articles that could be filtered.
    function loadDynamicContent(filters) {
        // AJAX call to fetch filtered content
        console.log('Loading dynamic content with filters:', filters);
    }

    // Language switching logic (should be handled by includes/language_switcher.php and main.js)
    // Example: document.getElementById('lang-switcher').addEventListener('change', function() { /* ... */ });
</script>

</body>
</html>
