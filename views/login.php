<?php include 'inc/head.php'; ?>
<div class="min-h-screen flex items-center justify-center p-4 bg-mesh">
    <div class="w-full max-w-md glass-card p-8 md:p-10 rounded-xl space-y-8">
        <div class="flex flex-col items-center space-y-2">
            <div class="flex items-center space-x-2">
                <div class="w-10 h-10 bg-[#6200ee] rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-white">bolt</span>
                </div>
                <span class="text-2xl font-bold text-[#4800b2] tracking-tight">PayHub</span>
            </div>
            <h2 class="text-2xl font-bold text-[#1c1b1b] mt-4">Welcome back</h2>
            <p class="text-sm text-[#494456]">Enter your credentials to access your account</p>
        </div>

        <?php if (isset($login_error)): ?>
            <div class="bg-red-50 text-red-600 p-3 rounded-lg text-sm text-center"><?php echo $login_error; ?></div>
        <?php endif; ?>

        <form class="space-y-6" method="POST" action="/login">
            <div class="space-y-2">
                <label class="text-sm font-medium text-[#494456]" for="email">Email Address</label>
                <div class="relative group">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-[#7a7488]">mail</span>
                    <input class="w-full pl-12 pr-4 py-4 bg-white border border-[#cbc3d9] rounded-lg focus:ring-2 focus:ring-[#4800b2] outline-none" name="email" id="email" placeholder="name@company.com" required type="email"/>
                </div>
            </div>
            <div class="space-y-2">
                <div class="flex justify-between items-center">
                    <label class="text-sm font-medium text-[#494456]" for="password">Password</label>
                    <a class="text-sm font-semibold text-[#4800b2] hover:underline" href="#">Forgot?</a>
                </div>
                <div class="relative group">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-[#7a7488]">lock</span>
                    <input class="w-full pl-12 pr-4 py-4 bg-white border border-[#cbc3d9] rounded-lg focus:ring-2 focus:ring-[#4800b2] outline-none" name="password" id="password" placeholder="••••••••" required type="password"/>
                </div>
            </div>
            <button type="submit" class="w-full py-4 bg-[#6200ee] text-white font-bold rounded-lg shadow-lg hover:opacity-90 transition-all">
                Login to Dashboard
            </button>
        </form>
        <div class="text-center pt-2">
            <p class="text-sm text-[#494456]">
                Don't have an account?
                <a class="text-[#b80049] font-bold hover:underline" href="/register">Create one</a>
            </p>
        </div>
    </div>
</div>
<?php include 'inc/footer.php'; ?>
