<?php include 'inc/head.php'; ?>
<?php
if (!Auth::isAdmin()) {
    header('Location: /dashboard');
    exit;
}
?>
<div class="p-10 max-w-4xl mx-auto">
    <h1 class="text-3xl font-bold mb-8 text-[#4800b2]">Mobile APK Build Console</h1>

    <div class="grid md:grid-cols-2 gap-8">
        <div class="glass-card p-8 rounded-3xl">
            <h3 class="text-xl font-bold mb-4">Build New Version</h3>
            <form class="space-y-4" method="POST" action="/api/apk.php?action=build">
                <div>
                    <label class="block text-sm font-medium">Version Name</label>
                    <input type="text" name="version" class="w-full p-3 border rounded-xl" value="2.4.1-stable">
                </div>
                <div>
                    <label class="block text-sm font-medium">Build Flavor</label>
                    <select class="w-full p-3 border rounded-xl">
                        <option>Production</option>
                        <option>Staging</option>
                    </select>
                </div>
                <button type="submit" class="w-full py-4 bg-[#4800b2] text-white font-bold rounded-xl shadow-lg">
                    Start Build
                </button>
            </form>
        </div>

        <div class="bg-white p-8 rounded-3xl border border-[#cbc3d9]/30">
            <h3 class="text-xl font-bold mb-4">Active Builds</h3>
            <div class="space-y-4">
                <div class="p-4 bg-[#f6f3f2] rounded-2xl">
                    <div class="flex justify-between items-center mb-2">
                        <span class="font-bold">v2.4.0-stable</span>
                        <span class="text-xs text-green-600 font-bold uppercase">Completed</span>
                    </div>
                    <div class="w-full h-2 bg-gray-200 rounded-full overflow-hidden">
                        <div class="h-full bg-green-500" style="width: 100%"></div>
                    </div>
                </div>
                <p class="text-xs text-[#494456]">Previous builds available for download in the archive.</p>
            </div>
        </div>
    </div>
</div>
<?php include 'inc/footer.php'; ?>
