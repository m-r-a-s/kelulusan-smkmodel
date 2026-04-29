<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Kelulusan | {{ $student->nama }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-6 font-sans">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-3xl shadow-xl border border-slate-100 overflow-hidden">
            <div class="p-8 text-center {{ $student->status == 'Lulus' ? 'bg-emerald-500' : 'bg-rose-500' }}">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-white/20 rounded-full mb-4">
                    @if($student->status == 'Lulus')
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                    @else
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg>
                    @endif
                </div>
                <h2 class="text-white text-sm font-bold uppercase tracking-[0.2em] opacity-80">Hasil Pengumuman</h2>
                <h1 class="text-white text-4xl font-black mt-1 uppercase tracking-wider">{{ $student->status }}</h1>
            </div>

            <div class="p-8">
                <div class="space-y-6">
                    <div class="flex flex-col border-b border-slate-100 pb-4">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Nama Lengkap</span>
                        <span class="text-lg font-bold text-slate-800">{{ $student->nama }}</span>
                    </div>
                    <div class="flex justify-between items-center border-b border-slate-100 pb-4">
                        <div class="flex flex-col">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">NISN</span>
                            <span class="font-mono font-bold text-slate-700">{{ $student->nisn }}</span>
                        </div>
                        <div class="flex flex-col text-right">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Kelas</span>
                            <span class="font-bold text-slate-700">{{ $student->kelas }}</span>
                        </div>
                    </div>
                </div>

                @if($student->status == 'Lulus')
                    <div class="mt-8 p-4 bg-emerald-50 rounded-2xl text-center">
                        <p class="text-emerald-700 text-sm leading-relaxed font-medium text-balance">Selamat atas keberhasilan Anda! Perjuangan Anda di SMK Negeri Model Gorontalo telah membuahkan hasil.</p>
                    </div>
                @else
                    <div class="mt-8 p-4 bg-rose-50 rounded-2xl text-center">
                        <p class="text-rose-700 text-sm leading-relaxed font-medium">Jangan berkecil hati. Kegagalan hari ini adalah langkah awal menuju kesuksesan yang berbeda di masa depan.</p>
                    </div>
                @endif

                <a href="{{ route('home') }}" 
                    class="mt-8 block w-full text-center py-4 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-2xl transition-all shadow-lg shadow-slate-200">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
        <p class="text-center mt-6 text-[10px] text-slate-400 font-bold uppercase tracking-[0.3em]">Halaman ini bersifat resmi</p>
    </div>
</body>
</html>