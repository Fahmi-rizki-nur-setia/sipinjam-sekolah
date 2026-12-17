<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — InvenSekolah</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ocean: { deep: '#164E63', sea: '#237C9B', light: '#65B8D0', sky: '#B9E4EF', pale: '#E7F4F5' },
                        bone: { base: '#F8F6EF', ivory: '#F1EEE5', white: '#FFFFFF' },
                        accent: { yellow: '#F4CD75', coral: '#EF927E', green: '#A6C9AE' }
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        h1, h2, .font-display { font-family: 'Nunito', sans-serif; }
        .btn-playful { display:inline-flex; align-items:center; justify-content:center; gap:.5rem; font-family:'Nunito',sans-serif; font-weight:800; border-radius:1rem; box-shadow:0 3px 0 0 #164E63; transition:all .2s; }
        .btn-playful:hover { transform:translateY(-2px); box-shadow:0 5px 0 0 #164E63; }
    </style>
</head>
<body class="min-h-screen bg-bone-base text-ocean-deep flex items-center justify-center p-4 lg:p-8">
    <div class="w-full max-w-5xl bg-white rounded-[2rem] border-2 border-ocean-sky shadow-xl overflow-hidden grid grid-cols-1 lg:grid-cols-12">
        <div class="lg:col-span-6 bg-ocean-pale p-8 lg:p-12 flex flex-col justify-between border-b-2 lg:border-b-0 lg:border-r-2 border-ocean-sky/60">
            <div>
                <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-2xl bg-white border-2 border-ocean-sky mb-6">
                    <div class="w-8 h-8 rounded-xl bg-ocean-sea text-white flex items-center justify-center"><i data-lucide="backpack" class="w-4 h-4"></i></div>
                    <span class="font-display font-black text-ocean-deep">InvenSekolah</span>
                </div>
                <h1 class="font-display font-black text-3xl text-ocean-deep leading-tight">Pinjam & Kembalikan Barang Sekolah Jadi Lebih Tertib!</h1>
                <p class="text-sm text-ocean-sea mt-3">Sistem informasi terpadu untuk pengelolaan sarana prasarana, pengajuan peminjaman guru & siswa, hingga pelaporan inventaris.</p>
            </div>
            <div class="my-6 flex justify-center"><x-cartoon-illustration type="mascot-box" class="w-48 h-48" /></div>
            <div class="bg-white/85 rounded-2xl p-4 border-2 border-ocean-sky/70">
                <p class="text-xs font-extrabold text-ocean-deep mb-2">Klik akun demo untuk isi otomatis (Password: password123):</p>
                <div class="flex flex-wrap gap-1.5">
                    @foreach([
                        ['label' => 'Admin', 'email' => 'admin@sekolah.sch.id'],
                        ['label' => 'Petugas', 'email' => 'petugas@sekolah.sch.id'],
                        ['label' => 'Guru', 'email' => 'guru@sekolah.sch.id'],
                        ['label' => 'Siswa', 'email' => 'siswa@sekolah.sch.id'],
                        ['label' => 'Kepsek', 'email' => 'kepsek@sekolah.sch.id'],
                    ] as $demo)
                        <button type="button" onclick="fillDemo('{{ $demo['email'] }}')" class="text-[11px] font-bold px-2.5 py-1 rounded-xl bg-ocean-pale hover:bg-accent-yellow border border-ocean-sky transition">{{ $demo['label'] }}</button>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="lg:col-span-6 p-8 lg:p-12 flex flex-col justify-center">
            <h2 class="font-display font-black text-2xl text-ocean-deep mb-1">Selamat Datang Kembali</h2>
            <p class="text-sm text-ocean-sea mb-6">Silakan masuk menggunakan akun sekolah Anda.</p>
            @if($errors->any())
                <div class="mb-4 p-3.5 rounded-2xl bg-accent-coral/30 border-2 border-accent-coral text-xs font-bold">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('login.post') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-xs font-extrabold uppercase mb-2">Email Sekolah</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required class="w-full px-4 py-3 rounded-2xl bg-bone-base border-2 border-ocean-sky focus:border-ocean-sea focus:bg-white outline-none text-sm">
                </div>
                <div>
                    <label class="block text-xs font-extrabold uppercase mb-2">Kata Sandi</label>
                    <input id="password" type="password" name="password" required class="w-full px-4 py-3 rounded-2xl bg-bone-base border-2 border-ocean-sky focus:border-ocean-sea focus:bg-white outline-none text-sm">
                </div>
                <button type="submit" class="btn-playful w-full bg-ocean-sea hover:bg-ocean-deep text-white py-3.5 text-base">Masuk ke Aplikasi</button>
            </form>
        </div>
    </div>
    <script>
        lucide.createIcons();
        function fillDemo(email) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = 'password123';
        }
    </script>
</body>
</html>
