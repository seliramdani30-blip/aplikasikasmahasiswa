<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Aplikasi Kas Mahasiswa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="min-h-screen bg-[#F6F5F0] text-[#1E2421] flex items-center justify-center p-4 antialiased selection:bg-[#2D6A4F]/15 selection:text-[#1B4332]">
    <div class="w-full max-w-md space-y-6">
        <!-- Brand Header -->
        <div class="text-center space-y-2">
            <div class="inline-flex w-12 h-12 rounded-xl bg-[#2D6A4F] text-white items-center justify-center font-bold text-lg tracking-tight shadow-xs">
                KM
            </div>
            <h1 class="text-2xl font-bold text-[#1E2421] tracking-tight">Aplikasi Kas Mahasiswa</h1>
            <p class="text-sm text-[#5E6660]">Silakan masuk untuk bagian admin dalam mengelola kas dan iuran mahasiswa.</p>
        </div>

        <!-- Card Login -->
        <div class="bg-white rounded-2xl border border-[#E4E2DA] border-t-4 border-t-[#2D6A4F] p-6 sm:p-7 shadow-xs space-y-5">
            <?php if(session('success')): ?>
                <div class="rounded-lg border border-[#B7DFC8] bg-[#E9F3ED] px-3.5 py-2.5 text-xs font-medium text-[#1B4332]" role="alert">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="rounded-lg border border-[#F3C6C6] bg-[#FEF2F2] px-3.5 py-3 text-xs text-[#991B1B] flex items-start gap-2.5" role="alert">
                    <svg class="w-4 h-4 text-[#B91C1C] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div class="space-y-0.5">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <p class="font-semibold"><?php echo e($error); ?></p>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            <?php endif; ?>

            <form action="<?php echo e(route('login.submit')); ?>" method="POST" class="space-y-4">
                <?php echo csrf_field(); ?>

                <div>
                    <label for="username" class="block text-xs font-semibold text-[#4A524D] mb-1.5">Username</label>
                    <input id="username"
                           type="text"
                           name="username"
                           value="<?php echo e(old('username')); ?>"
                           placeholder="Masukkan username"
                           autocomplete="username"
                           required
                           autofocus
                           class="w-full rounded-lg border border-[#D7D4CA] bg-[#FBFAF7] px-3.5 py-2.5 text-sm text-[#1E2421] focus:outline-none focus:border-[#2D6A4F] focus:ring-2 focus:ring-[#2D6A4F]/15">
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-[#4A524D] mb-1.5">Password</label>
                    <input id="password"
                           type="password"
                           name="password"
                           placeholder="Masukkan password"
                           autocomplete="current-password"
                           required
                           class="w-full rounded-lg border border-[#D7D4CA] bg-[#FBFAF7] px-3.5 py-2.5 text-sm text-[#1E2421] focus:outline-none focus:border-[#2D6A4F] focus:ring-2 focus:ring-[#2D6A4F]/15">
                </div>

                <button type="submit"
                        class="w-full rounded-lg bg-[#2D6A4F] hover:bg-[#1B4332] text-white text-sm font-semibold py-2.5 px-4 transition-colors cursor-pointer">
                    Masuk ke Dashboard
                </button>
            </form>
        </div>

        <p class="text-center text-xs text-[#6A736D]">
            Kas Mahasiswa &bull; Akses Khusus Bendahara Kelas
        </p>
    </div>

    <script>
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                window.location.reload();
            }
        });
    </script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\kas_mahasiswa\resources\views/auth/login.blade.php ENDPATH**/ ?>