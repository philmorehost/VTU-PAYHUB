<header class="fixed top-0 w-full z-50 bg-white/80 backdrop-blur-xl border-b border-[#cbc3d9]/30 shadow-sm">
    <nav class="flex justify-between items-center px-6 h-16 w-full max-w-7xl mx-auto">
        <a href="/" class="text-2xl font-bold text-[#4800b2]">PayHub</a>
        <div class="hidden md:flex items-center space-x-8">
            <a class="text-[#4800b2] font-bold" href="#">Personal</a>
            <a class="text-[#494456] hover:bg-[#ebe7e7] px-3 py-2 rounded-lg" href="#">Business</a>
            <a class="text-[#494456] hover:bg-[#ebe7e7] px-3 py-2 rounded-lg" href="#">Developer</a>
        </div>
        <div class="flex items-center gap-4">
            <?php if (Auth::isLoggedIn()): ?>
                <a class="px-6 py-2 bg-[#6200ee] text-white rounded-full font-semibold shadow-md" href="/dashboard">Dashboard</a>
            <?php else: ?>
                <a class="hidden sm:block px-6 py-2 rounded-full font-semibold text-[#4800b2] hover:bg-[#4800b2]/5" href="/login">Sign In</a>
                <a class="px-6 py-2 bg-[#6200ee] text-white rounded-full font-semibold shadow-md" href="/register">Get Started</a>
            <?php endif; ?>
        </div>
    </nav>
</header>
<main class="pt-16">
