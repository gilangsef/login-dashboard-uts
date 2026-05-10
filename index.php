<?php
session_start();
if (isset($_SESSION['is_logged_in'])) { header("Location: dashboard.php"); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Modern Auth</title>
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { background: white; }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-6">

    <div class="bg-white/95 backdrop-blur-sm p-8 rounded-3xl shadow-2xl w-full max-w-md border border-white/20">
        <div class="text-center mb-10">
            <div class="bg-blue-600 w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg shadow-blue-500/50">
                <i class="fa-solid fa-shield-halved text-white text-2xl"></i>
            </div>
            <h1 class="text-3xl font-extrabold text-gray-800">Login</h1>
            <p class="text-gray-500 mt-2">Silakan masuk ke akun Anda</p>
        </div>

        <form action="auth.php" method="POST" class="space-y-6">
            <div class="relative">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Username</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                        <i class="fa-solid fa-user"></i>
                    </span>
                    <input type="text" name="username" required 
                        class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none transition-all"
                        placeholder="username">
                </div>
            </div>

            <div class="relative">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input type="password" name="password" required 
                        class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none transition-all"
                        placeholder="••••••••">
                </div>
            </div>

            <button type="submit" 
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 rounded-xl shadow-lg shadow-blue-500/30 transition-all transform hover:scale-[1.02] active:scale-95">
                Sign In <i class="fa-solid fa-arrow-right-to-bracket ml-2"></i>
            </button>
        </form>
    </div>

    <?php if (isset($_GET['error'])): ?>
    <script>
        Swal.fire({
            // Menggunakan custom HTML agar bisa didesain pakai Tailwind
            html: `
                <div class="mt-2">
                    <div class="mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-red-50 border-4 border-red-100 mb-6 shadow-sm">
                        <i class="fa-solid fa-fingerprint text-4xl text-red-500"></i>
                    </div>
                    <h3 class="text-2xl font-extrabold text-gray-800 mb-2">Akses Ditolak!</h3>
                    <p class="text-gray-500 text-sm font-medium">Username atau Password yang Anda masukkan tidak cocok dengan sistem kami.</p>
                </div>
            `,
            showConfirmButton: true,
            confirmButtonText: 'Coba Lagi',
            buttonsStyling: false, // Mematikan tombol bawaan SweetAlert
            customClass: {
                // Menambahkan class Tailwind ke elemen SweetAlert
                popup: 'rounded-3xl p-8 max-w-sm border border-gray-100 shadow-2xl',
                confirmButton: 'w-full mt-6 bg-gray-900 hover:bg-gray-800 text-white font-bold py-3.5 px-4 rounded-xl transition-all transform active:scale-95 shadow-lg shadow-gray-900/30'
            },
            // Efek background blur ala glassmorphism
            backdrop: `
                rgba(15, 23, 42, 0.5)
                backdrop-filter: blur(6px);
            `
        });
    </script>
    <?php endif; ?>
</body>
</html>