<?php
    session_start();
    include "koneksi.php";
    require_once "role.php";

    if(!isset($_SESSION['id_user'])){
        header("Location: login.php");
        exit();
    }
    $page = isset($_GET['page']) ? $_GET['page'] : 'dashboard'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - WiFi Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #3b82f6; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #2563eb; }
        
        /* Smooth transitions */
        .nav-item { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        
        /* Active state indicator */
        .nav-active { position: relative; }
        .nav-active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 24px;
            background: linear-gradient(to bottom, #3b82f6, #8b5cf6);
            border-radius: 0 4px 4px 0;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased">

    <?php if($_SESSION['role'] == 'siswa') {?>
    
    <!-- Mobile Menu Button -->
    <button id="mobile-menu-btn" type="button" 
        class="fixed top-4 left-4 z-50 p-2.5 rounded-xl bg-white shadow-lg border border-gray-100 text-gray-600 hover:text-blue-600 hover:shadow-xl hover:scale-105 transition-all duration-300 lg:hidden">
        <span class="sr-only">Open sidebar</span>
        <svg id="menu-icon" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
        <svg id="close-icon" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
    </button>

    <!-- Overlay for mobile -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-30 hidden lg:hidden transition-opacity duration-300 opacity-0"></div>

    <!-- Sidebar -->
    <aside id="sidebar" class="fixed top-0 left-0 z-40 w-72 h-full bg-white shadow-2xl transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-out border-r border-gray-100">
        
        <!-- Logo Area -->
        <div class="h-20 flex items-center px-6 border-b border-gray-100 bg-gradient-to-r from-white to-gray-50">
            <div class="flex items-center gap-3 group cursor-pointer">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg group-hover:shadow-blue-500/30 group-hover:scale-110 transition-all duration-300">
                    <i class="fas fa-wifi text-white text-lg"></i>
                </div>
                <div>
                    <h1 class="font-bold text-lg text-gray-800 tracking-tight">WI-MYU</h1>
                    <p class="text-[10px] text-gray-500 uppercase tracking-wider">Student Portal</p>
                </div>
            </div>
        </div>

        <!-- User Info -->
        <div class="px-6 py-4 border-b border-gray-100">
            <div class="flex items-center gap-3 p-3 bg-gradient-to-r from-blue-50 to-purple-50 rounded-xl border border-blue-100/50">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-purple-500 rounded-full flex items-center justify-center text-white font-semibold shadow-md">
                    <?php echo substr($_SESSION['email'] ?? 'S', 0, 1); ?>
                </div>
                <div class="overflow-hidden">
                    <p class="text-sm font-semibold text-gray-800 truncate"><?php echo $_SESSION['email'] ?? 'Siswa'; ?></p>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-green-100 text-green-700">
                        <span class="w-1.5 h-1.5 bg-green-500 rounded-full mr-1.5 animate-pulse"></span>
                        Online
                    </span>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <div class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
            
            <!-- Dashboard -->
            <a href="index.php?page=dashboard" 
                class="nav-item flex items-center gap-3 px-4 py-3.5 rounded-xl text-sm font-medium group <?php echo $page == 'dashboard' ? 'nav-active bg-gradient-to-r from-blue-50 to-transparent text-blue-600' : 'text-gray-600 hover:bg-gray-50 hover:text-blue-600'; ?>">
                <div class="w-9 h-9 rounded-lg <?php echo $page == 'dashboard' ? 'bg-blue-500 text-white' : 'bg-gray-100 text-gray-500 group-hover:bg-blue-500 group-hover:text-white'; ?> flex items-center justify-center transition-all duration-300 shadow-sm group-hover:shadow-md group-hover:scale-110">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                </div>
                <span class="flex-1">Dashboard</span>
                <?php if($page == 'dashboard') { ?>
                    <span class="w-2 h-2 bg-blue-500 rounded-full"></span>
                <?php } ?>
            </a>

            <!-- Cara Pakai -->
            <a href="index.php?page=cara_pakai" 
                class="nav-item flex items-center gap-3 px-4 py-3.5 rounded-xl text-sm font-medium group <?php echo $page == 'cara_pakai' ? 'nav-active bg-gradient-to-r from-blue-50 to-transparent text-blue-600' : 'text-gray-600 hover:bg-gray-50 hover:text-blue-600'; ?>">
                <div class="w-9 h-9 rounded-lg <?php echo $page == 'cara_pakai' ? 'bg-purple-500 text-white' : 'bg-gray-100 text-gray-500 group-hover:bg-purple-500 group-hover:text-white'; ?> flex items-center justify-center transition-all duration-300 shadow-sm group-hover:shadow-md group-hover:scale-110">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                    </svg>
                </div>
                <span class="flex-1">Cara Pakai</span>
            </a>

            <!-- Voucher -->
            <a href="index.php?page=voucher" 
                class="nav-item flex items-center gap-3 px-4 py-3.5 rounded-xl text-sm font-medium group <?php echo $page == 'voucher' ? 'nav-active bg-gradient-to-r from-blue-50 to-transparent text-blue-600' : 'text-gray-600 hover:bg-gray-50 hover:text-blue-600'; ?>">
                <div class="w-9 h-9 rounded-lg <?php echo $page == 'voucher' ? 'bg-amber-500 text-white' : 'bg-gray-100 text-gray-500 group-hover:bg-amber-500 group-hover:text-white'; ?> flex items-center justify-center transition-all duration-300 shadow-sm group-hover:shadow-md group-hover:scale-110">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                    </svg>
                </div>
                <span class="flex-1">Voucher</span>
                <span class="px-2 py-0.5 text-[10px] font-bold bg-amber-100 text-amber-700 rounded-full">New</span>
            </a>

            <div class="pt-4 mt-4 border-t border-gray-100">
                <p class="px-4 text-[10px] font-semibold text-gray-400 uppercase tracking-wider mb-2">System</p>
                
                <!-- Logout -->
                <a href="logout.php" 
                    class="nav-item flex items-center gap-3 px-4 py-3.5 rounded-xl text-sm font-medium text-red-600 hover:bg-red-50 group">
                    <div class="w-9 h-9 rounded-lg bg-red-100 text-red-500 group-hover:bg-red-500 group-hover:text-white flex items-center justify-center transition-all duration-300 shadow-sm group-hover:shadow-md group-hover:scale-110">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </div>
                    <span class="flex-1">Keluar</span>
                </a>
            </div>
        </div>

        <!-- Footer -->
        <div class="p-4 border-t border-gray-100 bg-gray-50/50">
            <div class="flex items-center justify-between text-[10px] text-gray-400">
                <span>v2.0.1</span>
                <span>© 2026</span>
            </div>
        </div>
    </aside>
    <?php } ?>

    <!-- Main Content -->
    <main class="min-h-screen transition-all duration-300 <?php echo ($_SESSION['role'] == 'siswa') ? 'lg:ml-72' : ''; ?>">
        
        <!-- Top Bar -->
        <div class="sticky top-0 z-20 bg-white/80 backdrop-blur-md border-b border-gray-200 px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-bold text-gray-800 capitalize"><?php echo str_replace('_', ' ', $page); ?></h2>
                    <p class="text-xs text-gray-500 mt-0.5">Selamat datang kembali!</p>
                </div>
                <div class="flex items-center gap-3">
                    <button class="p-2 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-all duration-200 relative">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full"></span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Page Content -->
        <div class="p-4 sm:p-6 lg:p-8">
            <div class="max-w-7xl mx-auto">
                <?php
                    if($page == 'dashboard'){
                        cekAkses(['admin', 'siswa']);
                        include "pages/dashboard.php";
                    } elseif($page == 'cara_pakai') {
                        cekAkses(['admin', 'siswa']);
                        include "pages/cara_pakai.php";
                    } elseif($page == 'voucher') {
                        cekAkses(['admin', 'siswa']);
                        include "pages/paket.php";
                    }
                ?>
            </div>
        </div>
    </main>

    <script>
        // Mobile menu toggle
        const mobileBtn = document.getElementById('mobile-menu-btn');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        const menuIcon = document.getElementById('menu-icon');
        const closeIcon = document.getElementById('close-icon');
        let isOpen = false;

        function toggleMenu() {
            isOpen = !isOpen;
            if(isOpen) {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
                setTimeout(() => overlay.classList.remove('opacity-0'), 10);
                menuIcon.classList.add('hidden');
                closeIcon.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('opacity-0');
                setTimeout(() => overlay.classList.add('hidden'), 300);
                menuIcon.classList.remove('hidden');
                closeIcon.classList.add('hidden');
            }
        }

        mobileBtn.addEventListener('click', toggleMenu);
        overlay.addEventListener('click', toggleMenu);

        // Close sidebar when clicking on a link (mobile)
        document.querySelectorAll('#sidebar a').forEach(link => {
            link.addEventListener('click', () => {
                if(window.innerWidth < 1024) toggleMenu();
            });
        });
    </script>
</body>
</html>