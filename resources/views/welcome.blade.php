<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('KMS Catering') }}</title>

    <link rel="icon" href="{{ asset('LOGOKMS.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-100">

<!-- NAVBAR -->
<header class="border-b border-gray-200 dark:border-gray-700">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <div class="flex items-center gap-2 font-bold text-lg">
            <img src="{{ asset('images/logo-kms.png') }}" class="h-8" alt="KMS">
            <span>KMS Catering</span>
        </div>

        <div class="flex gap-3">
            @auth
                <a href="{{ route('dashboard') }}"
                   class="px-4 py-2 rounded bg-indigo-600 text-white hover:bg-indigo-700">
                    Dashboard
                </a>
            @else
            <button
                    onclick="toggleTheme()"
                    class="p-2 rounded bg-gray-200 dark:bg-gray-700"
                >
                    🌙 / ☀️
                </button>
                <a href="{{ route('login') }}"
                   class="px-4 py-2 rounded border border-gray-300 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-800">
                    Login
                </a>
            @endauth
        </div>
    </div>
</header>

<!-- HERO -->
<section class="py-24">
    <div class="max-w-5xl mx-auto px-6 text-center">
        <h1 class="text-4xl md:text-5xl font-extrabold mb-6">
            Knowledge Management System<br>
            <span class="text-indigo-600">Catering</span>
        </h1>

        <p class="text-lg text-gray-600 dark:text-gray-300 max-w-3xl mx-auto mb-10">
            Sistem pengelolaan pengetahuan catering berbasis web
            untuk menyimpan SOP, resep, pengalaman kerja, dan tips
            menggunakan model <strong>SECI</strong>.
        </p>

        <div class="flex justify-center gap-4">
            <a href="{{ route('login') }}"
               class="px-6 py-3 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700">
                Mulai Sekarang
            </a>

            <a href="#fitur"
               class="px-6 py-3 rounded-lg border border-gray-300 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-800">
                Lihat Fitur
            </a>
        </div>
    </div>
</section>

<!-- FITUR -->
<section id="fitur" class="py-20 bg-white dark:bg-gray-800">
    <div class="max-w-7xl mx-auto px-6">
        <h2 class="text-3xl font-bold text-center mb-14">
            Fitur Utama
        </h2>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="p-6 rounded-xl bg-gray-50 dark:bg-gray-900 shadow">
                <h3 class="font-bold text-lg mb-2">Knowledge Base</h3>
                <p class="text-gray-600 dark:text-gray-300">
                    Simpan dan kelola resep, SOP, tips memasak, dan pengalaman kerja.
                </p>
            </div>

            <div class="p-6 rounded-xl bg-gray-50 dark:bg-gray-900 shadow">
                <h3 class="font-bold text-lg mb-2">Model SECI</h3>
                <p class="text-gray-600 dark:text-gray-300">
                    Mendukung Socialization, Externalization, Combination, dan Internalization.
                </p>
            </div>

            <div class="p-6 rounded-xl bg-gray-50 dark:bg-gray-900 shadow">
                <h3 class="font-bold text-lg mb-2">Pencarian Cepat</h3>
                <p class="text-gray-600 dark:text-gray-300">
                    Cari knowledge berdasarkan kata kunci secara cepat dan relevan.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-20">
    <div class="max-w-4xl mx-auto px-6 text-center">
        <h2 class="text-3xl font-bold mb-6">
            Siap Mengelola Pengetahuan Catering?
        </h2>

        <p class="text-gray-600 dark:text-gray-300 mb-8">
            Gunakan sistem KMS untuk meningkatkan kualitas dan konsistensi kerja.
        </p>

        <a href="{{ route('login') }}"
           class="inline-block px-8 py-4 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700">
            Masuk ke Sistem
        </a>
    </div>
</section>

<!-- FOOTER -->
<footer class="border-t border-gray-200 dark:border-gray-700 py-6">
    <div class="max-w-7xl mx-auto px-6 text-center text-sm text-gray-500">
        © {{ date('Y') }} KMS Catering · Sistem Pengelola Pengetahuan
    </div>
</footer>

</body>
</html>

<script>
function toggleTheme() {
    if (document.documentElement.classList.contains('dark')) {
        document.documentElement.classList.remove('dark');
        localStorage.setItem('theme', 'light');
    } else {
        document.documentElement.classList.add('dark');
        localStorage.setItem('theme', 'dark');
    }
}
</script>
