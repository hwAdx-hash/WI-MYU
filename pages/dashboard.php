<?php
include __DIR__ . "/../koneksi.php";

$id_user = $_SESSION['id_user'];

$query = mysqli_query($koneksi, "SELECT free_start, free_end FROM wifi_access WHERE id_user = $id_user ORDER BY id_access DESC LIMIT 1");

$wifi = mysqli_fetch_assoc($query);
$today = date('Y-m-d');
$status = 'none';

if ($wifi) {
    $status = ($today <= $wifi['free_end']) ? 'active' : 'expired';
}
?>

<!-- Container Utama dengan max-width agar tidak terlalu lebar di desktop besar -->
<section class="w-full max-w-4xl mx-auto mb-6">

    <?php if ($status == 'active'): ?>
        <!-- CARD STATUS AKTIF -->
        <div class="group bg-white border border-gray-200 rounded-2xl mb-6 shadow-lg hover:shadow-green-200/50 hover:shadow-2xl hover:-translate-y-1 transition-all duration-300 overflow-hidden">
            
            <!-- Header -->
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h2 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                    <span class="w-2 h-6 bg-green-500 rounded-full"></span>
                    Dashboard Pengguna
                </h2>
                <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-full border border-green-200">
                    AKTIF
                </span>
            </div>

            <!-- Content -->
            <div class="p-6 md:p-8 text-center">
                <!-- Icon dengan animasi pulse ringan -->
                <div class="text-6xl md:text-7xl mb-4 transform group-hover:scale-110 transition-transform duration-300">
                    🎉
                </div>
                
                <h3 class="text-2xl md:text-3xl font-extrabold text-gray-800 mb-2">
                    WiFi Gratis Aktif!
                </h3>
                
                <div class="inline-block bg-green-50 border border-green-200 rounded-xl px-6 py-3 mt-2 mb-6">
                    <p class="text-sm text-green-600 font-medium mb-1">Masa aktif hingga</p>
                    <p class="text-xl md:text-2xl font-bold text-green-700">
                        <?= date('d M Y', strtotime($wifi['free_end'])) ?>
                    </p>
                </div>

                <!-- Info Box -->
                <div class="bg-blue-50 border border-blue-100 rounded-lg p-3 flex items-center justify-center gap-2 text-blue-800">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="text-sm font-semibold">Jam operasional: 06.00 – 22.00 WIB</span>
                </div>
            </div>
        </div>

    <?php elseif ($status == 'expired'): ?>
        <!-- CARD STATUS EXPIRED -->
        <div class="group bg-white border border-gray-200 rounded-2xl mb-6 shadow-lg hover:shadow-yellow-200/50 hover:shadow-2xl hover:-translate-y-1 transition-all duration-300 overflow-hidden">
            
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h2 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                    <span class="w-2 h-6 bg-yellow-500 rounded-full"></span>
                    Dashboard Pengguna
                </h2>
                <span class="px-3 py-1 bg-yellow-100 text-yellow-700 text-xs font-bold rounded-full border border-yellow-200">
                    HABIS
                </span>
            </div>

            <div class="p-6 md:p-8 text-center">
                <div class="text-6xl md:text-7xl mb-4 transform group-hover:scale-110 transition-transform duration-300">
                    ⏳
                </div>
                
                <h3 class="text-2xl md:text-3xl font-extrabold text-gray-800 mb-2">
                    Masa Aktif Berakhir
                </h3>
                
                <p class="text-gray-500 mb-6 max-w-md mx-auto">
                    Periode gratis 2 minggu Anda telah selesai. Silakan lakukan pembayaran SPP untuk mengaktifkan kembali akses WiFi.
                </p>

                <button class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-3 px-8 rounded-xl shadow-lg shadow-yellow-500/30 hover:shadow-yellow-500/50 transition-all duration-300 transform hover:-translate-y-0.5">
                    Bayar SPP Sekarang
                </button>
            </div>
        </div>

    <?php else: ?>
        <!-- CARD STATUS TIDAK AKTIF / NONE -->
        <div class="group bg-white border border-gray-200 rounded-2xl mb-6 shadow-lg hover:shadow-red-200/50 hover:shadow-2xl hover:-translate-y-1 transition-all duration-300 overflow-hidden">
            
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h2 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                    <span class="w-2 h-6 bg-red-500 rounded-full"></span>
                    Dashboard Pengguna
                </h2>
                <span class="px-3 py-1 bg-red-100 text-red-700 text-xs font-bold rounded-full border border-red-200">
                    NONAKTIF
                </span>
            </div>

            <div class="p-6 md:p-8 text-center">
                <div class="text-6xl md:text-7xl mb-4 transform group-hover:scale-110 transition-transform duration-300">
                    🔒
                </div>
                
                <h3 class="text-2xl md:text-3xl font-extrabold text-gray-800 mb-2">
                    Akses WiFi Terkunci
                </h3>
                
                <p class="text-gray-500 mb-6 max-w-md mx-auto">
                    Anda belum memiliki akses WiFi gratis. Lakukan pembayaran SPP pertama Anda untuk mendapatkan bonus WiFi 2 minggu.
                </p>

                <button class="bg-red-500 hover:bg-red-600 text-white font-bold py-3 px-8 rounded-xl shadow-lg shadow-red-500/30 hover:shadow-red-500/50 transition-all duration-300 transform hover:-translate-y-0.5 flex items-center justify-center gap-2 mx-auto">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    Bayar SPP & Aktifkan
                </button>
            </div>
        </div>
    <?php endif; ?>

</section>