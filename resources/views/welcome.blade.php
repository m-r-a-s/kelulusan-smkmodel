<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelulusan | SMK Negeri Model Gorontalo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900 font-sans antialiased">
    <div class="min-h-screen flex flex-col items-center justify-center p-6">
        <div class="w-full max-w-lg bg-white rounded-3xl shadow-xl shadow-slate-200/60 overflow-hidden border border-slate-100">
            <div class="p-8 md:p-12 text-center">
                <div class="mb-6">
                    <h2 class="text-sm font-bold tracking-widest text-blue-600 uppercase">Sistem Informasi Kelulusan</h2>
                    <h1 class="text-2xl md:text-3xl font-extrabold mt-1 text-slate-800">SMK Negeri Model Gorontalo</h1>
                </div>

                @if(session('error'))
                    <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 text-sm rounded-r-lg text-left">
                        {{ session('error') }}
                    </div>
                @endif

                @if($isReleased)
                    <p class="text-slate-500 mb-8 leading-relaxed">Selamat datang. Silakan masukkan Nomor Induk Siswa Nasional (NISN) Anda untuk melihat status kelulusan.</p>
                    
                    <form action="{{ route('check') }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="text-left">
                            <label for="nisn" class="block text-xs font-semibold uppercase text-slate-400 mb-2 ml-1">Nomor NISN Siswa</label>
                            <input type="text" name="nisn" id="nisn" required autocomplete="off"
                                class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all placeholder:text-slate-300 font-medium"
                                placeholder="Contoh: 006782xxxx">
                        </div>
                        <button type="submit" 
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-2xl shadow-lg shadow-blue-200 transition-all active:scale-[0.98]">
                            Cek Kelulusan Sekarang
                        </button>
                    </form>
                @else
                    <div class="py-8">
                        <p class="text-slate-400 text-sm mb-6">Pengumuman hasil kelulusan akan dibuka dalam:</p>
                        
                        <div class="grid grid-cols-4 gap-2 md:gap-4 text-slate-800">
                            <div class="bg-slate-50 p-3 md:p-4 rounded-2xl border border-slate-100">
                                <span id="days" class="block text-2xl md:text-3xl font-black">00</span>
                                <span class="text-[10px] uppercase tracking-wider text-slate-400 font-bold">Hari</span>
                            </div>
                            <div class="bg-slate-50 p-3 md:p-4 rounded-2xl border border-slate-100">
                                <span id="hours" class="block text-2xl md:text-3xl font-black">00</span>
                                <span class="text-[10px] uppercase tracking-wider text-slate-400 font-bold">Jam</span>
                            </div>
                            <div class="bg-slate-50 p-3 md:p-4 rounded-2xl border border-slate-100">
                                <span id="minutes" class="block text-2xl md:text-3xl font-black">00</span>
                                <span class="text-[10px] uppercase tracking-wider text-slate-400 font-bold">Menit</span>
                            </div>
                            <div class="bg-slate-50 p-3 md:p-4 rounded-2xl border border-slate-100">
                                <span id="seconds" class="block text-2xl md:text-3xl font-black">00</span>
                                <span class="text-[10px] uppercase tracking-wider text-slate-400 font-bold">Detik</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4 inline-flex items-center px-4 py-2 bg-blue-50 rounded-full">
                        <span class="w-2 h-2 bg-blue-500 rounded-full animate-pulse mr-2"></span>
                        <span class="text-[11px] font-bold text-blue-600 uppercase tracking-widest">Akses dibuka 04 Mei 2026</span>
                    </div>

                    <script>
                        const countDownDate = new Date("{{ $release }}").getTime();
                        const x = setInterval(function() {
                            const now = new Date().getTime();
                            const distance = countDownDate - now;

                            document.getElementById("days").innerHTML = Math.floor(distance / (1000 * 60 * 60 * 24));
                            document.getElementById("hours").innerHTML = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                            document.getElementById("minutes").innerHTML = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                            document.getElementById("seconds").innerHTML = Math.floor((distance % (1000 * 60)) / 1000);

                            if (distance < 0) {
                                clearInterval(x);
                                window.location.reload();
                            }
                        }, 1000);
                    </script>
                @endif
            </div>
            
            <div class="bg-slate-50/50 p-6 border-t border-slate-100 text-center">
                <p class="text-[10px] text-slate-400 font-medium uppercase tracking-[0.2em]">© 2026 SMK Negeri Model Gorontalo</p>
            </div>
        </div>
    </div>
</body>
</html>