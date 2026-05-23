<?php

/**
 * PayHub Multi-Stage Installer
 * Wizard for initial setup and configuration
 */

session_start();

$installerPath = __DIR__;
$rootPath = dirname($installerPath);
$configFile = $rootPath . '/config/config.php';
$stage = isset($_GET['stage']) ? intval($_GET['stage']) : 1;

// Check if already installed
if (file_exists($configFile) && isset($_GET['stage']) === false) {
    header('Location: /public/index.php');
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PayHub Setup Wizard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .glass { backdrop-filter: blur(10px); background: rgba(255,255,255,0.1); }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-2xl">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-white mb-2">PayHub</h1>
            <p class="text-purple-200">VTU & Bill Payment Platform</p>
            <p class="text-purple-100 text-sm mt-2">Setup Wizard - Step <?php echo $stage; ?> of 4</p>
        </div>

        <!-- Progress Bar -->
        <div class="mb-8">
            <div class="flex gap-2">
                <?php for ($i = 1; $i <= 4; $i++): ?>
                    <div class="flex-1 h-2 rounded-full <?php echo $i <= $stage ? 'bg-green-400' : 'bg-gray-400'; ?>"></div>
                <?php endfor; ?>
            </div>
        </div>

        <!-- Stage Content -->
        <div class="glass rounded-2xl p-8 text-white">
            <?php
            if ($stage === 1) {
                include 'stages/stage1.php';
            } elseif ($stage === 2) {
                include 'stages/stage2.php';
            } elseif ($stage === 3) {
                include 'stages/stage3.php';
            } elseif ($stage === 4) {
                include 'stages/stage4.php';
            }
            ?>
        </div>
    </div>
</body>
</html>
