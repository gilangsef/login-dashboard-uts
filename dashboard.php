<?php
session_start();
if (!isset($_SESSION['is_logged_in'])) { header("Location: index.php"); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Project UTS</title>
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans" x-data="{ sidebarOpen: false }">

    <!-- Overlay Mobile -->
    <div x-show="sidebarOpen" class="fixed inset-0 z-20 bg-black/50 lg:hidden" @click="sidebarOpen = false"></div>

    <!-- Sidebar -->
    <aside class="fixed inset-y-0 left-0 z-30 w-64 bg-slate-900 text-white transform transition-transform duration-300 lg:translate-x-0"
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
        
        <div class="flex items-center justify-center h-20 border-b border-slate-800">
            <h1 class="text-2xl font-bold tracking-widest text-blue-400">ADMIN<span class="text-white">Panel</span></h1>
        </div>

        <nav class="mt-6 px-4 space-y-2">
            <a href="#" class="flex items-center px-4 py-3 bg-blue-600 rounded-xl transition-all">
                <i class="fa-solid fa-house w-6"></i> Dashboard
            </a>
            <a href="#" class="flex items-center px-4 py-3 hover:bg-slate-800 rounded-xl text-slate-400 hover:text-white transition-all">
                <i class="fa-solid fa-gear w-6"></i> Pengaturan
            </a>
            <hr class="border-slate-800 my-4">
            <a href="logout.php" class="flex items-center px-4 py-3 bg-red-500/10 hover:bg-red-500 text-red-500 hover:text-white rounded-xl transition-all">
                <i class="fa-solid fa-right-from-bracket w-6"></i> Keluar
            </a>
        </nav>
    </aside>

    <!-- Main Wrapper -->
    <div class="lg:ml-64 min-h-screen flex flex-col transition-all duration-300">
        
        <!-- Header -->
        <header class="h-20 bg-white shadow-sm flex items-center justify-between px-6 lg:px-10 sticky top-0 z-10">
            
            <!-- Bagian Kiri: Tombol Mobile & Judul -->
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen = true" class="text-gray-500 hover:text-blue-600 lg:hidden focus:outline-none transition-colors">
                    <i class="fa-solid fa-bars-staggered text-2xl"></i>
                </button>
                <h2 class="text-xl font-bold text-gray-800">Dashboard</h2>
            </div>

            <!-- Bagian Kanan: Profil Admin -->
            <div class="relative flex items-center space-x-4">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-bold text-gray-800"><?= $_SESSION['username'] ?></p>
                    <p class="text-xs text-gray-400">Administrator</p>
                </div>
                <img src="https://ui-avatars.com/api/?name=Admin&background=0D8ABC&color=fff" class="w-10 h-10 rounded-full border-2 border-blue-500 shadow-sm" alt="Profile">
            </div>
            
        </header>

        <!-- Main Content -->
        <main class="p-6 lg:p-10">
            <!-- Heading -->
            <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-extrabold text-gray-800">Dashboard Overview</h2>
                    <p class="text-gray-500 text-sm mt-1">Pantau Nama Mahasiswa dan Tech yang digunakan pada sistem ini.</p>
                </div>
                

            </div>


            <!-- Identitas & Tech Stack Section -->
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <!-- Card Header -->
                <div class="p-6 md:p-8 border-b border-gray-50 flex items-center gap-4 bg-gradient-to-r from-blue-50/50 to-transparent">
                    <div class="bg-blue-600 p-4 rounded-2xl text-white shadow-lg shadow-blue-500/30">
                        <i class="fa-solid fa-code text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-800">Tugas UTS Pemrograman Web</h3>
                        <p class="text-sm text-gray-500 mt-1">Sistem informasi untuk Login ke dashboard.</p>
                    </div>
                </div>

                <!-- Card Body (2 Columns) -->
                <div class="p-6 md:p-8 grid grid-cols-1 md:grid-cols-2 gap-8">
                    
                    <!-- Profil Box -->
                    <div class="bg-gray-50 p-6 rounded-2xl border border-gray-100">
                        <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-5 flex items-center">
                            <i class="fa-solid fa-user-graduate mr-2"></i> Data Mahasiswa
                        </h4>
                        
                        <div class="space-y-5">
                            <div class="flex items-center p-3 bg-white rounded-xl border border-gray-100 shadow-sm">
                                <div class="w-12 h-12 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-4">
                                    <i class="fa-solid fa-user text-lg"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400 font-medium">Nama Lengkap</p>
                                    <p class="text-base font-bold text-gray-800">Gilang Septia Firmansyah</p>
                                </div>
                            </div>

                            <div class="flex items-center p-3 bg-white rounded-xl border border-gray-100 shadow-sm">
                                <div class="w-12 h-12 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center mr-4">
                                    <i class="fa-solid fa-id-card text-lg"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400 font-medium">Nomor Induk Mahasiswa (NIM)</p>
                                    <p class="text-base font-bold text-gray-800">2303010106</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tech Stack Box -->
                    <div class="bg-gray-50 p-6 rounded-2xl border border-gray-100">
                        <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-5 flex items-center">
                            <i class="fa-solid fa-layer-group mr-2"></i> Tech Stack & Tools
                        </h4>
                        
                        <div class="flex flex-wrap gap-3">
                            <span class="flex items-center px-4 py-2.5 bg-white border border-gray-200 rounded-xl shadow-sm text-sm font-semibold text-gray-700 hover:border-indigo-300 transition-colors cursor-default">
                                <i class="fa-brands fa-php text-indigo-500 text-xl mr-2"></i> PHP Native
                            </span>
                            <span class="flex items-center px-4 py-2.5 bg-white border border-gray-200 rounded-xl shadow-sm text-sm font-semibold text-gray-700 hover:border-sky-300 transition-colors cursor-default">
                                <i class="fa-brands fa-css3-alt text-sky-500 text-xl mr-2"></i> Tailwind CSS 4
                            </span>
                            <span class="flex items-center px-4 py-2.5 bg-white border border-gray-200 rounded-xl shadow-sm text-sm font-semibold text-gray-700 hover:border-emerald-300 transition-colors cursor-default">
                                <i class="fa-brands fa-js text-yellow-400 text-xl mr-2"></i> Alpine.js
                            </span>
                            <span class="flex items-center px-4 py-2.5 bg-white border border-gray-200 rounded-xl shadow-sm text-sm font-semibold text-gray-700 hover:border-red-300 transition-colors cursor-default">
                                <i class="fa-solid fa-bell text-red-500 text-lg mr-2"></i> SweetAlert2
                            </span>
                            <span class="flex items-center px-4 py-2.5 bg-white border border-gray-200 rounded-xl shadow-sm text-sm font-semibold text-gray-700 hover:border-blue-300 transition-colors cursor-default">
                                <i class="fa-brands fa-font-awesome text-blue-500 text-lg mr-2"></i> FontAwesome 6
                            </span>
                        </div>
                    </div>

                </div>
            </div>

        </main>
    </div>

</body>
</html>