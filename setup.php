<?php
/**
 * Setup Script for Borcelle Adventure
 * Run this file once to initialize the database and create necessary folders
 * Access: http://localhost/Brocelle/setup.php
 */

// Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'dbbrocelle');
define('SQL_FILE', __DIR__ . '/database.sql');

$errors = [];
$success = [];

// Step 1: Create Database Connection (without selecting database)
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
    
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
    
    $conn->set_charset("utf8mb4");
    $success[] = "✓ Connected to MySQL server";
    
} catch (Exception $e) {
    $errors[] = "✗ MySQL Connection Error: " . $e->getMessage();
    displayResults($errors, $success);
    exit;
}

// Step 2: Create Database if not exists
try {
    $sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
    if ($conn->query($sql) === TRUE) {
        $success[] = "✓ Database '" . DB_NAME . "' created or already exists";
    } else {
        throw new Exception($conn->error);
    }
    
    // Select the database
    $conn->select_db(DB_NAME);
    
} catch (Exception $e) {
    $errors[] = "✗ Database Creation Error: " . $e->getMessage();
    displayResults($errors, $success);
    exit;
}

// Step 3: Import SQL file
try {
    if (!file_exists(SQL_FILE)) {
        throw new Exception("SQL file not found: " . SQL_FILE);
    }
    
    $sql = file_get_contents(SQL_FILE);
    
    // Remove CREATE DATABASE and USE statements since we already did that
    $sql = preg_replace('/CREATE DATABASE.*?;/i', '', $sql);
    $sql = preg_replace('/USE.*?;/i', '', $sql);
    
    // Split into individual queries
    $queries = array_filter(array_map('trim', explode(';', $sql)));
    
    $imported = 0;
    foreach ($queries as $query) {
        if (!empty($query)) {
            if ($conn->query($query) === TRUE) {
                $imported++;
            } else {
                // Ignore errors for already existing tables
                if (strpos($conn->error, 'already exists') === false && 
                    strpos($conn->error, 'Duplicate entry') === false) {
                    $errors[] = "✗ Query Error: " . $conn->error;
                }
            }
        }
    }
    
    $success[] = "✓ Imported $imported SQL queries successfully";
    
} catch (Exception $e) {
    $errors[] = "✗ SQL Import Error: " . $e->getMessage();
}

// Step 4: Create uploads directory
try {
    $uploadDir = __DIR__ . '/uploads/payments';
    
    if (!file_exists($uploadDir)) {
        if (mkdir($uploadDir, 0777, true)) {
            $success[] = "✓ Created uploads directory: $uploadDir";
        } else {
            throw new Exception("Failed to create directory");
        }
    } else {
        $success[] = "✓ Uploads directory already exists";
    }
    
    // Make sure it's writable
    if (is_writable($uploadDir)) {
        $success[] = "✓ Uploads directory is writable";
    } else {
        $errors[] = "✗ Warning: Uploads directory is not writable. Please set permissions to 777";
    }
    
} catch (Exception $e) {
    $errors[] = "✗ Directory Creation Error: " . $e->getMessage();
}

// Step 5: Verify installation
try {
    $result = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'admin'");
    $row = $result->fetch_assoc();
    
    if ($row['count'] > 0) {
        $success[] = "✓ Admin user found in database";
    } else {
        $errors[] = "✗ Warning: No admin user found";
    }
    
    $result = $conn->query("SELECT COUNT(*) as count FROM products");
    $row = $result->fetch_assoc();
    $success[] = "✓ Found " . $row['count'] . " products in database";
    
    $result = $conn->query("SELECT COUNT(*) as count FROM categories");
    $row = $result->fetch_assoc();
    $success[] = "✓ Found " . $row['count'] . " categories in database";
    
} catch (Exception $e) {
    $errors[] = "✗ Verification Error: " . $e->getMessage();
}

$conn->close();

// Display results
displayResults($errors, $success);

function displayResults($errors, $success) {
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Borcelle Adventure - Setup</title>
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            
            body {
                font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 20px;
            }
            
            .container {
                background: white;
                border-radius: 16px;
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
                max-width: 600px;
                width: 100%;
                padding: 40px;
            }
            
            h1 {
                color: #667eea;
                font-size: 32px;
                margin-bottom: 10px;
                text-align: center;
            }
            
            .subtitle {
                color: #666;
                text-align: center;
                margin-bottom: 30px;
                font-size: 14px;
            }
            
            .results {
                margin-top: 20px;
            }
            
            .result-item {
                padding: 12px 16px;
                margin-bottom: 8px;
                border-radius: 8px;
                font-size: 14px;
                line-height: 1.5;
            }
            
            .success {
                background-color: #d1fae5;
                color: #065f46;
                border-left: 4px solid #10b981;
            }
            
            .error {
                background-color: #fee2e2;
                color: #991b1b;
                border-left: 4px solid #ef4444;
            }
            
            .status {
                text-align: center;
                padding: 20px;
                margin: 20px 0;
                border-radius: 12px;
                font-size: 18px;
                font-weight: 600;
            }
            
            .status.complete {
                background-color: #d1fae5;
                color: #065f46;
            }
            
            .status.incomplete {
                background-color: #fef3c7;
                color: #92400e;
            }
            
            .actions {
                margin-top: 30px;
                display: flex;
                gap: 12px;
                justify-content: center;
            }
            
            .btn {
                padding: 12px 24px;
                border-radius: 8px;
                text-decoration: none;
                font-weight: 600;
                transition: all 0.3s;
                display: inline-block;
            }
            
            .btn-primary {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
            }
            
            .btn-primary:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
            }
            
            .btn-secondary {
                background: #f3f4f6;
                color: #374151;
            }
            
            .btn-secondary:hover {
                background: #e5e7eb;
            }
            
            .info-box {
                background: #eff6ff;
                border: 1px solid #3b82f6;
                border-radius: 8px;
                padding: 16px;
                margin-top: 20px;
            }
            
            .info-box h3 {
                color: #1e40af;
                font-size: 16px;
                margin-bottom: 8px;
            }
            
            .info-box p {
                color: #1e40af;
                font-size: 14px;
                line-height: 1.6;
            }
            
            .info-box ul {
                margin-top: 8px;
                margin-left: 20px;
            }
            
            .info-box li {
                color: #1e40af;
                font-size: 14px;
                margin-bottom: 4px;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>🏔️ Borcelle Adventure</h1>
            <p class="subtitle">Setup & Installation</p>
            
            <?php if (empty($errors)): ?>
                <div class="status complete">
                    ✅ Setup Completed Successfully!
                </div>
            <?php else: ?>
                <div class="status incomplete">
                    ⚠️ Setup Completed with Warnings
                </div>
            <?php endif; ?>
            
            <div class="results">
                <?php foreach ($success as $msg): ?>
                    <div class="result-item success"><?php echo htmlspecialchars($msg); ?></div>
                <?php endforeach; ?>
                
                <?php foreach ($errors as $msg): ?>
                    <div class="result-item error"><?php echo htmlspecialchars($msg); ?></div>
                <?php endforeach; ?>
            </div>
            
            <?php if (empty($errors)): ?>
                <div class="info-box">
                    <h3>📋 Default Admin Credentials</h3>
                    <ul>
                        <li><strong>Email:</strong> admin@borcelle.com</li>
                        <li><strong>Password:</strong> password</li>
                    </ul>
                    <p style="margin-top: 12px;"><strong>⚠️ IMPORTANT:</strong> Change the admin password after first login!</p>
                </div>
            <?php endif; ?>
            
            <div class="actions">
                <a href="/Brocelle/index.php" class="btn btn-primary">
                    🏠 Go to Homepage
                </a>
                <a href="/Brocelle/admin/" class="btn btn-secondary">
                    🔐 Admin Panel
                </a>
            </div>
        </div>
    </body>
    </html>
    <?php
}
?>
