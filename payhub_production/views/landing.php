<?php
// Landing page controller logic
$pageTitle = "PayHub - VTU & Bill Payment Platform";
$userType = null;

if (isset($_SESSION['user_id'])) {
    $userType = $_SESSION['user_type'] ?? 'consumer';
}
?>
<?php include __DIR__ . '/partials/header.php'; ?>

<main class="flex-1">
    <!-- Hero Section -->
    <section class="max-w-7xl mx-auto px-4 py-24 text-center">
        <h1 class="text-5xl md:text-6xl font-bold text-white mb-6 leading-tight">
            Fast, Secure,<br>
            <span class="gradient-text">Reliable Payments</span>
        </h1>
        
        <p class="text-xl text-purple-200 mb-8 max-w-2xl mx-auto">
            Buy airtime, data, pay bills, and manage your finances with PayHub - Nigeria's most trusted VTU platform.
        </p>

        <div class="flex gap-4 justify-center mb-12">
            <?php if (!$userType): ?>
                <a href="?page=register" class="px-8 py-4 btn-primary text-white rounded-lg hover:shadow-lg hover:shadow-purple-500/50 transition font-semibold">
                    Get Started Free
                </a>
                <a href="?page=login" class="px-8 py-4 glass text-white rounded-lg hover:bg-purple-500 hover:bg-opacity-20 transition font-semibold">
                    Sign In
                </a>
            <?php else: ?>
                <a href="/dashboard" class="px-8 py-4 btn-primary text-white rounded-lg hover:shadow-lg hover:shadow-purple-500/50 transition font-semibold">
                    Go to Dashboard
                </a>
            <?php endif; ?>
        </div>

        <!-- Stats -->
        <div class="grid md:grid-cols-3 gap-8 mt-16">
            <div class="glass rounded-xl p-6">
                <p class="text-4xl font-bold gradient-text mb-2">2M+</p>
                <p class="text-purple-300">Active Users</p>
            </div>
            <div class="glass rounded-xl p-6">
                <p class="text-4xl font-bold gradient-text mb-2">₦50B+</p>
                <p class="text-purple-300">Transactions Processed</p>
            </div>
            <div class="glass rounded-xl p-6">
                <p class="text-4xl font-bold gradient-text mb-2">99.9%</p>
                <p class="text-purple-300">Uptime Guarantee</p>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="max-w-7xl mx-auto px-4 py-16">
        <h2 class="text-3xl font-bold text-white mb-12 text-center">Our Services</h2>
        
        <div class="grid md:grid-cols-4 gap-6">
            <div class="glass rounded-xl p-6 hover:bg-purple-500 hover:bg-opacity-20 transition cursor-pointer">
                <div class="text-3xl mb-3">📱</div>
                <h3 class="font-bold text-white mb-2">Airtime & Data</h3>
                <p class="text-purple-300 text-sm">Instant top-up for all networks</p>
            </div>

            <div class="glass rounded-xl p-6 hover:bg-purple-500 hover:bg-opacity-20 transition cursor-pointer">
                <div class="text-3xl mb-3">📺</div>
                <h3 class="font-bold text-white mb-2">Cable TV</h3>
                <p class="text-purple-300 text-sm">DSTV, GOTV, StarTimes subscriptions</p>
            </div>

            <div class="glass rounded-xl p-6 hover:bg-purple-500 hover:bg-opacity-20 transition cursor-pointer">
                <div class="text-3xl mb-3">⚡</div>
                <h3 class="font-bold text-white mb-2">Utility Bills</h3>
                <p class="text-purple-300 text-sm">Pay electricity, water, and internet</p>
            </div>

            <div class="glass rounded-xl p-6 hover:bg-purple-500 hover:bg-opacity-20 transition cursor-pointer">
                <div class="text-3xl mb-3">🎓</div>
                <h3 class="font-bold text-white mb-2">Exam PINs</h3>
                <p class="text-purple-300 text-sm">WAEC, NECO, NABTEB credentials</p>
            </div>
        </div>
    </section>

    <!-- Why PayHub Section -->
    <section class="max-w-7xl mx-auto px-4 py-16">
        <h2 class="text-3xl font-bold text-white mb-12 text-center">Why Choose PayHub?</h2>
        
        <div class="grid md:grid-cols-2 gap-12">
            <div>
                <div class="space-y-6">
                    <div class="flex gap-4">
                        <div class="text-2xl">✓</div>
                        <div>
                            <h3 class="font-bold text-white mb-1">Instant Transactions</h3>
                            <p class="text-purple-300">Most transactions complete in seconds</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="text-2xl">✓</div>
                        <div>
                            <h3 class="font-bold text-white mb-1">Competitive Rates</h3>
                            <p class="text-purple-300">Best prices in the market with cashback</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="text-2xl">✓</div>
                        <div>
                            <h3 class="font-bold text-white mb-1">24/7 Support</h3>
                            <p class="text-purple-300">Dedicated support team always available</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="glass rounded-xl p-8">
                <h3 class="text-2xl font-bold text-white mb-6">Quick Links</h3>
                <ul class="space-y-3">
                    <li><a href="#" class="text-purple-400 hover:text-white transition flex items-center gap-2">→ API Documentation</a></li>
                    <li><a href="#" class="text-purple-400 hover:text-white transition flex items-center gap-2">→ Pricing & Commissions</a></li>
                    <li><a href="#" class="text-purple-400 hover:text-white transition flex items-center gap-2">→ Developer Portal</a></li>
                    <li><a href="#" class="text-purple-400 hover:text-white transition flex items-center gap-2">→ Status Page</a></li>
                </ul>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="max-w-7xl mx-auto px-4 py-16">
        <div class="glass rounded-2xl p-12 text-center">
            <h2 class="text-3xl font-bold text-white mb-4">Ready to Join PayHub?</h2>
            <p class="text-purple-200 mb-8 text-lg">Join millions of Nigerians who trust PayHub for their daily payments</p>
            
            <?php if (!$userType): ?>
                <a href="?page=register" class="inline-block px-8 py-4 btn-primary text-white rounded-lg hover:shadow-lg hover:shadow-purple-500/50 transition font-semibold">
                    Create Account Now
                </a>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php include __DIR__ . '/partials/footer.php'; ?>
