<?php
/**
 * PrintHub Egypt - Complete System Setup
 * This script sets up the entire printing marketplace system
 * Run this ONCE after uploading to your server
 */

// Configuration - UPDATE THESE VALUES FOR YOUR SERVER
$config = [
    'db_host' => 'localhost',
    'db_name' => 'u671773932_PrintSep15',
    'db_user' => 'u671773932_PrintSep15',
    'db_pass' => 'u671773932_P',
    'admin_email' => 'admin@printhub.com',
    'admin_password' => 'admin123',
    'site_url' => 'https://pm.taalabprojs.com'
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PrintHub Egypt - System Setup</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1e40af 0%, #0284c7 100%);
            margin: 0;
            padding: 20px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .setup-container {
            background: white;
            border-radius: 15px;
            padding: 40px;
            max-width: 800px;
            width: 100%;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo h1 {
            color: #1e40af;
            font-size: 2.5rem;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }
        .logo i {
            font-size: 3rem;
        }
        .step {
            background: #f8fafc;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
            border-left: 5px solid #1e40af;
        }
        .step h3 {
            color: #1e40af;
            margin-top: 0;
        }
        .success {
            background: #f0fdf4;
            border-left-color: #059669;
            color: #059669;
        }
        .error {
            background: #fef2f2;
            border-left-color: #dc2626;
            color: #dc2626;
        }
        .warning {
            background: #fffbeb;
            border-left-color: #d97706;
            color: #d97706;
        }
        .btn {
            background: #1e40af;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin: 10px 5px;
            transition: all 0.2s;
        }
        .btn:hover {
            background: #1e3a8a;
            transform: translateY(-2px);
        }
        .btn-success {
            background: #059669;
        }
        .btn-success:hover {
            background: #047857;
        }
        .progress {
            background: #e5e7eb;
            border-radius: 10px;
            height: 20px;
            margin: 20px 0;
            overflow: hidden;
        }
        .progress-bar {
            background: linear-gradient(90deg, #1e40af, #059669);
            height: 100%;
            transition: width 0.5s ease;
        }
        .config-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .config-table th,
        .config-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }
        .config-table th {
            background: #f8fafc;
            font-weight: 600;
        }
        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin: 20px 0;
        }
        .feature-item {
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
        }
        .feature-item i {
            font-size: 2rem;
            color: #1e40af;
            margin-bottom: 10px;
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="setup-container">
        <div class="logo">
            <h1><i class="fas fa-print"></i> PrintHub Egypt</h1>
            <p>Complete Printing Marketplace System Setup</p>
        </div>

        <?php if (!isset($_POST['setup'])): ?>
        
        <div class="step">
            <h3><i class="fas fa-info-circle"></i> System Information</h3>
            <p>This setup will install the complete PrintHub Egypt printing marketplace system with:</p>
            
            <div class="feature-grid">
                <div class="feature-item">
                    <i class="fas fa-database"></i>
                    <h4>Complete Database</h4>
                    <p>20+ tables with relationships</p>
                </div>
                <div class="feature-item">
                    <i class="fas fa-users"></i>
                    <h4>Multi-Role System</h4>
                    <p>Admin, Vendor, Customer roles</p>
                </div>
                <div class="feature-item">
                    <i class="fas fa-quote-left"></i>
                    <h4>Quote System</h4>
                    <p>Request & compare quotes</p>
                </div>
                <div class="feature-item">
                    <i class="fas fa-shopping-cart"></i>
                    <h4>Order Management</h4>
                    <p>Complete order workflow</p>
                </div>
                <div class="feature-item">
                    <i class="fas fa-star"></i>
                    <h4>Review System</h4>
                    <p>Ratings and feedback</p>
                </div>
                <div class="feature-item">
                    <i class="fas fa-language"></i>
                    <h4>Bilingual Support</h4>
                    <p>English & Arabic</p>
                </div>
            </div>
        </div>

        <div class="step">
            <h3><i class="fas fa-cog"></i> Configuration</h3>
            <table class="config-table">
                <tr><th>Setting</th><th>Value</th></tr>
                <tr><td>Database Host</td><td><?php echo $config['db_host']; ?></td></tr>
                <tr><td>Database Name</td><td><?php echo $config['db_name']; ?></td></tr>
                <tr><td>Database User</td><td><?php echo $config['db_user']; ?></td></tr>
                <tr><td>Admin Email</td><td><?php echo $config['admin_email']; ?></td></tr>
                <tr><td>Site URL</td><td><?php echo $config['site_url']; ?></td></tr>
            </table>
        </div>

        <div class="step warning">
            <h3><i class="fas fa-exclamation-triangle"></i> Important Notes</h3>
            <ul>
                <li>Make sure your database credentials are correct</li>
                <li>Ensure PHP has write permissions to the uploads directory</li>
                <li>This will create/overwrite the database and tables</li>
                <li>Run this setup only ONCE</li>
                <li>Delete this file after successful setup for security</li>
            </ul>
        </div>

        <form method="POST">
            <button type="submit" name="setup" class="btn">
                <i class="fas fa-rocket"></i> Start Installation
            </button>
        </form>

        <?php else: ?>

        <div class="progress">
            <div class="progress-bar" style="width: 0%" id="progressBar"></div>
        </div>

        <?php
        $steps = [];
        $currentStep = 0;
        
        // Step 1: Database Connection
        $currentStep++;
        try {
            $pdo = new PDO(
                "mysql:host={$config['db_host']}", 
                $config['db_user'], 
                $config['db_pass'],
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
            $steps[] = ['success', 'Database Connection', 'Successfully connected to MySQL server'];
        } catch (Exception $e) {
            $steps[] = ['error', 'Database Connection', 'Failed to connect: ' . $e->getMessage()];
        }

        // Step 2: Create Database
        $currentStep++;
        try {
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$config['db_name']}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $pdo->exec("USE `{$config['db_name']}`");
            $steps[] = ['success', 'Database Creation', 'Database created/selected successfully'];
        } catch (Exception $e) {
            $steps[] = ['error', 'Database Creation', 'Failed to create database: ' . $e->getMessage()];
        }

        // Step 3: Create Tables
        $currentStep++;
        try {
            $schema = file_get_contents(__DIR__ . '/database/complete_schema.sql');
            if ($schema) {
                // Remove the database creation part since we already did it
                $schema = preg_replace('/CREATE DATABASE.*?;/s', '', $schema);
                $schema = preg_replace('/USE.*?;/s', '', $schema);
                
                $pdo->exec($schema);
                $steps[] = ['success', 'Table Creation', 'All database tables created successfully'];
            } else {
                $steps[] = ['error', 'Table Creation', 'Could not read schema file'];
            }
        } catch (Exception $e) {
            $steps[] = ['error', 'Table Creation', 'Failed to create tables: ' . $e->getMessage()];
        }

        // Step 4: Insert Sample Data
        $currentStep++;
        try {
            $sampleData = file_get_contents(__DIR__ . '/database/sample_data.sql');
            if ($sampleData) {
                $pdo->exec($sampleData);
                $steps[] = ['success', 'Sample Data', 'Sample data inserted successfully'];
            } else {
                $steps[] = ['warning', 'Sample Data', 'Could not read sample data file'];
            }
        } catch (Exception $e) {
            $steps[] = ['warning', 'Sample Data', 'Sample data insertion failed: ' . $e->getMessage()];
        }

        // Step 5: Create Directories
        $currentStep++;
        try {
            $dirs = ['assets/uploads', 'assets/uploads/designs', 'assets/uploads/profiles', 'assets/uploads/services'];
            foreach ($dirs as $dir) {
                if (!is_dir($dir)) {
                    mkdir($dir, 0755, true);
                }
            }
            $steps[] = ['success', 'Directory Creation', 'Upload directories created successfully'];
        } catch (Exception $e) {
            $steps[] = ['warning', 'Directory Creation', 'Some directories could not be created: ' . $e->getMessage()];
        }

        // Step 6: Configuration File
        $currentStep++;
        try {
            $configContent = "<?php
// PrintHub Egypt - Database Configuration
define('DB_HOST', '{$config['db_host']}');
define('DB_NAME', '{$config['db_name']}');
define('DB_USER', '{$config['db_user']}');
define('DB_PASS', '{$config['db_pass']}');
define('SITE_URL', '{$config['site_url']}');
define('ADMIN_EMAIL', '{$config['admin_email']}');

// Security
define('CSRF_TOKEN_NAME', 'csrf_token');
define('SESSION_LIFETIME', 3600);

// File Upload
define('MAX_FILE_SIZE', 10485760); // 10MB
define('UPLOAD_PATH', 'assets/uploads/');

// Email Configuration (Update these)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@gmail.com');
define('SMTP_PASS', 'your-app-password');
?>";
            
            file_put_contents('config/database.php', $configContent);
            $steps[] = ['success', 'Configuration', 'Configuration file created successfully'];
        } catch (Exception $e) {
            $steps[] = ['warning', 'Configuration', 'Configuration file creation failed: ' . $e->getMessage()];
        }

        // Display results
        foreach ($steps as $i => $step) {
            echo "<div class='step {$step[0]}'>";
            echo "<h3><i class='fas fa-" . ($step[0] == 'success' ? 'check' : ($step[0] == 'error' ? 'times' : 'exclamation-triangle')) . "'></i> {$step[1]}</h3>";
            echo "<p>{$step[2]}</p>";
            echo "</div>";
        }

        $successCount = count(array_filter($steps, function($s) { return $s[0] == 'success'; }));
        $totalSteps = count($steps);
        $progress = ($successCount / $totalSteps) * 100;
        ?>

        <script>
        document.getElementById('progressBar').style.width = '<?php echo $progress; ?>%';
        </script>

        <?php if ($successCount >= 4): ?>
        <div class="step success">
            <h3><i class="fas fa-check-circle"></i> Installation Complete!</h3>
            <p>Your PrintHub Egypt marketplace is ready! Here are your login credentials:</p>
            <table class="config-table">
                <tr><th>Role</th><th>Email</th><th>Password</th></tr>
                <tr><td>Admin</td><td>admin@printhub.com</td><td>admin123</td></tr>
                <tr><td>Vendor</td><td>vendor1@example.com</td><td>vendor123</td></tr>
                <tr><td>Customer</td><td>customer1@example.com</td><td>customer123</td></tr>
            </table>
            
            <div style="text-align: center; margin-top: 30px;">
                <a href="public/index.php" class="btn btn-success">
                    <i class="fas fa-home"></i> Visit Your Marketplace
                </a>
                <a href="admin/index.php" class="btn">
                    <i class="fas fa-cog"></i> Admin Panel
                </a>
            </div>
        </div>

        <div class="step warning">
            <h3><i class="fas fa-shield-alt"></i> Security Notice</h3>
            <p><strong>IMPORTANT:</strong> Delete this setup file (setup_complete_system.php) immediately for security!</p>
        </div>

        <?php else: ?>
        <div class="step error">
            <h3><i class="fas fa-times-circle"></i> Installation Failed</h3>
            <p>Some critical steps failed. Please check your configuration and try again.</p>
        </div>
        <?php endif; ?>

        <?php endif; ?>
    </div>
</body>
</html>

