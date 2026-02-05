<?php
    session_start();
    include "koneksi.php";

    if(isset($_SESSION['id_user'])) {
        header("Location: index.php");
        exit();
    }

    if(isset($_POST['login'])) {
        $user = mysqli_real_escape_string($koneksi, $_POST['username']);
        $pass = mysqli_real_escape_string($koneksi, $_POST['password']);

        $query = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$user' AND password='$pass'");

        if(mysqli_num_rows($query) > 0) {
            $data = mysqli_fetch_array($query);
            $_SESSION['id_user'] = $data['id_user'];
            $_SESSION['email'] = $data['email'];
            $_SESSION['role'] = $data['role'];

            echo "<script>alert('Login Berhasil!'); window.location.href='index.php';</script>";
        } else {
            echo "<script>alert('Login Gagal!'); window.location.href='login.php';</script>";
        }
    }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Login WiFi - WI-MYU</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        body { font-family: 'Inter', sans-serif; }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #114C86; border-radius: 4px; }
        
        /* Smooth transitions */
        .transition-smooth { transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
    </style>
</head>
<body class="min-h-screen bg-gray-100">

    <div class="relative min-h-screen bg-[url('asset/halaman_sekolah.webp')] bg-cover bg-center bg-fixed">
        <!-- Overlay -->
        <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/50 to-black/70"></div>

        <!-- Navbar -->
        <nav class="relative z-20 px-4 sm:px-6 lg:px-8 py-4">
            <div class="max-w-7xl mx-auto bg-white/95 backdrop-blur-sm rounded-full px-6 py-3 shadow-xl">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-[#114C86] rounded-full flex items-center justify-center">
                            <i class="fas fa-wifi text-white text-sm"></i>
                        </div>
                        <span class="text-[#114C86] font-bold text-lg tracking-wide">WI-MYU</span>
                    </div>
                    <div class="text-xs text-gray-500 hidden sm:block">
                        WiFi Management System
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="relative z-10 px-4 sm:px-6 lg:px-8 py-8">
            <div class="max-w-7xl mx-auto">
                
                <!-- Info Banner -->
                <div class="bg-white/95 backdrop-blur-md rounded-2xl shadow-2xl p-6 sm:p-8 mb-8 transform transition-smooth hover:shadow-[0_20px_60px_-15px_rgba(17,76,134,0.3)] hover:-translate-y-1">
                    <div class="flex flex-col sm:flex-row items-center gap-4 sm:gap-6">
                        <div class="flex-shrink-0 relative">
                            <div class="absolute inset-0 bg-[#114C86]/20 rounded-full animate-pulse"></div>
                            <img src="asset/No internet connection - Empty state.gif" 
                                 alt="Info"
                                 class="relative w-16 h-16 sm:w-20 sm:h-20 object-contain rounded-full">
                        </div>
                        <div class="text-center sm:text-left">
                            <p class="text-base sm:text-lg lg:text-xl text-gray-700 leading-relaxed">
                                <span class="font-bold text-gray-900">Lunasi SPP sekarang</span> dan dapatkan 
                                <span class="font-bold text-[#114C86] bg-blue-100 px-2 py-1 rounded-lg">BONUS WiFi Sekolah GRATIS</span> 
                                selama <span class="font-bold text-gray-900">2 minggu!</span>
                            </p>
                            <p class="text-sm text-gray-500 mt-2">Belajar lebih mudah, akses lebih cepat!</p>
                        </div>
                    </div>
                </div>

                <!-- Login & Voucher Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8">
                    
                    <!-- Login Card -->
                    <div class="lg:col-span-4">
                        <div class="bg-white/95 backdrop-blur-md rounded-2xl shadow-xl p-6 sm:p-8 h-full transform transition-smooth hover:shadow-2xl hover:-translate-y-2 border border-white/20">
                            
                            <!-- Logo -->
                            <div class="flex justify-center mb-8">
                                <div class="relative group">
                                    <div class="absolute -inset-1 bg-gradient-to-r from-[#114C86] to-blue-400 rounded-full blur opacity-25 group-hover:opacity-75 transition duration-500"></div>
                                    <div class="relative w-24 h-24 sm:w-28 sm:h-28 rounded-full border-4 border-[#114C86]/10 flex items-center justify-center bg-white shadow-inner overflow-hidden group-hover:scale-105 transition-transform duration-300">
                                        <img src="asset/logo_sekolahpng.png" alt="School Logo" class="w-full h-full object-contain p-2">
                                    </div>
                                </div>
                            </div>

                            <form class="space-y-5" method="post" action="">
                                <!-- Username Input -->
                                <div class="group">
                                    <label class="block text-xs font-semibold text-gray-500 mb-2 uppercase tracking-wider">Username</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <i class="fas fa-user text-[#114C86] group-focus-within:scale-110 transition-transform"></i>
                                        </div>
                                        <input type="text" name="username" placeholder="Masukkan username" required
                                            class="w-full bg-gray-50 border border-gray-200 rounded-xl pl-12 pr-4 py-3.5 text-gray-700 placeholder-gray-400 focus:outline-none focus:border-[#114C86] focus:ring-4 focus:ring-[#114C86]/10 transition-all duration-300 hover:border-gray-300" />
                                    </div>
                                </div>

                                <!-- Password Input -->
                                <div class="group">
                                    <label class="block text-xs font-semibold text-gray-500 mb-2 uppercase tracking-wider">Password</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <i class="fas fa-lock text-[#114C86] group-focus-within:scale-110 transition-transform"></i>
                                        </div>
                                        <input type="password" name="password" placeholder="Masukkan password" required
                                            class="w-full bg-gray-50 border border-gray-200 rounded-xl pl-12 pr-4 py-3.5 text-gray-700 placeholder-gray-400 focus:outline-none focus:border-[#114C86] focus:ring-4 focus:ring-[#114C86]/10 transition-all duration-300 hover:border-gray-300" />
                                    </div>
                                </div>

                                <!-- Login Button -->
                                <button type="submit" name="login" value="login"
                                    class="w-full bg-gradient-to-r from-[#114C86] to-blue-600 text-white py-4 rounded-xl font-bold text-sm uppercase tracking-wider shadow-lg shadow-[#114C86]/30 transform transition-all duration-300 hover:scale-[1.02] hover:shadow-xl hover:shadow-[#114C86]/40 active:scale-[0.98] hover:from-[#0d3b68] hover:to-blue-700">
                                    <span class="flex items-center justify-center gap-2">
                                        <i class="fas fa-sign-in-alt"></i>
                                        Masuk Sekarang
                                    </span>
                                </button>
                            </form>

                            <div class="mt-6 pt-6 border-t border-gray-100 text-center">
                                <p class="text-xs text-gray-400">© 2026 WI-MYU System</p>
                                <p class="text-[10px] text-gray-300 mt-1">by Fahad Abdul Maliek</p>
                            </div>
                        </div>
                    </div>

                    <!-- Voucher Cards -->
                    <div class="lg:col-span-8">
                        <div class="bg-white/95 backdrop-blur-md rounded-2xl shadow-xl p-6 sm:p-8 h-full">
                            <div class="flex items-center justify-between mb-6">
                                <div>
                                    <h2 class="text-xl sm:text-2xl font-bold text-gray-800">Paket Voucher</h2>
                                    <p class="text-sm text-gray-500 mt-1">Pilih paket yang sesuai dengan kebutuhan Anda</p>
                                </div>
                                <div class="hidden sm:block">
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">
                                        <i class="fas fa-check-circle mr-1"></i> Tersedia
                                    </span>
                                </div>
                            </div>

                            <!-- Voucher Grid -->
                            <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
                                
                                <!-- Voucher 2 Jam -->
                                <div class="group relative bg-white rounded-xl border-2 border-[#114C86]/10 overflow-hidden cursor-pointer transform transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-[#114C86]/20 hover:border-[#114C86]">
                                    <div class="absolute inset-0 bg-gradient-to-br from-[#114C86]/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                                    
                                    <div class="relative bg-gradient-to-r from-[#114C86] to-blue-600 text-white py-3 px-4 flex items-center justify-between">
                                        <span class="font-bold text-sm">2 Jam</span>
                                        <i class="fas fa-wifi text-white/70 group-hover:rotate-12 transition-transform duration-300"></i>
                                    </div>
                                    
                                    <div class="p-4 text-center relative">
                                        <p class="text-3xl font-black text-[#114C86] group-hover:scale-110 transition-transform duration-300">Rp 5.000</p>
                                        <div class="w-16 h-1 bg-[#114C86]/20 mx-auto my-3 rounded-full group-hover:w-24 group-hover:bg-[#114C86] transition-all duration-500"></div>
                                        <p class="text-[10px] sm:text-xs font-bold text-red-500 uppercase tracking-wide group-hover:text-red-600">
                                            <i class="fas fa-bolt mr-1"></i>Unlimited Tanpa Batas
                                        </p>
                                        
                                        <!-- Hover CTA -->
                                        <div class="mt-3 opacity-0 group-hover:opacity-100 transform translate-y-2 group-hover:translate-y-0 transition-all duration-300">
                                            <button class="w-full bg-[#114C86] text-white text-xs py-2 rounded-lg font-semibold hover:bg-[#0d3b68] transition-colors">
                                                Pilih Paket
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Voucher 3 Jam -->
                                <div class="group relative bg-white rounded-xl border-2 border-[#114C86]/10 overflow-hidden cursor-pointer transform transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-[#114C86]/20 hover:border-[#114C86]">
                                    <div class="absolute inset-0 bg-gradient-to-br from-[#114C86]/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                                    
                                    <div class="relative bg-gradient-to-r from-[#114C86] to-blue-600 text-white py-3 px-4 flex items-center justify-between">
                                        <span class="font-bold text-sm">3 Jam</span>
                                        <i class="fas fa-wifi text-white/70 group-hover:rotate-12 transition-transform duration-300"></i>
                                    </div>
                                    
                                    <div class="p-4 text-center relative">
                                        <p class="text-3xl font-black text-[#114C86] group-hover:scale-110 transition-transform duration-300">Rp 8.000</p>
                                        <div class="w-16 h-1 bg-[#114C86]/20 mx-auto my-3 rounded-full group-hover:w-24 group-hover:bg-[#114C86] transition-all duration-500"></div>
                                        <p class="text-[10px] sm:text-xs font-bold text-red-500 uppercase tracking-wide group-hover:text-red-600">
                                            <i class="fas fa-bolt mr-1"></i>Unlimited Tanpa Batas
                                        </p>
                                        
                                        <div class="mt-3 opacity-0 group-hover:opacity-100 transform translate-y-2 group-hover:translate-y-0 transition-all duration-300">
                                            <button class="w-full bg-[#114C86] text-white text-xs py-2 rounded-lg font-semibold hover:bg-[#0d3b68] transition-colors">
                                                Pilih Paket
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Voucher 4 Jam (POPULAR) -->
                                <div class="group relative bg-white rounded-xl border-2 border-yellow-400 overflow-hidden cursor-pointer transform transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-yellow-400/30 scale-105 shadow-xl">
                                    <div class="absolute top-0 right-0 bg-yellow-400 text-yellow-900 text-[10px] font-bold px-2 py-1 rounded-bl-lg z-10">
                                        POPULAR
                                    </div>
                                    
                                    <div class="absolute inset-0 bg-gradient-to-br from-yellow-50 to-transparent opacity-50"></div>
                                    
                                    <div class="relative bg-gradient-to-r from-[#114C86] to-blue-600 text-white py-3 px-4 flex items-center justify-between">
                                        <span class="font-bold text-sm">4 Jam</span>
                                        <i class="fas fa-wifi text-white/70 group-hover:rotate-12 transition-transform duration-300"></i>
                                    </div>
                                    
                                    <div class="p-4 text-center relative">
                                        <p class="text-3xl font-black text-[#114C86] group-hover:scale-110 transition-transform duration-300">Rp 10.000</p>
                                        <div class="w-16 h-1 bg-yellow-400 mx-auto my-3 rounded-full group-hover:w-24 transition-all duration-500"></div>
                                        <p class="text-[10px] sm:text-xs font-bold text-red-500 uppercase tracking-wide group-hover:text-red-600">
                                            <i class="fas fa-bolt mr-1"></i>Unlimited Tanpa Batas
                                        </p>
                                        
                                        <div class="mt-3">
                                            <button class="w-full bg-yellow-400 text-[#114C86] text-xs py-2 rounded-lg font-bold hover:bg-yellow-300 transition-colors">
                                                Pilih Paket
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Voucher 5 Jam -->
                                <div class="group relative bg-white rounded-xl border-2 border-[#114C86]/10 overflow-hidden cursor-pointer transform transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-[#114C86]/20 hover:border-[#114C86]">
                                    <div class="absolute inset-0 bg-gradient-to-br from-[#114C86]/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                                    
                                    <div class="relative bg-gradient-to-r from-[#114C86] to-blue-600 text-white py-3 px-4 flex items-center justify-between">
                                        <span class="font-bold text-sm">5 Jam</span>
                                        <i class="fas fa-wifi text-white/70 group-hover:rotate-12 transition-transform duration-300"></i>
                                    </div>
                                    
                                    <div class="p-4 text-center relative">
                                        <p class="text-3xl font-black text-[#114C86] group-hover:scale-110 transition-transform duration-300">Rp 13.000</p>
                                        <div class="w-16 h-1 bg-[#114C86]/20 mx-auto my-3 rounded-full group-hover:w-24 group-hover:bg-[#114C86] transition-all duration-500"></div>
                                        <p class="text-[10px] sm:text-xs font-bold text-red-500 uppercase tracking-wide group-hover:text-red-600">
                                            <i class="fas fa-bolt mr-1"></i>Unlimited Tanpa Batas
                                        </p>
                                        
                                        <div class="mt-3 opacity-0 group-hover:opacity-100 transform translate-y-2 group-hover:translate-y-0 transition-all duration-300">
                                            <button class="w-full bg-[#114C86] text-white text-xs py-2 rounded-lg font-semibold hover:bg-[#0d3b68] transition-colors">
                                                Pilih Paket
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Voucher 6 Jam -->
                                <div class="group relative bg-white rounded-xl border-2 border-[#114C86]/10 overflow-hidden cursor-pointer transform transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-[#114C86]/20 hover:border-[#114C86]">
                                    <div class="absolute inset-0 bg-gradient-to-br from-[#114C86]/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                                    
                                    <div class="relative bg-gradient-to-r from-[#114C86] to-blue-600 text-white py-3 px-4 flex items-center justify-between">
                                        <span class="font-bold text-sm">6 Jam</span>
                                        <i class="fas fa-wifi text-white/70 group-hover:rotate-12 transition-transform duration-300"></i>
                                    </div>
                                    
                                    <div class="p-4 text-center relative">
                                        <p class="text-3xl font-black text-[#114C86] group-hover:scale-110 transition-transform duration-300">Rp 15.000</p>
                                        <div class="w-16 h-1 bg-[#114C86]/20 mx-auto my-3 rounded-full group-hover:w-24 group-hover:bg-[#114C86] transition-all duration-500"></div>
                                        <p class="text-[10px] sm:text-xs font-bold text-red-500 uppercase tracking-wide group-hover:text-red-600">
                                            <i class="fas fa-bolt mr-1"></i>Unlimited Tanpa Batas
                                        </p>
                                        
                                        <div class="mt-3 opacity-0 group-hover:opacity-100 transform translate-y-2 group-hover:translate-y-0 transition-all duration-300">
                                            <button class="w-full bg-[#114C86] text-white text-xs py-2 rounded-lg font-semibold hover:bg-[#0d3b68] transition-colors">
                                                Pilih Paket
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Voucher 7 Jam (BEST VALUE) -->
                                <div class="group relative bg-white rounded-xl border-2 border-green-400 overflow-hidden cursor-pointer transform transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-green-400/30">
                                    <div class="absolute top-0 right-0 bg-green-400 text-green-900 text-[10px] font-bold px-2 py-1 rounded-bl-lg z-10">
                                        BEST VALUE
                                    </div>
                                    
                                    <div class="absolute inset-0 bg-gradient-to-br from-green-50 to-transparent opacity-50"></div>
                                    
                                    <div class="relative bg-gradient-to-r from-green-500 to-emerald-600 text-white py-3 px-4 flex items-center justify-between">
                                        <span class="font-bold text-sm">7 Jam</span>
                                        <i class="fas fa-wifi text-white/70 group-hover:rotate-12 transition-transform duration-300"></i>
                                    </div>
                                    
                                    <div class="p-4 text-center relative">
                                        <p class="text-3xl font-black text-green-600 group-hover:scale-110 transition-transform duration-300">Rp 18.000</p>
                                        <div class="w-16 h-1 bg-green-400 mx-auto my-3 rounded-full group-hover:w-24 transition-all duration-500"></div>
                                        <p class="text-[10px] sm:text-xs font-bold text-red-500 uppercase tracking-wide group-hover:text-red-600">
                                            <i class="fas fa-bolt mr-1"></i>Unlimited Tanpa Batas
                                        </p>
                                        
                                        <div class="mt-3">
                                            <button class="w-full bg-green-500 text-white text-xs py-2 rounded-lg font-bold hover:bg-green-600 transition-colors">
                                                Pilih Paket
                                            </button>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="relative z-10 text-center py-6">
            <p class="text-white/60 text-xs">
                <i class="fas fa-shield-alt mr-1"></i> Secure Connection • © 2026 WI-MYU
            </p>
        </div>
    </div>

</body>
</html>