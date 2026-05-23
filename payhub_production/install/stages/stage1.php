<?php
/**
 * Stage 1: Welcome & Environment Check
 */

$errors = [];
$warnings = [];

// Check PHP version
$phpVersion = phpversion();
$minVersion = '8.1.0';
if (version_compare($phpVersion, $minVersion, '<')) {
    $errors[] = "PHP $minVersion or higher required (current: $phpVersion)";
} else {
    $success = "✓ PHP version: $phpVersion";
}

// Check required extensions
$requiredExtensions = ['curl', 'pdo', 'pdo_mysql', 'mbstring', 'openssl', 'json'];
$missingExtensions = [];

foreach ($requiredExtensions as $ext) {
    if (!extension_loaded($ext)) {
        $missingExtensions[] = $ext;
    }
}

if (!empty($missingExtensions)) {
    $errors[] = "Missing extensions: " . implode(', ', $missingExtensions);
}

// Check directory permissions
$directories = [
    $rootPath . '/logs' => 'Logs directory',
    $rootPath . '/storage' => 'Storage directory',
    $rootPath . '/config' => 'Config directory'
];

$unwritable = [];
foreach ($directories as $dir => $name) {
    if (!is_writable($dir)) {
        $unwritable[] = "$name ($dir)";
    }
}

if (!empty($unwritable)) {
    $warnings[] = "The following directories are not writable: " . implode(', ', $unwritable);
}
?>

<h2 class="text-2xl font-bold mb-4">Welcome to PayHub Setup</h2>

<div class="space-y-4 mb-6">
    <p class="text-purple-100">Let's prepare your PayHub installation. This wizard will guide you through the setup process.</p>
    
    <div class="bg-green-500 bg-opacity-20 border border-green-400 rounded-lg p-4">
        <p class="font-semibold">✓ Environment Check</p>
        <p class="text-sm text-green-100"><?php echo $success ?? ''; ?></p>
    </div>

    <?php if (!empty($missingExtensions)): ?>
    <div class="bg-red-500 bg-opacity-20 border border-red-400 rounded-lg p-4">
        <p class="font-semibold text-red-200">✗ Missing Requirements</p>
        <ul class="text-sm text-red-100 mt-2">
            <?php foreach ($errors as $error): ?>
                <li>• <?php echo $error; ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <?php if (!empty($warnings)): ?>
    <div class="bg-yellow-500 bg-opacity-20 border border-yellow-400 rounded-lg p-4">
        <p class="font-semibold text-yellow-200">⚠ Warnings</p>
        <ul class="text-sm text-yellow-100 mt-2">
            <?php foreach ($warnings as $warning): ?>
                <li>• <?php echo $warning; ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>
</div>

<div class="flex gap-4">
    <?php if (empty($errors)): ?>
    <a href="?stage=2" class="flex-1 bg-green-500 hover:bg-green-600 text-white font-bold py-3 rounded-lg text-center">
        Continue to Database Setup →
    </a>
    <?php else: ?>
    <div class="flex-1 bg-gray-400 text-gray-600 font-bold py-3 rounded-lg text-center cursor-not-allowed">
        Fix errors above to continue
    </div>
    <?php endif; ?>
</div>
