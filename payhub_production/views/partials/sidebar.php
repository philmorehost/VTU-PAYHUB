    <!-- Sidebar (for admin & dashboard views) -->
    <aside class="w-64 glass border-r border-purple-500 border-opacity-20 p-6 hidden md:block">
        <div class="mb-8">
            <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-purple-400 to-pink-400 flex items-center justify-center mb-3">
                <span class="text-white font-bold text-lg">P</span>
            </div>
            <h2 class="text-lg font-bold text-white">PayHub</h2>
            <p class="text-purple-300 text-xs">VTU & Bill Payments</p>
        </div>

        <nav class="space-y-2">
            <?php if ($userType === 'super_admin' || $userType === 'admin'): ?>
                <a href="/admin/dashboard" class="block px-4 py-2 rounded-lg hover:bg-purple-500 hover:bg-opacity-20 text-purple-100 transition">📊 Dashboard</a>
                <a href="/admin/users" class="block px-4 py-2 rounded-lg hover:bg-purple-500 hover:bg-opacity-20 text-purple-100 transition">👥 Users</a>
                <a href="/admin/transactions" class="block px-4 py-2 rounded-lg hover:bg-purple-500 hover:bg-opacity-20 text-purple-100 transition">💳 Transactions</a>
                <a href="/admin/routing" class="block px-4 py-2 rounded-lg hover:bg-purple-500 hover:bg-opacity-20 text-purple-100 transition">🔄 Service Routing</a>
                <a href="/admin/settings" class="block px-4 py-2 rounded-lg hover:bg-purple-500 hover:bg-opacity-20 text-purple-100 transition">⚙️ Settings</a>
            <?php else: ?>
                <a href="/dashboard" class="block px-4 py-2 rounded-lg hover:bg-purple-500 hover:bg-opacity-20 text-purple-100 transition">🏠 Home</a>
                <a href="/wallet" class="block px-4 py-2 rounded-lg hover:bg-purple-500 hover:bg-opacity-20 text-purple-100 transition">💰 Wallet</a>
                <a href="/transactions" class="block px-4 py-2 rounded-lg hover:bg-purple-500 hover:bg-opacity-20 text-purple-100 transition">📱 Services</a>
                <a href="/profile" class="block px-4 py-2 rounded-lg hover:bg-purple-500 hover:bg-opacity-20 text-purple-100 transition">👤 Profile</a>
            <?php endif; ?>
        </nav>

        <div class="border-t border-purple-500 border-opacity-20 mt-8 pt-8">
            <div class="glass rounded-lg p-4">
                <p class="text-purple-300 text-xs mb-2">Need Help?</p>
                <a href="#" class="text-purple-400 hover:text-white text-sm transition">Contact Support →</a>
            </div>
        </div>
    </aside>
