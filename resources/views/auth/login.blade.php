<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | PT DMGM</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex items-center justify-center min-h-screen bg-gray-100 p-4">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl overflow-hidden border border-gray-200">
        <div class="bg-blue-50 p-8 text-center border-b border-blue-100">
            <img src="{{ asset('images/logo-dmgm.png.jpeg') }}" alt="Logo PT DMGM" class="h-24 mx-auto mb-4 object-contain">
            <h2 class="text-blue-900 font-extrabold text-xl uppercase leading-tight">PT DANA MULTI<br>GLOBAL MANDIRI</h2>
        </div>
        <div class="p-8">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-5 text-left uppercase">
                    <label class="block text-gray-700 text-[10px] font-bold mb-2 tracking-widest italic">
                        <span class="hidden md:inline">📧 EMAIL PERUSAHAAN (ADMIN)</span>
                        <span class="inline md:hidden">📧 ID POS / EMAIL KARYAWAN</span>
                    </label>
                    <input type="email" name="email" required autofocus 
                           class="w-full px-4 py-3 rounded-xl border border-gray-300 outline-none focus:ring-2 focus:ring-blue-500 shadow-sm" 
                           placeholder="nama@danagam.com">
                </div>
                <div class="mb-8 text-left uppercase">
                    <label class="block text-gray-700 text-[10px] font-bold mb-2 tracking-widest italic">Kata Sandi</label>
                    <input type="password" name="password" required 
                           class="w-full px-4 py-3 rounded-xl border border-gray-300 outline-none focus:ring-2 focus:ring-blue-500 shadow-sm" 
                           placeholder="••••••••">
                </div>
                <button type="submit" class="w-full bg-blue-900 text-white font-bold py-4 rounded-xl shadow-lg uppercase tracking-widest text-xs">Masuk Sekarang</button>
            </form>
        </div>
        <div class="bg-gray-50 py-4 text-center border-t border-gray-200">
            <p class="text-[10px] text-gray-500 font-bold uppercase tracking-widest">
                &copy; 2025 PT DANA MULTI GLOBAL MANDIRI
            </p>
        </div>
    </div>
</body>
</html>