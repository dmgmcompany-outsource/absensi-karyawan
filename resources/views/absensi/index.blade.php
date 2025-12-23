<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin | PT DMGM</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10 font-sans uppercase">
    <div class="max-w-6xl mx-auto bg-white p-10 shadow-lg border-t-8 border-blue-900 rounded-lg">
        
        <div class="flex items-center border-b-4 border-blue-900 pb-6 mb-8 uppercase">
            <img src="{{ asset('images/logo-dmgm.png.jpeg') }}" alt="Logo PT DMGM" class="h-24 mr-8 object-contain">
            <div>
                <h1 class="text-3xl font-black text-blue-900 italic leading-none">PT DANA MULTI GLOBAL MANDIRI</h1>
                <p class="text-xs font-bold text-gray-600 tracking-widest mt-2 italic">Your Partner in Human Capital Excellence</p>
            </div>
        </div>

        <div class="text-center mb-10">
            <h2 class="text-2xl font-bold text-gray-800 border-b-2 border-gray-200 inline-block pb-1 italic">Monitoring Kehadiran Karyawan</h2>
            <p class="text-gray-500 mt-2 tracking-widest text-sm italic uppercase">Periode Hari Ini: {{ date('d F Y') }}</p>
        </div>
        
        <table class="w-full border-collapse border border-gray-300 shadow-sm text-sm font-semibold italic text-center uppercase">
            <thead class="bg-blue-900 text-white">
                <tr>
                    <th class="p-4 border">Nama Karyawan</th>
                    <th class="p-4 border">Jam Masuk</th>
                    <th class="p-4 border">Jam Pulang</th>
                    <th class="p-4 border">Status</th>
                    <th class="p-4 border">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($absensiHariIni as $absen)
                <tr class="hover:bg-gray-50 border-b border-gray-200 text-gray-700 italic font-bold">
                    <td class="p-4 border text-left tracking-wide">{{ $absen->user->name }}</td>
                    <td class="p-4 border text-green-700 text-lg">{{ $absen->jam_masuk ?? '--:--' }}</td>
                    <td class="p-4 border text-red-700 text-lg">{{ $absen->jam_pulang ?? '--:--' }}</td>
                    <td class="p-4 border">{{ $absen->status }}</td>
                    <td class="p-4 border text-xs text-gray-500 italic">{{ $absen->keterangan ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-20 flex justify-between items-end">
            <div class="text-xs text-gray-500 font-bold italic uppercase">
                &copy; 2025 PT DANA MULTI GLOBAL MANDIRI
            </div>
            <div class="text-center w-64 uppercase font-bold italic">
                <button onclick="window.print()" class="mb-10 bg-gray-800 text-white px-6 py-2 rounded shadow hover:bg-black transition">🖨️ CETAK LAPORAN</button>
                <div class="border-t-2 border-gray-900"></div>
                <p class="text-sm font-black text-gray-900 mt-2 tracking-tighter uppercase italic">HRD Manager - PT DMGM</p>
            </div>
        </div>
    </div>
</body>
</html>