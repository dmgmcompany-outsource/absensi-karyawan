<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi Karyawan | PT DMGM</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-4">
    <div class="max-w-md mx-auto bg-white shadow-xl rounded-2xl overflow-hidden border-t-8 border-blue-900">
        <div class="p-6 text-center bg-blue-50 border-b">
            <img src="{{ asset('images/logo-dmgm.png.jpeg') }}" class="h-16 mx-auto mb-2 object-contain">
            <h1 class="font-black text-blue-900 uppercase italic text-sm">Formulir Absensi Digital</h1>
        </div>

        <form action="{{ route('absensi.store') }}" method="POST" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-[10px] font-bold text-gray-500 uppercase italic mb-1">ID Karyawan</label>
                <input type="text" name="employee_id" required placeholder="Masukkan ID DMGM Anda" 
                       class="w-full p-4 border-2 rounded-xl focus:border-blue-500 outline-none font-bold text-lg">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <button type="submit" name="status" value="Hadir" class="bg-green-600 text-white p-4 rounded-xl font-bold">🟢 MASUK</button>
                <button type="submit" name="status" value="Pulang" class="bg-red-600 text-white p-4 rounded-xl font-bold">🔴 PULANG</button>
                <button type="submit" name="status" value="Sakit" class="bg-orange-500 text-white p-4 rounded-xl font-bold">🟡 SAKIT</button>
                <button type="submit" name="status" value="Izin" class="bg-blue-500 text-white p-4 rounded-xl font-bold">🔵 IZIN</button>
            </div>
            <textarea name="keterangan" placeholder="Keterangan (Opsional)" class="w-full p-3 border rounded-xl italic text-xs"></textarea>
            <input type="hidden" name="lokasi" id="lokasi_input">
        </form>
    </div>
</body>
</html>