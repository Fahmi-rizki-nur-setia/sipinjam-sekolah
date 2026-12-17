<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        $tables = [
            'return_details',
            'item_returns',
            'handovers',
            'approvals',
            'borrowing_details',
            'borrowings',
            'stock_movements',
            'items',
            'categories',
            'locations',
            'app_notifications',
            'activity_logs',
            'settings',
            'users',
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                DB::table($table)->truncate();
            }
        }

        Schema::enableForeignKeyConstraints();

        $now = Carbon::now();

        // 1. USERS (5 Role Lengkap)
        $usersData = [
            [
                'id' => 1,
                'name' => 'Rizky Pratama, S.Kom',
                'email' => 'admin@sekolah.sch.id',
                'nomor_induk' => '198804122014021001',
                'role' => 'admin',
                'kelas_jabatan' => 'Koordinator Sarpras & IT',
                'no_hp' => '081234567801',
                'is_active' => 1,
                'password' => 'password',
            ],
            [
                'id' => 2,
                'name' => 'Siti Aminah, A.Md',
                'email' => 'petugas@sekolah.sch.id',
                'nomor_induk' => '199208192018032002',
                'role' => 'petugas',
                'kelas_jabatan' => 'Petugas Inventaris & Lab',
                'no_hp' => '081234567802',
                'is_active' => 1,
                'password' => 'password',
            ],
            [
                'id' => 3,
                'name' => 'Drs. H. Hendra Wijaya, M.Pd',
                'email' => 'kepsek@sekolah.sch.id',
                'nomor_induk' => '197002151998021001',
                'role' => 'kepala_sekolah',
                'kelas_jabatan' => 'Kepala Sekolah',
                'no_hp' => '081234567803',
                'is_active' => 1,
                'password' => 'password',
            ],
            [
                'id' => 4,
                'name' => 'Budi Santoso, S.Pd',
                'email' => 'guru@sekolah.sch.id',
                'nomor_induk' => '198507102010011004',
                'role' => 'guru',
                'kelas_jabatan' => 'Guru Produktif RPL',
                'no_hp' => '081234567804',
                'is_active' => 1,
                'password' => 'password',
            ],
            [
                'id' => 5,
                'name' => 'Dewi Lestari, S.Si',
                'email' => 'dewi.guru@sekolah.sch.id',
                'nomor_induk' => '199011032015032005',
                'role' => 'guru',
                'kelas_jabatan' => 'Guru IPA & Fisika',
                'no_hp' => '081234567805',
                'is_active' => 1,
                'password' => 'password',
            ],
            [
                'id' => 6,
                'name' => 'Ahmad Fauzan',
                'email' => 'siswa@sekolah.sch.id',
                'nomor_induk' => '202610101',
                'role' => 'siswa',
                'kelas_jabatan' => 'XII RPL 1',
                'no_hp' => '081234567806',
                'is_active' => 1,
                'password' => 'password',
            ],
            [
                'id' => 7,
                'name' => 'Nabila Putri Zahra',
                'email' => 'nabila.siswa@sekolah.sch.id',
                'nomor_induk' => '202610102',
                'role' => 'siswa',
                'kelas_jabatan' => 'XI TKJ 2',
                'no_hp' => '081234567807',
                'is_active' => 1,
                'password' => 'password',
            ],
            [
                'id' => 8,
                'name' => 'Dimas Saputra',
                'email' => 'dimas.siswa@sekolah.sch.id',
                'nomor_induk' => '202610103',
                'role' => 'siswa',
                'kelas_jabatan' => 'X MM 1',
                'no_hp' => '081234567808',
                'is_active' => 1,
                'password' => 'password',
            ],
        ];

        foreach ($usersData as $u) {
            User::create($u);
        }

        // 2. CATEGORIES
        $this->safeInsert('categories', [
            ['id' => 1, 'kode_kategori' => 'ELK', 'nama_kategori' => 'Elektronik & Multimedia', 'name' => 'Elektronik & Multimedia', 'nama' => 'Elektronik & Multimedia', 'deskripsi' => 'Proyektor, kamera, laptop, dan perangkat audio visual', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'kode_kategori' => 'LAB', 'nama_kategori' => 'Peralatan Laboratorium', 'name' => 'Peralatan Laboratorium', 'nama' => 'Peralatan Laboratorium', 'deskripsi' => 'Mikroskop, alat ukur listrik, dan kit praktikum', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'kode_kategori' => 'OLG', 'nama_kategori' => 'Olahraga & Ekstrakurikuler', 'name' => 'Olahraga & Ekstrakurikuler', 'nama' => 'Olahraga & Ekstrakurikuler', 'deskripsi' => 'Bola, net, matras, dan perlengkapan kegiatan siswa', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'kode_kategori' => 'JAR', 'nama_kategori' => 'Jaringan & Komputer', 'name' => 'Jaringan & Komputer', 'nama' => 'Jaringan & Komputer', 'deskripsi' => 'Router, switch, tang crimping, LAN tester', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'kode_kategori' => 'ACR', 'nama_kategori' => 'Sarana Acara & Rapat', 'name' => 'Sarana Acara & Rapat', 'nama' => 'Sarana Acara & Rapat', 'deskripsi' => 'Sound system portable, mic wireless, dan layar tripod', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 3. LOCATIONS
        $this->safeInsert('locations', [
            ['id' => 1, 'kode_lokasi' => 'LOK-01', 'nama_lokasi' => 'Ruang Sarpras Utama', 'name' => 'Ruang Sarpras Utama', 'nama' => 'Ruang Sarpras Utama', 'deskripsi' => 'Gedung A Lantai 1 sebelah ruang TU', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'kode_lokasi' => 'LOK-02', 'nama_lokasi' => 'Lab Komputer 1 (RPL)', 'name' => 'Lab Komputer 1 (RPL)', 'nama' => 'Lab Komputer 1 (RPL)', 'deskripsi' => 'Gedung B Lantai 2', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'kode_lokasi' => 'LOK-03', 'nama_lokasi' => 'Lab IPA Terpadu', 'name' => 'Lab IPA Terpadu', 'nama' => 'Lab IPA Terpadu', 'deskripsi' => 'Gedung C Lantai 1', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'kode_lokasi' => 'LOK-04', 'nama_lokasi' => 'Gudang Olahraga', 'name' => 'Gudang Olahraga', 'nama' => 'Gudang Olahraga', 'deskripsi' => 'Samping Lapangan Basket', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 4. ITEMS (10 Barang Inventaris Sekolah)
        $this->safeInsert('items', [
            ['id' => 1, 'category_id' => 1, 'location_id' => 1, 'kode_barang' => 'INV-ELK-001', 'nama_barang' => 'Proyektor Epson EB-X500', 'merk' => 'Epson', 'spesifikasi' => '3600 Lumens, XGA, HDMI/VGA', 'jumlah_total' => 10, 'jumlah_tersedia' => 7, 'jumlah_dipinjam' => 2, 'jumlah_rusak' => 1, 'jumlah_hilang' => 0, 'kondisi' => 'baik', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'category_id' => 1, 'location_id' => 1, 'kode_barang' => 'INV-ELK-002', 'nama_barang' => 'Kamera DSLR Canon EOS 200D', 'merk' => 'Canon', 'spesifikasi' => '24.2MP, Lensa Kit 18-55mm, Tas & Baterai', 'jumlah_total' => 4, 'jumlah_tersedia' => 3, 'jumlah_dipinjam' => 1, 'jumlah_rusak' => 0, 'jumlah_hilang' => 0, 'kondisi' => 'baik', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'category_id' => 1, 'location_id' => 2, 'kode_barang' => 'INV-ELK-003', 'nama_barang' => 'Laptop ASUS VivoBook Pro', 'merk' => 'ASUS', 'spesifikasi' => 'Core i5 Gen 12, RAM 16GB, SSD 512GB', 'jumlah_total' => 12, 'jumlah_tersedia' => 10, 'jumlah_dipinjam' => 2, 'jumlah_rusak' => 0, 'jumlah_hilang' => 0, 'kondisi' => 'baik', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'category_id' => 5, 'location_id' => 1, 'kode_barang' => 'INV-ACR-001', 'nama_barang' => 'Speaker Portable Wireless 15 Inch', 'merk' => 'Huper', 'spesifikasi' => 'Bluetooth, 2 Mic Wireless, Baterai Rechargeable', 'jumlah_total' => 5, 'jumlah_tersedia' => 4, 'jumlah_dipinjam' => 1, 'jumlah_rusak' => 0, 'jumlah_hilang' => 0, 'kondisi' => 'baik', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'category_id' => 2, 'location_id' => 3, 'kode_barang' => 'INV-LAB-001', 'nama_barang' => 'Mikroskop Binokuler Olympus CX23', 'merk' => 'Olympus', 'spesifikasi' => 'Perbesaran 40x - 1000x, Lampu LED', 'jumlah_total' => 15, 'jumlah_tersedia' => 14, 'jumlah_dipinjam' => 0, 'jumlah_rusak' => 1, 'jumlah_hilang' => 0, 'kondisi' => 'baik', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 6, 'category_id' => 2, 'location_id' => 3, 'kode_barang' => 'INV-LAB-002', 'nama_barang' => 'Multimeter Digital Sanwa CD800a', 'merk' => 'Sanwa', 'spesifikasi' => 'Auto Range, Pengukur Tegangan & Hambatan', 'jumlah_total' => 20, 'jumlah_tersedia' => 18, 'jumlah_dipinjam' => 2, 'jumlah_rusak' => 0, 'jumlah_hilang' => 0, 'kondisi' => 'baik', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 7, 'category_id' => 4, 'location_id' => 2, 'kode_barang' => 'INV-JAR-001', 'nama_barang' => 'Router Mikrotik RB951Ui-2HnD', 'merk' => 'Mikrotik', 'spesifikasi' => '5 Port Fast Ethernet, Wireless 2.4GHz', 'jumlah_total' => 15, 'jumlah_tersedia' => 12, 'jumlah_dipinjam' => 3, 'jumlah_rusak' => 0, 'jumlah_hilang' => 0, 'kondisi' => 'baik', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 8, 'category_id' => 4, 'location_id' => 2, 'kode_barang' => 'INV-JAR-002', 'nama_barang' => 'Toolkit Jaringan (Crimping & LAN Tester)', 'merk' => 'Krisbow', 'spesifikasi' => 'Tang Crimping RJ45, LAN Tester, Striper', 'jumlah_total' => 10, 'jumlah_tersedia' => 10, 'jumlah_dipinjam' => 0, 'jumlah_rusak' => 0, 'jumlah_hilang' => 0, 'kondisi' => 'baik', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 9, 'category_id' => 3, 'location_id' => 4, 'kode_barang' => 'INV-OLG-001', 'nama_barang' => 'Bola Basket Molten GG7X', 'merk' => 'Molten', 'spesifikasi' => 'Size 7, Kulit Sintetis Standar FIBA', 'jumlah_total' => 12, 'jumlah_tersedia' => 11, 'jumlah_dipinjam' => 0, 'jumlah_rusak' => 1, 'jumlah_hilang' => 0, 'kondisi' => 'baik', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 10, 'category_id' => 5, 'location_id' => 1, 'kode_barang' => 'INV-ACR-002', 'nama_barang' => 'Layar Proyektor Tripod 70 Inch', 'merk' => 'ScreenView', 'spesifikasi' => 'Ukuran 178 x 178 cm, Matte White', 'jumlah_total' => 6, 'jumlah_tersedia' => 6, 'jumlah_dipinjam' => 0, 'jumlah_rusak' => 0, 'jumlah_hilang' => 0, 'kondisi' => 'baik', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 5. BORROWINGS
        $this->safeInsert('borrowings', [
            [
                'id' => 1,
                'kode_peminjaman' => 'PJM-202611-001',
                'user_id' => 4,
                'tanggal_pinjam' => $now->copy()->subDays(25)->format('Y-m-d'),
                'estimasi_kembali' => $now->copy()->subDays(22)->format('Y-m-d'),
                'tanggal_selesai' => $now->copy()->subDays(22)->format('Y-m-d H:i:s'),
                'keperluan' => 'Presentasi Workshop Kurikulum Merdeka di Aula Sekolah',
                'lokasi_penggunaan' => 'Aula Utama Gedung A',
                'status' => 'selesai',
                'created_at' => $now->copy()->subDays(26),
                'updated_at' => $now->copy()->subDays(22),
            ],
            [
                'id' => 2,
                'kode_peminjaman' => 'PJM-202611-002',
                'user_id' => 6,
                'tanggal_pinjam' => $now->copy()->subDays(14)->format('Y-m-d'),
                'estimasi_kembali' => $now->copy()->subDays(12)->format('Y-m-d'),
                'tanggal_selesai' => $now->copy()->subDays(12)->format('Y-m-d H:i:s'),
                'keperluan' => 'Dokumentasi Lomba Classmeeting OSIS',
                'lokasi_penggunaan' => 'Lapangan Utama Sekolah',
                'status' => 'selesai',
                'created_at' => $now->copy()->subDays(15),
                'updated_at' => $now->copy()->subDays(12),
            ],
            [
                'id' => 3,
                'kode_peminjaman' => 'PJM-202612-001',
                'user_id' => 7,
                'tanggal_pinjam' => $now->copy()->subDays(1)->format('Y-m-d'),
                'estimasi_kembali' => $now->copy()->addDays(2)->format('Y-m-d'),
                'tanggal_selesai' => null,
                'keperluan' => 'Praktikum Konfigurasi VLAN & Routing Kelas XI TKJ 2',
                'lokasi_penggunaan' => 'Ruang Kelas XI TKJ 2',
                'status' => 'sedang_dipinjam',
                'created_at' => $now->copy()->subDays(2),
                'updated_at' => $now->copy()->subDays(1),
            ],
            [
                'id' => 4,
                'kode_peminjaman' => 'PJM-202612-002',
                'user_id' => 5,
                'tanggal_pinjam' => $now->copy()->subDays(4)->format('Y-m-d'),
                'estimasi_kembali' => $now->copy()->subDays(1)->format('Y-m-d'),
                'tanggal_selesai' => null,
                'keperluan' => 'Praktikum Rangkaian Listrik Seri & Paralel',
                'lokasi_penggunaan' => 'Lab Fisika',
                'status' => 'sedang_dipinjam',
                'created_at' => $now->copy()->subDays(5),
                'updated_at' => $now->copy()->subDays(4),
            ],
            [
                'id' => 5,
                'kode_peminjaman' => 'PJM-202612-003',
                'user_id' => 8,
                'tanggal_pinjam' => $now->copy()->addDays(1)->format('Y-m-d'),
                'estimasi_kembali' => $now->copy()->addDays(3)->format('Y-m-d'),
                'tanggal_selesai' => null,
                'keperluan' => 'Produksi Video Profil Sekolah Ekstrakurikuler Sinematografi',
                'lokasi_penggunaan' => 'Lingkungan Sekolah',
                'status' => 'menunggu_persetujuan',
                'created_at' => $now->copy()->subHours(3),
                'updated_at' => $now->copy()->subHours(3),
            ],
            [
                'id' => 6,
                'kode_peminjaman' => 'PJM-202612-004',
                'user_id' => 4,
                'tanggal_pinjam' => $now->copy()->addDays(1)->format('Y-m-d'),
                'estimasi_kembali' => $now->copy()->addDays(2)->format('Y-m-d'),
                'tanggal_selesai' => null,
                'keperluan' => 'Uji Kompetensi Keahlian (UKK) Siswa Kelas XII RPL',
                'lokasi_penggunaan' => 'Lab Komputer 1',
                'status' => 'menunggu_persetujuan',
                'created_at' => $now->copy()->subHours(1),
                'updated_at' => $now->copy()->subHours(1),
            ],
        ]);

        // 6. BORROWING DETAILS
        $this->safeInsert('borrowing_details', [
            ['id' => 1, 'borrowing_id' => 1, 'item_id' => 1, 'jumlah_diminta' => 2, 'jumlah_disetujui' => 2, 'jumlah_diserahkan' => 2, 'jumlah_dikembalikan' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'borrowing_id' => 1, 'item_id' => 4, 'jumlah_diminta' => 1, 'jumlah_disetujui' => 1, 'jumlah_diserahkan' => 1, 'jumlah_dikembalikan' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'borrowing_id' => 2, 'item_id' => 2, 'jumlah_diminta' => 1, 'jumlah_disetujui' => 1, 'jumlah_diserahkan' => 1, 'jumlah_dikembalikan' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'borrowing_id' => 3, 'item_id' => 7, 'jumlah_diminta' => 3, 'jumlah_disetujui' => 3, 'jumlah_diserahkan' => 3, 'jumlah_dikembalikan' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'borrowing_id' => 3, 'item_id' => 3, 'jumlah_diminta' => 2, 'jumlah_disetujui' => 2, 'jumlah_diserahkan' => 2, 'jumlah_dikembalikan' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 6, 'borrowing_id' => 4, 'item_id' => 6, 'jumlah_diminta' => 2, 'jumlah_disetujui' => 2, 'jumlah_diserahkan' => 2, 'jumlah_dikembalikan' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 7, 'borrowing_id' => 4, 'item_id' => 1, 'jumlah_diminta' => 2, 'jumlah_disetujui' => 2, 'jumlah_diserahkan' => 2, 'jumlah_dikembalikan' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 8, 'borrowing_id' => 5, 'item_id' => 2, 'jumlah_diminta' => 1, 'jumlah_disetujui' => 0, 'jumlah_diserahkan' => 0, 'jumlah_dikembalikan' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 9, 'borrowing_id' => 6, 'item_id' => 3, 'jumlah_diminta' => 4, 'jumlah_disetujui' => 0, 'jumlah_diserahkan' => 0, 'jumlah_dikembalikan' => 0, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 7. APPROVALS
        $this->safeInsert('approvals', [
            ['id' => 1, 'borrowing_id' => 1, 'petugas_id' => 2, 'approved_by' => 2, 'keputusan' => 'disetujui', 'status' => 'disetujui', 'catatan' => 'Disetujui untuk kegiatan workshop sekolah.', 'waktu_keputusan' => $now->copy()->subDays(25), 'created_at' => $now->copy()->subDays(25), 'updated_at' => $now->copy()->subDays(25)],
            ['id' => 2, 'borrowing_id' => 2, 'petugas_id' => 2, 'approved_by' => 2, 'keputusan' => 'disetujui', 'status' => 'disetujui', 'catatan' => 'Harap jaga lensa kamera dengan baik.', 'waktu_keputusan' => $now->copy()->subDays(14), 'created_at' => $now->copy()->subDays(14), 'updated_at' => $now->copy()->subDays(14)],
            ['id' => 3, 'borrowing_id' => 3, 'petugas_id' => 1, 'approved_by' => 1, 'keputusan' => 'disetujui', 'status' => 'disetujui', 'catatan' => 'Disetujui untuk praktikum TKJ.', 'waktu_keputusan' => $now->copy()->subDays(1), 'created_at' => $now->copy()->subDays(1), 'updated_at' => $now->copy()->subDays(1)],
            ['id' => 4, 'borrowing_id' => 4, 'petugas_id' => 2, 'approved_by' => 2, 'keputusan' => 'disetujui', 'status' => 'disetujui', 'catatan' => 'Disetujui.', 'waktu_keputusan' => $now->copy()->subDays(4), 'created_at' => $now->copy()->subDays(4), 'updated_at' => $now->copy()->subDays(4)],
        ]);

        // 8. ACTIVITY LOGS
        $this->safeInsert('activity_logs', [
            ['id' => 1, 'user_id' => 1, 'action' => 'login', 'module' => 'auth', 'description' => 'Administrator masuk ke sistem InvenSekolah', 'ip_address' => '127.0.0.1', 'created_at' => $now->copy()->subMinutes(15), 'updated_at' => $now->copy()->subMinutes(15)],
            ['id' => 2, 'user_id' => 4, 'action' => 'create', 'module' => 'borrowing', 'description' => 'Mengajukan peminjaman baru PJM-202612-004 (Laptop ASUS VivoBook Pro)', 'ip_address' => '127.0.0.1', 'created_at' => $now->copy()->subHours(1), 'updated_at' => $now->copy()->subHours(1)],
            ['id' => 3, 'user_id' => 8, 'action' => 'create', 'module' => 'borrowing', 'description' => 'Mengajukan peminjaman baru PJM-202612-003 (Kamera DSLR Canon EOS 200D)', 'ip_address' => '127.0.0.1', 'created_at' => $now->copy()->subHours(3), 'updated_at' => $now->copy()->subHours(3)],
            ['id' => 4, 'user_id' => 2, 'action' => 'handover', 'module' => 'borrowing', 'description' => 'Menyerahkan barang peminjaman PJM-202612-001 kepada Nabila Putri Zahra', 'ip_address' => '127.0.0.1', 'created_at' => $now->copy()->subDays(1), 'updated_at' => $now->copy()->subDays(1)],
        ]);

        // 9. NOTIFICATIONS
        $this->safeInsert('app_notifications', [
            ['id' => 1, 'user_id' => 1, 'title' => 'Pengajuan Peminjaman Baru', 'message' => 'Budi Santoso, S.Pd mengajukan peminjaman Laptop ASUS VivoBook Pro (PJM-202612-004).', 'is_read' => 0, 'created_at' => $now->copy()->subHours(1), 'updated_at' => $now->copy()->subHours(1)],
            ['id' => 2, 'user_id' => 1, 'title' => 'Peminjaman Melewati Batas Waktu', 'message' => 'Peminjaman PJM-202612-002 oleh Dewi Lestari, S.Si telah melewati estimasi pengembalian.', 'is_read' => 0, 'created_at' => $now->copy()->subHours(4), 'updated_at' => $now->copy()->subHours(4)],
        ]);
    }

    private function safeInsert(string $table, array $rows): void
    {
        if (!Schema::hasTable($table)) {
            return;
        }

        $columnsInfo = Schema::getColumns($table);
        $validColumns = array_column($columnsInfo, 'name');

        foreach ($rows as $index => $row) {
            $filtered = array_intersect_key($row, array_flip($validColumns));

            // Isi otomatis kolom NOT NULL yang belum tercantum agar tidak gagal insert
            foreach ($columnsInfo as $col) {
                $colName = $col['name'];
                if ($col['auto_increment'] ?? false) {
                    continue;
                }
                if (!array_key_exists($colName, $filtered) && !($col['nullable'] ?? true) && ($col['default'] === null)) {
                    $type = strtolower($col['type_name'] ?? '');
                    if (str_contains($type, 'int') || str_contains($type, 'decimal') || str_contains($type, 'float')) {
                        $filtered[$colName] = 1;
                    } elseif (str_contains($type, 'date') || str_contains($type, 'time')) {
                        $filtered[$colName] = Carbon::now()->format('Y-m-d H:i:s');
                    } else {
                        $filtered[$colName] = strtoupper(substr($table, 0, 3)) . '-' . ($index + 1);
                    }
                }
            }

            DB::table($table)->insert($filtered);
        }
    }
}