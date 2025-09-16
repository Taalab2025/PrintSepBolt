<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PrintHub Egypt - Customer Support</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/customer_support.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <?php 
    include '../includes/header.php'; 
    require_once '../includes/config.php'; // Include config for CSRF token
    ?>

    <main class="customer-support-page">
        <section class="hero-section">
            <div class="container">
                <h1><?php echo __("how_can_we_help"); ?></h1>
                <p><?php echo __("search_help_submit_ticket"); ?></p>
                <div class="search-bar">
                    <input type="text" placeholder="<?php echo __("search_articles_topics"); ?>">
                    <button><i class="fas fa-search"></i></button>
                </div>
            </div>
        </section>

        <section class="help-center-categories">
            <div class="container">
                <h2><?php echo __("help_center"); ?></h2>
                <div class="categories-grid">
                    <div class="category-card">
                        <i class="fas fa-question-circle"></i>
                        <h3><?php echo __("getting_started"); ?></h3>
                        <p><?php echo __("learn_printhub"); ?></p>
                        <a href="#"><?php echo __("view_articles"); ?></a>
                    </div>
                    <div class="category-card">
                        <i class="fas fa-shopping-cart"></i>
                        <h3><?php echo __("orders_payments"); ?></h3>
                        <p><?php echo __("info_about_purchases"); ?></p>
                        <a href="#"><?php echo __("view_articles"); ?></a>
                    </div>
                    <div class="category-card">
                        <i class="fas fa-cog"></i>
                        <h3><?php echo __("account_management"); ?></h3>
                        <p><?php echo __("manage_profile_settings"); ?></p>
                        <a href="#"><?php echo __("view_articles"); ?></a>
                    </div>
                    <div class="category-card">
                        <i class="fas fa-print"></i>
                        <h3><?php echo __("products_services"); ?></h3>
                        <p><?php echo __("details_printing_options"); ?></p>
                        <a href="#"><?php echo __("view_articles"); ?></a>
                    </div>
                </div>
            </div>
        </section>

        <section class="ticket-submission-section">
            <div class="container">
                <h2><?php echo __("submit_support_ticket"); ?></h2>
                <p><?php echo __("cant_find_open_ticket"); ?></p>
                <form class="ticket-form" id="ticketForm">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                    <div class="form-group">
                        <label for="subject"><?php echo __("subject"); ?></label>
                        <input type="text" id="subject" name="subject" required>
                    </div>
                    <div class="form-group">
                        <label for="email"><?php echo __("your_email"); ?></label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="description"><?php echo __("description"); ?></label>
                        <textarea id="description" name="description" rows="6" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="attachment"><?php echo __("attach_file_optional"); ?></label>
                        <input type="file" id="attachment" name="attachment">
                    </div>
                    <button type="submit" class="btn-submit"><?php echo __("submit_ticket"); ?></button>
                </form>
                <div id="form-messages" style="margin-top: 20px; text-align: center;"></div>
            </div>
        </section>
    </main>

    <?php include '../includes/footer.php'; ?>

    <script src="../assets/js/main.js"></script>
    <script src="../assets/js/customer_support.js"></script>
</body>
</html>