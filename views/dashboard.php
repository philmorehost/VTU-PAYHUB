<?php include 'inc/head.php'; ?>
<?php
$user = Auth::getUser();
?>
<div class="flex min-h-screen bg-[#fcf9f8]">
    <!-- Sidebar Partial could go here -->
    <main class="flex-1 p-6 lg:p-10">
        <div class="max-w-5xl mx-auto space-y-8">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold">Welcome back, <?php echo htmlspecialchars($user['full_name']); ?>!</h1>
                    <p class="text-[#494456]">Manage your payments and rewards.</p>
                </div>
                <div class="w-12 h-12 rounded-full bg-[#ebe7e7] flex items-center justify-center">
                    <span class="material-symbols-outlined text-[#4800b2]">person</span>
                </div>
            </div>

            <div class="grid md:grid-cols-3 gap-6">
                <div class="md:col-span-2 bg-[#4800b2] rounded-3xl p-8 text-white shadow-xl relative overflow-hidden">
                    <div class="relative z-10">
                        <p class="text-sm opacity-80 mb-2">Total Wallet Balance</p>
                        <h2 class="text-4xl font-bold font-mono mb-8">₦<?php echo number_format($user['wallet_balance'], 2); ?></h2>
                        <div class="flex gap-4">
                            <button class="bg-white/20 hover:bg-white/30 px-6 py-2 rounded-full font-bold transition">Add Money</button>
                            <button class="bg-white/20 hover:bg-white/30 px-6 py-2 rounded-full font-bold transition">Transfer</button>
                        </div>
                    </div>
                    <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-white/10 rounded-full blur-3xl"></div>
                </div>
                <div class="bg-white rounded-3xl p-8 border border-[#cbc3d9]/30 shadow-sm">
                    <h3 class="font-bold mb-4">Quick Actions</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <button class="flex flex-col items-center gap-2">
                            <div class="w-12 h-12 rounded-2xl bg-[#4800b2]/5 text-[#4800b2] flex items-center justify-center">
                                <span class="material-symbols-outlined">smartphone</span>
                            </div>
                            <span class="text-xs font-bold">Airtime</span>
                        </button>
                        <button class="flex flex-col items-center gap-2">
                            <div class="w-12 h-12 rounded-2xl bg-[#b80049]/5 text-[#b80049] flex items-center justify-center">
                                <span class="material-symbols-outlined">signal_cellular_alt</span>
                            </div>
                            <span class="text-xs font-bold">Data</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Recent Transactions -->
            <div class="bg-white rounded-3xl p-6 border border-[#cbc3d9]/30 shadow-sm">
                <h3 class="font-bold mb-6">Recent Transactions</h3>
                <div class="space-y-4">
                    <!-- This would be a loop over transactions from DB -->
                    <p class="text-center text-[#494456] py-10">No recent transactions yet.</p>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- AI Chat FAB -->
<div class="fixed bottom-8 right-8">
    <button id="ai-chat-toggle" class="w-16 h-16 bg-[#6200ee] text-white rounded-full shadow-2xl flex items-center justify-center hover:scale-110 transition-transform">
        <span class="material-symbols-outlined text-3xl">smart_toy</span>
    </button>
</div>

<?php include 'inc/footer.php'; ?>
