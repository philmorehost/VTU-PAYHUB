<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'PayHub - VTU & Bill Payment'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: linear-gradient(135deg, #1a0033 0%, #2d0052 100%); }
        .glass { backdrop-filter: blur(10px); background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); }
        .gradient-text { background: linear-gradient(135deg, #a855f7 0%, #ec4899 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .btn-primary { background: linear-gradient(135deg, #a855f7 0%, #ec4899 100%); }
        .shimmer { animation: shimmer 2s infinite; }
        @keyframes shimmer {
            0% { opacity: 1; }
            50% { opacity: 0.7; }
            100% { opacity: 1; }
        }
    </style>
</head>
<body>
    <!-- Top Navigation -->
    <nav class="sticky top-0 z-50 glass border-b border-purple-500 border-opacity-20">
        <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-purple-400 to-pink-400 flex items-center justify-center">
                    <span class="text-white font-bold">P</span>
                </div>
                <span class="text-xl font-bold gradient-text">PayHub</span>
            </div>

            <div class="hidden md:flex items-center gap-6 text-sm">
                <a href="#" class="text-purple-200 hover:text-white transition">Services</a>
                <a href="#" class="text-purple-200 hover:text-white transition">Pricing</a>
                <a href="#" class="text-purple-200 hover:text-white transition">Developers</a>
            </div>

            <div class="flex items-center gap-3">
                <?php if ($auth && $auth->isLoggedIn()): ?>
                    <div class="flex items-center gap-3">
                        <span class="text-purple-200 text-sm"><?php echo htmlspecialchars($auth->getUser()['email'] ?? ''); ?></span>
                        <a href="?logout" class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg text-sm transition">Logout</a>
                    </div>
                <?php else: ?>
                    <a href="/public/index.php?page=login" class="text-purple-200 hover:text-white transition text-sm">Login</a>
                    <a href="/public/index.php?page=register" class="px-4 py-2 btn-primary text-white rounded-lg text-sm hover:shadow-lg hover:shadow-purple-500/50 transition">Sign Up</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
