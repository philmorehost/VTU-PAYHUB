<?php
/**
 * Stage 3: Admin Configuration
 */

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $adminEmail = $_POST['admin_email'] ?? '';
    $adminPassword = $_POST['admin_password'] ?? '';
    $adminConfirmPassword = $_POST['admin_confirm_password'] ?? '';
    $adminPhone = $_POST['admin_phone'] ?? '';
    $adminPin = $_POST['admin_pin'] ?? '';
    $smtpHost = $_POST['smtp_host'] ?? '';
    $smtpUser = $_POST['smtp_user'] ?? '';
    $smtpPassword = $_POST['smtp_password'] ?? '';
    $datagiftingKey = $_POST['datagifting_key'] ?? '';
    $paystackKey = $_POST['paystack_key'] ?? '';

    // Validation
    if (!filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address";
    }

    if (strlen($adminPassword) < 8) {
        $errors[] = "Password must be at least 8 characters";
    }

    if ($adminPassword !== $adminConfirmPassword) {
        $errors[] = "Passwords do not match";
    }

    if (strlen($adminPin) !== 4 || !ctype_digit($adminPin)) {
        $errors[] = "PIN must be 4 digits";
    }

    if (empty($errors)) {
        // Store config in session
        $_SESSION['admin_config'] = [
            'email' => $adminEmail,
            'phone' => $adminPhone,
            'password' => $adminPassword,
            'pin' => $adminPin,
            'smtp_host' => $smtpHost,
            'smtp_user' => $smtpUser,
            'smtp_password' => $smtpPassword,
            'datagifting_key' => $datagiftingKey,
            'paystack_key' => $paystackKey
        ];

        // Redirect to completion
        header('Location: ?stage=4');
        exit;
    }
}
?>

<h2 class="text-2xl font-bold mb-4">Admin & API Configuration</h2>

<?php if (!empty($errors)): ?>
<div class="bg-red-500 bg-opacity-20 border border-red-400 rounded-lg p-4 mb-6">
    <?php foreach ($errors as $error): ?>
        <p class="text-red-100 mb-2">✗ <?php echo $error; ?></p>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<form method="POST" class="space-y-4">
    <div class="border-t border-purple-300 border-opacity-50 pt-4">
        <h3 class="font-semibold mb-3">Super Admin Account</h3>
        
        <div>
            <label class="block text-sm font-semibold mb-2">Admin Email</label>
            <input type="email" name="admin_email" required class="w-full bg-white bg-opacity-20 border border-purple-300 rounded-lg px-4 py-3 text-white placeholder-purple-200">
        </div>

        <div>
            <label class="block text-sm font-semibold mb-2">Admin Phone</label>
            <input type="tel" name="admin_phone" required class="w-full bg-white bg-opacity-20 border border-purple-300 rounded-lg px-4 py-3 text-white placeholder-purple-200">
        </div>

        <div>
            <label class="block text-sm font-semibold mb-2">Password</label>
            <input type="password" name="admin_password" required class="w-full bg-white bg-opacity-20 border border-purple-300 rounded-lg px-4 py-3 text-white placeholder-purple-200">
        </div>

        <div>
            <label class="block text-sm font-semibold mb-2">Confirm Password</label>
            <input type="password" name="admin_confirm_password" required class="w-full bg-white bg-opacity-20 border border-purple-300 rounded-lg px-4 py-3 text-white placeholder-purple-200">
        </div>

        <div>
            <label class="block text-sm font-semibold mb-2">Security PIN (4 digits)</label>
            <input type="text" name="admin_pin" maxlength="4" required class="w-full bg-white bg-opacity-20 border border-purple-300 rounded-lg px-4 py-3 text-white placeholder-purple-200">
        </div>
    </div>

    <div class="border-t border-purple-300 border-opacity-50 pt-4">
        <h3 class="font-semibold mb-3">Email Configuration</h3>
        
        <div>
            <label class="block text-sm font-semibold mb-2">SMTP Host</label>
            <input type="text" name="smtp_host" class="w-full bg-white bg-opacity-20 border border-purple-300 rounded-lg px-4 py-3 text-white placeholder-purple-200" placeholder="smtp.gmail.com">
        </div>

        <div>
            <label class="block text-sm font-semibold mb-2">SMTP Username</label>
            <input type="text" name="smtp_user" class="w-full bg-white bg-opacity-20 border border-purple-300 rounded-lg px-4 py-3 text-white placeholder-purple-200">
        </div>

        <div>
            <label class="block text-sm font-semibold mb-2">SMTP Password</label>
            <input type="password" name="smtp_password" class="w-full bg-white bg-opacity-20 border border-purple-300 rounded-lg px-4 py-3 text-white placeholder-purple-200">
        </div>
    </div>

    <div class="border-t border-purple-300 border-opacity-50 pt-4">
        <h3 class="font-semibold mb-3">API Keys</h3>
        
        <div>
            <label class="block text-sm font-semibold mb-2">DataGifting API Key</label>
            <input type="password" name="datagifting_key" class="w-full bg-white bg-opacity-20 border border-purple-300 rounded-lg px-4 py-3 text-white placeholder-purple-200">
        </div>

        <div>
            <label class="block text-sm font-semibold mb-2">Paystack Secret Key</label>
            <input type="password" name="paystack_key" class="w-full bg-white bg-opacity-20 border border-purple-300 rounded-lg px-4 py-3 text-white placeholder-purple-200">
        </div>
    </div>

    <div class="flex gap-4">
        <a href="?stage=2" class="flex-1 border border-purple-300 hover:bg-purple-300 hover:bg-opacity-10 text-white font-bold py-3 rounded-lg text-center">
            ← Back
        </a>
        <button type="submit" class="flex-1 bg-green-500 hover:bg-green-600 text-white font-bold py-3 rounded-lg">
            Complete Setup →
        </button>
    </div>
</form>
