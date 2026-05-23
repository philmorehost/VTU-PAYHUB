<?php
/**
 * Stage 2: Database Setup
 */

$errors = [];
$dbConnected = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dbHost = $_POST['db_host'] ?? 'localhost';
    $dbName = $_POST['db_name'] ?? 'payhub_db';
    $dbUser = $_POST['db_user'] ?? 'root';
    $dbPassword = $_POST['db_password'] ?? '';

    try {
        // Test connection
        $pdo = new PDO(
            "mysql:host={$dbHost}",
            $dbUser,
            $dbPassword,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );

        // Create database if not exists
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

        // Switch to database
        $pdo = new PDO(
            "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
            $dbUser,
            $dbPassword,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );

        $dbConnected = true;

        // Store credentials in session for later use
        $_SESSION['db_config'] = [
            'host' => $dbHost,
            'name' => $dbName,
            'user' => $dbUser,
            'password' => $dbPassword
        ];

        // Run schema
        $schema = file_get_contents($rootPath . '/config/database.sql');
        $statements = array_filter(array_map('trim', explode(';', $schema)));

        foreach ($statements as $statement) {
            if (!empty($statement)) {
                $pdo->exec($statement);
            }
        }

        // Redirect to stage 3
        header('Location: ?stage=3');
        exit;
    } catch (Exception $e) {
        $errors[] = "Database connection failed: " . $e->getMessage();
    }
}
?>

<h2 class="text-2xl font-bold mb-4">Database Configuration</h2>

<?php if (!empty($errors)): ?>
<div class="bg-red-500 bg-opacity-20 border border-red-400 rounded-lg p-4 mb-6">
    <?php foreach ($errors as $error): ?>
        <p class="text-red-100 mb-2">✗ <?php echo $error; ?></p>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<form method="POST" class="space-y-4">
    <div>
        <label class="block text-sm font-semibold mb-2">Database Host</label>
        <input type="text" name="db_host" value="localhost" class="w-full bg-white bg-opacity-20 border border-purple-300 rounded-lg px-4 py-3 text-white placeholder-purple-200" placeholder="localhost or IP">
    </div>

    <div>
        <label class="block text-sm font-semibold mb-2">Database Name</label>
        <input type="text" name="db_name" value="payhub_db" class="w-full bg-white bg-opacity-20 border border-purple-300 rounded-lg px-4 py-3 text-white placeholder-purple-200" placeholder="payhub_db">
    </div>

    <div>
        <label class="block text-sm font-semibold mb-2">Database User</label>
        <input type="text" name="db_user" value="root" class="w-full bg-white bg-opacity-20 border border-purple-300 rounded-lg px-4 py-3 text-white placeholder-purple-200" placeholder="root">
    </div>

    <div>
        <label class="block text-sm font-semibold mb-2">Database Password</label>
        <input type="password" name="db_password" class="w-full bg-white bg-opacity-20 border border-purple-300 rounded-lg px-4 py-3 text-white placeholder-purple-200" placeholder="Leave blank if none">
    </div>

    <div class="flex gap-4">
        <a href="?stage=1" class="flex-1 border border-purple-300 hover:bg-purple-300 hover:bg-opacity-10 text-white font-bold py-3 rounded-lg text-center">
            ← Back
        </a>
        <button type="submit" class="flex-1 bg-green-500 hover:bg-green-600 text-white font-bold py-3 rounded-lg">
            Continue →
        </button>
    </div>
</form>
