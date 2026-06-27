<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - SIAKAD</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>html,body{font-family:Inter,ui-sans-serif,system-ui,-apple-system,'Segoe UI',Roboto,'Helvetica Neue',Arial;} </style>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-indigo-900 via-indigo-800 to-indigo-900">
    <div class="min-h-screen flex items-center justify-center px-6">
        <div class="hidden lg:flex lg:flex-col lg:items-start lg:justify-center lg:w-1/2 text-white pr-12">
            <div class="flex items-center gap-4">
                <div class="w-20 h-20 rounded-full bg-white bg-opacity-10 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 14l9-5-9-5-9 5 9 5z"/></svg>
                </div>
                <div>
                    <div class="text-5xl font-black">SIAKAD</div>
                    <div class="text-indigo-200 text-lg">Sistem Informasi Akademik</div>
                    <div class="text-indigo-300 text-sm mt-2">Portal Akademik Terpadu</div>
                </div>
            </div>

            <ul class="mt-8 space-y-3 text-sm">
                <li class="flex items-center gap-2"><span class="text-indigo-300">✓</span> Manajemen Data Akademik</li>
                <li class="flex items-center gap-2"><span class="text-indigo-300">✓</span> Kartu Rencana Studi Online</li>
                <li class="flex items-center gap-2"><span class="text-indigo-300">✓</span> Jadwal Perkuliahan Real-time</li>
            </ul>
        </div>

        <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl p-8">
            <h2 class="text-2xl font-bold text-gray-900">Selamat Datang</h2>
            <p class="text-sm text-gray-500 mt-1">Masuk ke portal akademik Anda</p>

            @if($errors->any())
                <div class="mt-4 bg-red-50 border border-red-200 text-red-800 rounded-lg px-4 py-3 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="mt-6 space-y-4" x-data="{show:false,loading:false}" @submit.prevent="loading=true;$el.submit()">
                @csrf

                <div>
                    <label class="text-sm font-medium text-gray-700 mb-1 block">Alamat Email</label>
                    <input type="email" name="email" placeholder="nim@student.ac.id atau admin@siakad.ac.id" value="{{ old('email') }}" required autofocus
                           class="border border-gray-300 rounded-lg px-3 py-2 text-sm w-full focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700 mb-1 block">Kata Sandi</label>
                    <div class="relative">
                        <input :type="show ? 'text' : 'password'" name="password" placeholder="Masukkan kata sandi" required
                               class="border border-gray-300 rounded-lg px-3 py-2 text-sm w-full focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <button type="button" @click="show = !show" class="absolute right-2 top-1/2 -translate-y-1/2 text-gray-500">
                            <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <svg x-show="show" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-7.18 0-10-7-10-7a19.79 19.79 0 014.31-5.68M3 3l18 18"/></svg>
                        </button>
                    </div>
                </div>

                <div>
                    <button type="submit" :disabled="loading" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-lg text-sm font-semibold flex items-center justify-center gap-2">
                        <svg x-show="!loading" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor"><path d="M2 5a2 2 0 012-2h3v2H4v10h3v2H4a2 2 0 01-2-2V5z"/></svg>
                        <svg x-show="loading" class="animate-spin w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path></svg>
                        Masuk
                    </button>
                </div>

                <div class="text-center text-xs text-gray-400">Hubungi admin jika mengalami masalah login</div>

                {{-- <div class="bg-gray-50 rounded-lg p-3 mt-4 text-xs text-gray-500">
                    <div><strong>Demo:</strong></div>
                    <div class="mt-1">Admin: admin@siakad.ac.id / admin123</div>
                    <div>Mahasiswa: npm@student.ac.id / mahasiswa123</div>
                </div> --}}
            </form>
        </div>
    </div>
</body>
</html>
