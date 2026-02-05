<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paket Voucher WiFi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; }
        
        /* Custom Shimmer Effect for Best Deal Badge */
        .shimmer {
            background: linear-gradient(90deg, #ef4444 25%, #f87171 50%, #ef4444 75%);
            background-size: 200% 100%;
            animation: shimmer 2s infinite linear;
        }
        @keyframes shimmer {
            0% { background-position: 100% 0; }
            100% { background-position: -100% 0; }
        }
    </style>
</head>
<body class="p-4 md:p-8">

    <!-- SECTION 1: SPECIAL UNTUK ANDA -->
    <section class="w-full bg-white rounded-2xl p-6 md:p-8 shadow-lg border border-gray-100">
        
        <div class="mb-8 md:mb-12 text-center md:text-left">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800 inline-block relative">
                Special Untuk 
                <span class="bg-gradient-to-r from-blue-600 to-cyan-500 bg-clip-text text-transparent">Anda</span>
                <div class="hidden md:block absolute -bottom-2 left-0 w-1/2 h-1 bg-blue-100 rounded-full"></div>
            </h2>
        </div>

        <!-- Grid: 2 cols mobile, 3 cols tablet, 6 cols desktop (auto wrap) -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 md:gap-6 place-items-stretch">

            <!-- CARD COMPONENT -->
            <div class="group relative flex flex-col bg-white border-2 border-gray-100 rounded-xl p-4 text-center shadow-sm hover:shadow-2xl hover:border-blue-400 hover:-translate-y-2 transition-all duration-300 ease-out overflow-hidden">
                <!-- Badge -->
                <div class="absolute -top-3 left-1/2 -translate-x-1/2 shimmer text-white text-[10px] md:text-xs px-3 py-1 rounded-full font-bold shadow-md z-10">
                    Best Deal
                </div>
                
                <!-- Header -->
                <div class="mt-3 bg-blue-50 text-[#114C86] text-xs md:text-sm py-2 rounded-lg font-bold mb-3 border border-blue-100 group-hover:bg-[#114C86] group-hover:text-white transition-colors">
                    2 Jam
                </div>
                
                <!-- Price -->
                <div class="flex-grow flex flex-col justify-center items-center py-2">
                    <span class="text-xs text-gray-400 font-medium mb-1">Mulai dari</span>
                    <p class="text-2xl md:text-3xl font-extrabold text-gray-800 tracking-tight">
                        Rp 5.000
                    </p>
                </div>

                <!-- Divider -->
                <div class="h-px w-2/3 bg-gray-200 mx-auto my-3 group-hover:bg-blue-200 transition-colors"></div>

                <!-- Feature -->
                <p class="text-xs font-semibold text-red-500 mb-4">
                    Unlimited Kuota
                </p>

                <!-- Button -->
                <button class="w-full mt-auto bg-[#114C86] text-white text-xs font-bold py-2.5 rounded-lg hover:bg-blue-700 hover:shadow-lg active:scale-95 transition-all duration-200">
                    Beli Sekarang
                </button>
            </div>

            <!-- Duplicate this card block for other items -->
            <div class="group relative flex flex-col bg-white border-2 border-gray-100 rounded-xl p-4 text-center shadow-sm hover:shadow-2xl hover:border-blue-400 hover:-translate-y-2 transition-all duration-300 ease-out overflow-hidden">
                <div class="absolute -top-3 left-1/2 -translate-x-1/2 shimmer text-white text-[10px] md:text-xs px-3 py-1 rounded-full font-bold shadow-md z-10">
                    Best Deal
                </div>
                <div class="mt-3 bg-blue-50 text-[#114C86] text-xs md:text-sm py-2 rounded-lg font-bold mb-3 border border-blue-100 group-hover:bg-[#114C86] group-hover:text-white transition-colors">
                    3 Jam
                </div>
                <div class="flex-grow flex flex-col justify-center items-center py-2">
                    <span class="text-xs text-gray-400 font-medium mb-1">Mulai dari</span>
                    <p class="text-2xl md:text-3xl font-extrabold text-gray-800 tracking-tight">Rp 8.000</p>
                </div>
                <div class="h-px w-2/3 bg-gray-200 mx-auto my-3 group-hover:bg-blue-200 transition-colors"></div>
                <p class="text-xs font-semibold text-red-500 mb-4">Unlimited Kuota</p>
                <button class="w-full mt-auto bg-[#114C86] text-white text-xs font-bold py-2.5 rounded-lg hover:bg-blue-700 hover:shadow-lg active:scale-95 transition-all duration-200">Beli Sekarang</button>
            </div>

            <div class="group relative flex flex-col bg-white border-2 border-gray-100 rounded-xl p-4 text-center shadow-sm hover:shadow-2xl hover:border-blue-400 hover:-translate-y-2 transition-all duration-300 ease-out overflow-hidden">
                <div class="absolute -top-3 left-1/2 -translate-x-1/2 shimmer text-white text-[10px] md:text-xs px-3 py-1 rounded-full font-bold shadow-md z-10">
                    Best Deal
                </div>
                <div class="mt-3 bg-blue-50 text-[#114C86] text-xs md:text-sm py-2 rounded-lg font-bold mb-3 border border-blue-100 group-hover:bg-[#114C86] group-hover:text-white transition-colors">
                    4 Jam
                </div>
                <div class="flex-grow flex flex-col justify-center items-center py-2">
                    <span class="text-xs text-gray-400 font-medium mb-1">Mulai dari</span>
                    <p class="text-2xl md:text-3xl font-extrabold text-gray-800 tracking-tight">Rp 10.000</p>
                </div>
                <div class="h-px w-2/3 bg-gray-200 mx-auto my-3 group-hover:bg-blue-200 transition-colors"></div>
                <p class="text-xs font-semibold text-red-500 mb-4">Unlimited Kuota</p>
                <button class="w-full mt-auto bg-[#114C86] text-white text-xs font-bold py-2.5 rounded-lg hover:bg-blue-700 hover:shadow-lg active:scale-95 transition-all duration-200">Beli Sekarang</button>
            </div>

            <div class="group relative flex flex-col bg-white border-2 border-gray-100 rounded-xl p-4 text-center shadow-sm hover:shadow-2xl hover:border-blue-400 hover:-translate-y-2 transition-all duration-300 ease-out overflow-hidden">
                <div class="absolute -top-3 left-1/2 -translate-x-1/2 shimmer text-white text-[10px] md:text-xs px-3 py-1 rounded-full font-bold shadow-md z-10">
                    Best Deal
                </div>
                <div class="mt-3 bg-blue-50 text-[#114C86] text-xs md:text-sm py-2 rounded-lg font-bold mb-3 border border-blue-100 group-hover:bg-[#114C86] group-hover:text-white transition-colors">
                    6 Jam
                </div>
                <div class="flex-grow flex flex-col justify-center items-center py-2">
                    <span class="text-xs text-gray-400 font-medium mb-1">Mulai dari</span>
                    <p class="text-2xl md:text-3xl font-extrabold text-gray-800 tracking-tight">Rp 13.000</p>
                </div>
                <div class="h-px w-2/3 bg-gray-200 mx-auto my-3 group-hover:bg-blue-200 transition-colors"></div>
                <p class="text-xs font-semibold text-red-500 mb-4">Unlimited Kuota</p>
                <button class="w-full mt-auto bg-[#114C86] text-white text-xs font-bold py-2.5 rounded-lg hover:bg-blue-700 hover:shadow-lg active:scale-95 transition-all duration-200">Beli Sekarang</button>
            </div>

            <div class="group relative flex flex-col bg-white border-2 border-gray-100 rounded-xl p-4 text-center shadow-sm hover:shadow-2xl hover:border-blue-400 hover:-translate-y-2 transition-all duration-300 ease-out overflow-hidden">
                <div class="absolute -top-3 left-1/2 -translate-x-1/2 shimmer text-white text-[10px] md:text-xs px-3 py-1 rounded-full font-bold shadow-md z-10">
                    Best Deal
                </div>
                <div class="mt-3 bg-blue-50 text-[#114C86] text-xs md:text-sm py-2 rounded-lg font-bold mb-3 border border-blue-100 group-hover:bg-[#114C86] group-hover:text-white transition-colors">
                    7 Jam
                </div>
                <div class="flex-grow flex flex-col justify-center items-center py-2">
                    <span class="text-xs text-gray-400 font-medium mb-1">Mulai dari</span>
                    <p class="text-2xl md:text-3xl font-extrabold text-gray-800 tracking-tight">Rp 15.000</p>
                </div>
                <div class="h-px w-2/3 bg-gray-200 mx-auto my-3 group-hover:bg-blue-200 transition-colors"></div>
                <p class="text-xs font-semibold text-red-500 mb-4">Unlimited Kuota</p>
                <button class="w-full mt-auto bg-[#114C86] text-white text-xs font-bold py-2.5 rounded-lg hover:bg-blue-700 hover:shadow-lg active:scale-95 transition-all duration-200">Beli Sekarang</button>
            </div>

            <div class="group relative flex flex-col bg-white border-2 border-gray-100 rounded-xl p-4 text-center shadow-sm hover:shadow-2xl hover:border-blue-400 hover:-translate-y-2 transition-all duration-300 ease-out overflow-hidden">
                <div class="absolute -top-3 left-1/2 -translate-x-1/2 shimmer text-white text-[10px] md:text-xs px-3 py-1 rounded-full font-bold shadow-md z-10">
                    Best Deal
                </div>
                <div class="mt-3 bg-blue-50 text-[#114C86] text-xs md:text-sm py-2 rounded-lg font-bold mb-3 border border-blue-100 group-hover:bg-[#114C86] group-hover:text-white transition-colors">
                    8 Jam
                </div>
                <div class="flex-grow flex flex-col justify-center items-center py-2">
                    <span class="text-xs text-gray-400 font-medium mb-1">Mulai dari</span>
                    <p class="text-2xl md:text-3xl font-extrabold text-gray-800 tracking-tight">Rp 18.000</p>
                </div>
                <div class="h-px w-2/3 bg-gray-200 mx-auto my-3 group-hover:bg-blue-200 transition-colors"></div>
                <p class="text-xs font-semibold text-red-500 mb-4">Unlimited Kuota</p>
                <button class="w-full mt-auto bg-[#114C86] text-white text-xs font-bold py-2.5 rounded-lg hover:bg-blue-700 hover:shadow-lg active:scale-95 transition-all duration-200">Beli Sekarang</button>
            </div>

        </div>
    </section>

    <!-- SECTION 2: PAKET MINGGUAN -->
    <section class="w-full bg-white rounded-2xl p-6 md:p-8 shadow-lg border border-gray-100 mt-6 md:mt-8">
        
        <div class="mb-8 md:mb-12 text-center md:text-left">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800 inline-block relative">
                Paket 
                <span class="bg-gradient-to-r from-orange-500 to-red-600 bg-clip-text text-transparent">Mingguan</span>
                <div class="hidden md:block absolute -bottom-2 left-0 w-1/2 h-1 bg-orange-100 rounded-full"></div>
            </h2>
        </div>

        <!-- Grid: 2 cols mobile, 4 cols desktop -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6 place-items-stretch">

            <!-- Weekly Card 1 -->
            <div class="group relative flex flex-col bg-white border-2 border-orange-100 rounded-xl p-4 text-center shadow-sm hover:shadow-2xl hover:border-orange-400 hover:-translate-y-2 transition-all duration-300 ease-out">
                <!-- No Badge for Weekly usually, but adding subtle icon -->
                <div class="absolute -top-3 right-3 bg-orange-100 text-orange-600 p-1.5 rounded-full shadow-sm opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>

                <div class="mt-2 bg-orange-50 text-orange-700 text-xs md:text-sm py-2 rounded-lg font-bold mb-3 border border-orange-100 group-hover:bg-orange-500 group-hover:text-white transition-colors">
                    1 Minggu
                </div>
                <div class="flex-grow flex flex-col justify-center items-center py-2">
                    <span class="text-xs text-gray-400 font-medium mb-1">Harga Flat</span>
                    <p class="text-2xl md:text-3xl font-extrabold text-gray-800 tracking-tight">Rp 25.000</p>
                </div>
                <div class="h-px w-2/3 bg-gray-200 mx-auto my-3 group-hover:bg-orange-200 transition-colors"></div>
                <p class="text-xs font-semibold text-orange-600 mb-4">Akses 7 Hari Penuh</p>
                <button class="w-full mt-auto bg-orange-500 text-white text-xs font-bold py-2.5 rounded-lg hover:bg-orange-600 hover:shadow-lg active:scale-95 transition-all duration-200">
                    Beli Sekarang
                </button>
            </div>

            <!-- Weekly Card 2 -->
            <div class="group relative flex flex-col bg-white border-2 border-orange-100 rounded-xl p-4 text-center shadow-sm hover:shadow-2xl hover:border-orange-400 hover:-translate-y-2 transition-all duration-300 ease-out">
                <div class="mt-2 bg-orange-50 text-orange-700 text-xs md:text-sm py-2 rounded-lg font-bold mb-3 border border-orange-100 group-hover:bg-orange-500 group-hover:text-white transition-colors">
                    2 Minggu
                </div>
                <div class="flex-grow flex flex-col justify-center items-center py-2">
                    <span class="text-xs text-gray-400 font-medium mb-1">Harga Flat</span>
                    <p class="text-2xl md:text-3xl font-extrabold text-gray-800 tracking-tight">Rp 40.000</p>
                </div>
                <div class="h-px w-2/3 bg-gray-200 mx-auto my-3 group-hover:bg-orange-200 transition-colors"></div>
                <p class="text-xs font-semibold text-orange-600 mb-4">Akses 14 Hari Penuh</p>
                <button class="w-full mt-auto bg-orange-500 text-white text-xs font-bold py-2.5 rounded-lg hover:bg-orange-600 hover:shadow-lg active:scale-95 transition-all duration-200">Beli Sekarang</button>
            </div>

            <!-- Weekly Card 3 -->
            <div class="group relative flex flex-col bg-white border-2 border-orange-100 rounded-xl p-4 text-center shadow-sm hover:shadow-2xl hover:border-orange-400 hover:-translate-y-2 transition-all duration-300 ease-out">
                <div class="mt-2 bg-orange-50 text-orange-700 text-xs md:text-sm py-2 rounded-lg font-bold mb-3 border border-orange-100 group-hover:bg-orange-500 group-hover:text-white transition-colors">
                    3 Minggu
                </div>
                <div class="flex-grow flex flex-col justify-center items-center py-2">
                    <span class="text-xs text-gray-400 font-medium mb-1">Harga Flat</span>
                    <p class="text-2xl md:text-3xl font-extrabold text-gray-800 tracking-tight">Rp 60.000</p>
                </div>
                <div class="h-px w-2/3 bg-gray-200 mx-auto my-3 group-hover:bg-orange-200 transition-colors"></div>
                <p class="text-xs font-semibold text-orange-600 mb-4">Akses 21 Hari Penuh</p>
                <button class="w-full mt-auto bg-orange-500 text-white text-xs font-bold py-2.5 rounded-lg hover:bg-orange-600 hover:shadow-lg active:scale-95 transition-all duration-200">Beli Sekarang</button>
            </div>

            <!-- Monthly Card (Premium) -->
            <div class="group relative flex flex-col bg-white border-2 border-orange-100 rounded-xl p-4 text-center shadow-sm hover:shadow-2xl hover:border-orange-400 hover:-translate-y-2 transition-all duration-300 ease-out overflow-hidden">
                <!-- Background Glow Effect -->
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-orange-400 to-red-500"></div>
                
                <div class="mt-2 bg-gradient-to-r from-orange-500 to-red-500 text-white text-xs md:text-sm py-2 rounded-lg font-bold mb-3 shadow-md">
                    1 Bulan (Full)
                </div>
                <div class="flex-grow flex flex-col justify-center items-center py-2">
                    <span class="text-xs text-gray-400 font-medium mb-1">Hemat Bulanan</span>
                    <p class="text-2xl md:text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-orange-600 to-red-600 tracking-tight">Rp 75.000</p>
                </div>
                <div class="h-px w-2/3 bg-gray-200 mx-auto my-3 group-hover:bg-orange-200 transition-colors"></div>
                <p class="text-xs font-semibold text-red-500 mb-4">Unlimited 30 Hari</p>
                <button class="w-full mt-auto bg-gradient-to-r from-orange-500 to-red-500 text-white text-xs font-bold py-2.5 rounded-lg hover:shadow-lg hover:brightness-110 active:scale-95 transition-all duration-200">
                    Beli Paket Lengkap
                </button>
            </div>

        </div>
    </section>

</body>
</html>