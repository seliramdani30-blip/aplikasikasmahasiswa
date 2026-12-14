<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> — Aplikasi Kas Mahasiswa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="min-h-screen antialiased selection:bg-[#2D6A4F]/15 selection:text-[#1B4332]">
    <?php
        $navSummary = app(\App\Services\CashService::class)->getSummary();
        $hour = (int) now()->format('G');
        $greeting = match (true) {
            $hour >= 5 && $hour < 11 => 'Selamat Pagi',
            $hour >= 11 && $hour < 15 => 'Selamat Siang',
            $hour >= 15 && $hour < 18 => 'Selamat Sore',
            default => 'Selamat Malam',
        };
    ?>

    <div id="app-shell" class="h-screen overflow-hidden flex bg-[#F6F5F0]">
        <!-- Mobile Backdrop -->
        <div id="sidebar-backdrop"
             class="fixed inset-0 z-30 bg-[#1E2421]/30 hidden lg:hidden transition-opacity"
             onclick="closeMobileSidebar()"></div>

        <!-- Sidebar -->
        <aside id="sidebar"
               class="fixed inset-y-0 left-0 z-40 w-64 h-full overflow-y-auto bg-[#FBFAF7] border-r border-[#E4E2DA] flex flex-col justify-between transform -translate-x-full lg:translate-x-0 lg:static lg:inset-auto transition-all duration-200 ease-out shrink-0">
            <div>
                <!-- Brand Header -->
                <div class="h-16 px-5 flex items-center justify-between border-b border-[#E4E2DA]">
                    <a href="<?php echo e(route('dashboard')); ?>" class="flex items-center gap-3 min-w-0">
                        <span class="w-9 h-9 rounded-lg bg-[#2D6A4F] text-white flex items-center justify-center shrink-0 font-bold text-sm tracking-tight">
                            KM
                        </span>
                        <div class="sidebar-label min-w-0">
                            <p class="text-sm font-bold text-[#1E2421] leading-tight truncate">Kas Mahasiswa</p>
                            <p class="text-[11px] text-[#5E6660] truncate">Bendahara Kelas</p>
                        </div>
                    </a>
                    <button type="button"
                            onclick="closeMobileSidebar()"
                            class="lg:hidden p-1.5 rounded-md text-[#5E6660] hover:bg-[#ECEAE2] hover:text-[#1E2421]"
                            aria-label="Tutup menu">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <!-- Navigation Menu -->
                <nav class="p-3 space-y-1" aria-label="Menu Utama">
                    <?php
                        $menus = [
                            [
                                'route' => 'dashboard',
                                'active' => request()->routeIs('dashboard'),
                                'label' => 'Dashboard',
                                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6h-5v6H4a1 1 0 01-1-1v-9.5z"/>',
                            ],
                            [
                                'route' => 'members.index',
                                'active' => request()->routeIs('members.*'),
                                'label' => 'Anggota & Iuran',
                                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>',
                            ],
                            [
                                'route' => 'expenses.index',
                                'active' => request()->routeIs('expenses.*'),
                                'label' => 'Pemasukan & Pengeluaran',
                                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-2m4-4H9m0 0l3-3m-3 3l3 3"/>',
                            ],
                            [
                                'route' => 'history.index',
                                'active' => request()->routeIs('history.*'),
                                'label' => 'Riwayat & Rekap',
                                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>',
                            ],
                        ];
                    ?>

                    <?php $__currentLoopData = $menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route($menu['route'])); ?>"
                           title="<?php echo e($menu['label']); ?>"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors <?php echo e($menu['active'] ? 'bg-[#2D6A4F] text-white font-semibold shadow-xs' : 'text-[#4A524D] hover:bg-[#EAE7DC] hover:text-[#1E2421]'); ?>">
                            <svg class="w-5 h-5 shrink-0 <?php echo e($menu['active'] ? 'text-white' : 'text-[#5E6660]'); ?>" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <?php echo $menu['icon']; ?>

                            </svg>
                            <span class="sidebar-label truncate"><?php echo e($menu['label']); ?></span>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </nav>
            </div>

            <!-- Sidebar Footer -->
            <div class="p-3 border-t border-[#E4E2DA] space-y-2.5">
                <div class="sidebar-label rounded-lg bg-[#E9F3ED]/70 border border-[#C6E0D0] p-3">
                    <div class="flex items-center justify-between text-[11px] uppercase tracking-wider font-semibold text-[#2D6A4F]">
                        <span>Periode Aktif</span>
                        <span class="px-1.5 py-0.5 rounded bg-white border border-[#C6E0D0] text-[#1B4332] text-[10px]">
                            Mingguan
                        </span>
                    </div>
                    <p class="mt-1 text-sm font-semibold text-[#1B4332]">
                        <?php echo e($navSummary['setting']->active_period_label); ?>

                    </p>
                    <p class="mt-0.5 text-xs text-[#3C5A4A] tabular-nums">
                        Iuran: Rp <?php echo e(number_format($navSummary['setting']->default_dues_amount, 0, ',', '.')); ?>

                    </p>
                </div>

                <form action="<?php echo e(route('logout')); ?>"
                      method="POST"
                      onsubmit="return confirm('Apakah Anda yakin ingin keluar dari aplikasi?')">
                    <?php echo csrf_field(); ?>
                    <button type="submit"
                            class="flex w-full items-center justify-center gap-2 px-3 py-2 rounded-lg border border-[#F3C6C6] bg-[#FEF2F2] text-xs font-semibold text-[#B91C1C] hover:bg-[#B91C1C] hover:text-white hover:border-[#B91C1C] transition-colors cursor-pointer"
                            title="Keluar">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span class="sidebar-label">Keluar</span>
                    </button>
                </form>

                <button type="button"
                        onclick="toggleDesktopSidebar()"
                        class="hidden lg:flex w-full items-center justify-center gap-2 px-3 py-2 rounded-lg text-xs font-medium text-[#5E6660] hover:bg-[#EFECE4] hover:text-[#1E2421] transition-colors"
                        title="Lipat / Buka Sidebar">
                    <svg id="collapse-icon" class="w-4 h-4 shrink-0 transition-transform" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
                    </svg>
                    <span class="sidebar-label">Lipat Sidebar</span>
                </button>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 min-w-0 flex flex-col h-full overflow-hidden">
            <!-- Top Bar (Diam saat konten di-scroll) -->
            <header class="h-16 shrink-0 bg-white border-b border-[#E4E2DA] px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4 z-20">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button"
                            onclick="openMobileSidebar()"
                            class="lg:hidden p-2 -ml-2 rounded-lg text-[#4A524D] hover:bg-[#F1EFE8] hover:text-[#1E2421]"
                            aria-label="Buka navigasi">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <div class="min-w-0">
                        <h1 class="text-base sm:text-lg font-bold text-[#1E2421] truncate"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></h1>
                    </div>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <div class="hidden sm:flex items-center gap-2 px-3.5 py-1.5 rounded-lg bg-[#E9F3ED] border border-[#C6E0D0]">
                        <span class="text-xs font-medium text-[#2D6A4F]">Saldo Kas:</span>
                        <span class="text-xs sm:text-sm font-bold text-[#1B4332] font-mono tabular-nums">
                            Rp <?php echo e(number_format($navSummary['balance'], 0, ',', '.')); ?>

                        </span>
                    </div>
                </div>
            </header>

            <!-- Page Body (Area Scroll) -->
            <main class="flex-1 overflow-y-auto">
                <div class="p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto space-y-6">
                <?php if(session('success')): ?>
                    <div class="rounded-xl border border-[#B7DFC8] bg-[#E9F3ED] px-4 py-3 text-sm text-[#1B4332] flex items-start justify-between gap-3" role="alert">
                        <div class="flex items-start gap-2.5">
                            <svg class="w-5 h-5 text-[#2D6A4F] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="font-medium"><?php echo e(session('success')); ?></span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-[#2D6A4F] hover:text-[#1B4332] text-xs font-semibold">Tutup</button>
                    </div>
                <?php endif; ?>

                <?php if($errors->any()): ?>
                    <div class="rounded-xl border border-[#F3C6C6] bg-[#FEF2F2] px-4 py-3 text-sm text-[#991B1B]" role="alert">
                        <div class="flex items-start gap-2.5">
                            <svg class="w-5 h-5 text-[#B91C1C] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div class="space-y-1">
                                <p class="font-semibold">Periksa kembali input Anda:</p>
                                <ul class="list-disc list-inside space-y-0.5">
                                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li><?php echo e($error); ?></li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <?php echo $__env->yieldContent('content'); ?>
                </div>
            </main>
        </div>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        const collapseIcon = document.getElementById('collapse-icon');

        function openMobileSidebar() {
            sidebar.classList.remove('-translate-x-full');
            backdrop.classList.remove('hidden');
        }

        function closeMobileSidebar() {
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.add('hidden');
        }

        function applyDesktopCollapse(collapsed) {
            const labels = document.querySelectorAll('.sidebar-label');
            if (collapsed) {
                sidebar.classList.remove('lg:w-64');
                sidebar.classList.add('lg:w-20');
                labels.forEach(el => el.classList.add('lg:hidden'));
                if (collapseIcon) collapseIcon.classList.add('rotate-180');
            } else {
                sidebar.classList.remove('lg:w-20');
                sidebar.classList.add('lg:w-64');
                labels.forEach(el => el.classList.remove('lg:hidden'));
                if (collapseIcon) collapseIcon.classList.remove('rotate-180');
            }
        }

        function toggleDesktopSidebar() {
            const isCollapsed = localStorage.getItem('km_sidebar_collapsed') === '1';
            const next = !isCollapsed;
            localStorage.setItem('km_sidebar_collapsed', next ? '1' : '0');
            applyDesktopCollapse(next);
        }

        if (localStorage.getItem('km_sidebar_collapsed') === '1') {
            applyDesktopCollapse(true);
        }

        function updateGreeting() {
            const elements = document.querySelectorAll('.js-greeting-word');
            if (!elements.length) return;
            const hour = new Date().getHours();
            let sapaan = 'Selamat Malam';
            if (hour >= 5 && hour < 11) {
                sapaan = 'Selamat Pagi';
            } else if (hour >= 11 && hour < 15) {
                sapaan = 'Selamat Siang';
            } else if (hour >= 15 && hour < 18) {
                sapaan = 'Selamat Sore';
            }
            elements.forEach(function (el) {
                el.textContent = sapaan;
            });
        }
        updateGreeting();

        function openModal(id) {
            const modal = document.getElementById(id);
            if (!modal) return;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeModal(id) {
            const modal = document.getElementById(id);
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                document.querySelectorAll('[data-modal-dialog]').forEach(function (modal) {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                });
            }
        });

        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                window.location.reload();
            }
        });
    </script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\kas_mahasiswa\resources\views/layouts/app.blade.php ENDPATH**/ ?>