<?php
session_start();

$stage = isset($_GET['stage']) ? (int)$_GET['stage'] : 1;
$error = '';
$success = '';

// Check if already installed (simplistic check for config file)
if (file_exists('../config/config.php') && $stage < 4) {
    header('Location: ../index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($stage === 2) {
        $db_host = $_POST['db_host'];
        $db_name = $_POST['db_name'];
        $db_user = $_POST['db_user'];
        $db_pass = $_POST['db_pass'];

        try {
            $pdo = new PDO("mysql:host=$db_host", $db_user, $db_pass);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
            $pdo->exec("USE `$db_name` ");

            // Import schema
            $schema = file_get_contents('../config/schema.sql');
            $pdo->exec($schema);

            // Save config
            $config_content = "<?php\n"
                . "define('DB_HOST', '$db_host');\n"
                . "define('DB_NAME', '$db_name');\n"
                . "define('DB_USER', '$db_user');\n"
                . "define('DB_PASS', '$db_pass');\n";
            file_put_contents('../config/config.php', $config_content);

            header('Location: ?stage=3');
            exit;
        } catch (PDOException $e) {
            $error = "Database Connection Failed: " . $e->getMessage();
        }
    } elseif ($stage === 3) {
        require_once '../config/config.php';
        $admin_email = $_POST['admin_email'];
        $admin_pass = password_hash($_POST['admin_pass'], PASSWORD_BCRYPT);
        $admin_name = $_POST['admin_name'];

        try {
            $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASS);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, 'admin')");
            $stmt->execute([$admin_name, $admin_email, $admin_pass]);

            header('Location: ?stage=4');
            exit;
        } catch (PDOException $e) {
            $error = "Failed to create admin: " . $e->getMessage();
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PayHub Installer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #fcf9f8; }
        .glass-card { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.3); }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6">
    <div class="max-w-md w-full glass-card p-8 rounded-3xl shadow-xl">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-indigo-600">PayHub</h1>
            <p class="text-gray-500">System Installation - Stage <?php echo $stage; ?></p>
        </div>

        <?php if ($error): ?>
            <div class="bg-red-50 text-red-600 p-4 rounded-xl mb-6 text-sm"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if ($stage === 1): ?>
            <div class="space-y-6">
                <h2 class="text-xl font-semibold">Requirement Check</h2>
                <ul class="space-y-3">
                    <?php
                    $reqs = [
                        'PHP Version >= 8.0' => PHP_VERSION_ID >= 80000,
                        'PDO Extension' => extension_loaded('pdo'),
                        'PDO MySQL Extension' => extension_loaded('pdo_mysql'),
                        'CURL Extension' => extension_loaded('curl'),
                        'MBString Extension' => extension_loaded('mbstring'),
                        'Config Directory Writable' => is_writable('../config'),
                    ];
                    $all_ok = true;
                    foreach ($reqs as $label => $ok):
                        if (!$ok) $all_ok = false;
                    ?>
                        <li class="flex justify-between items-center">
                            <span><?php echo $label; ?></span>
                            <?php if ($ok): ?>
                                <span class="text-green-500">✔</span>
                            <?php else: ?>
                                <span class="text-red-500">✘</span>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <?php if ($all_ok): ?>
                    <a href="?stage=2" class="block w-full bg-indigo-600 text-white text-center py-3 rounded-xl font-bold hover:bg-indigo-700 transition">Continue to Database</a>
                <?php else: ?>
                    <p class="text-red-500 text-sm text-center">Please fix the requirements to continue.</p>
                <?php endif; ?>
            </div>

        <?php elseif ($stage === 2): ?>
            <form method="POST" class="space-y-4">
                <h2 class="text-xl font-semibold">Database Setup</h2>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Host</label>
                    <input type="text" name="db_host" value="localhost" class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3 bg-white" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Database Name</label>
                    <input type="text" name="db_name" class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3 bg-white" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">User</label>
                    <input type="text" name="db_user" class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3 bg-white" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Password</label>
                    <input type="password" name="db_pass" class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3 bg-white">
                </div>
                <button type="submit" class="w-full bg-indigo-600 text-white py-3 rounded-xl font-bold hover:bg-indigo-700 transition">Install Schema</button>
            </form>

        <?php elseif ($stage === 3): ?>
            <form method="POST" class="space-y-4">
                <h2 class="text-xl font-semibold">Admin Account</h2>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Full Name</label>
                    <input type="text" name="admin_name" class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3 bg-white" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Email Address</label>
                    <input type="email" name="admin_email" class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3 bg-white" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Password</label>
                    <input type="password" name="admin_pass" class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3 bg-white" required>
                </div>
                <button type="submit" class="w-full bg-indigo-600 text-white py-3 rounded-xl font-bold hover:bg-indigo-700 transition">Complete Setup</button>
            </form>

        <?php elseif ($stage === 4): ?>
            <div class="text-center space-y-6">
                <div class="w-20 h-20 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <h2 class="text-2xl font-bold">Congratulations!</h2>
                <p class="text-gray-600">PayHub has been successfully installed. You can now login to the admin panel to manage your platform.</p>
                <div class="bg-indigo-50 p-4 rounded-xl text-left text-sm text-indigo-700">
                    <strong>Next Steps:</strong>
                    <ul class="list-disc ml-5 mt-2">
                        <li>Login at <code class="bg-indigo-100 px-1">/login</code></li>
                        <li>Configure API gateways in Admin Dashboard</li>
                        <li>Set up SMTP settings for email notifications</li>
                        <li>Delete the <code class="bg-indigo-100 px-1">/install</code> directory for security</li>
                    </ul>
                </div>
                <a href="../index.php" class="block w-full bg-indigo-600 text-white py-3 rounded-xl font-bold hover:bg-indigo-700 transition">Go to Website</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
