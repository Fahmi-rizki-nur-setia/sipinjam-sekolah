<?php

namespace App\Services;

use App\Enums\BorrowingStatus;
use App\Models\Approval;
use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use App\Models\Handover;
use App\Models\Item;
use App\Models\ItemReturn;
use App\Models\ReturnDetail;
use App\Models\StockMovement;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class BorrowingTransactionService
{
    public function __construct(
        protected AuditAndNotificationService $auditNotif
    ) {}

    public function submitBorrowing(User $user, array $data): Borrowing
    {
        return DB::transaction(function () use ($user, $data) {
            $kode = 'PJM-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

            $borrowing = Borrowing::create([
                'kode_peminjaman' => $kode,
                'user_id' => $user->id,
                'tanggal_pinjam' => $data['tanggal_pinjam'],
                'estimasi_kembali' => $data['estimasi_kembali'],
                'tujuan_peminjaman' => $data['tujuan_peminjaman'],
                'catatan_peminjam' => $data['catatan_peminjam'] ?? null,
                'status' => BorrowingStatus::MENUNGGU_PERSETUJUAN,
            ]);

            foreach ($data['items'] as $row) {
                $item = Item::lockForUpdate()->findOrFail($row['item_id']);

                if ($user->role === 'siswa' && !$item->boleh_dipinjam_siswa) {
                    throw new RuntimeException("Barang '{$item->nama_barang}' khusus untuk Guru/Staf.");
                }

                if ($row['jumlah'] > $item->jumlah_tersedia) {
                    throw new RuntimeException("Stok tersedia '{$item->nama_barang}' tidak mencukupi (Tersedia: {$item->jumlah_tersedia}).");
                }

                BorrowingDetail::create([
                    'borrowing_id' => $borrowing->id,
                    'item_id' => $item->id,
                    'jumlah_diminta' => $row['jumlah'],
                ]);
            }

            $this->auditNotif->log('Peminjaman', 'Pengajuan Peminjaman', "{$user->name} mengajukan peminjaman {$kode}");
            $this->auditNotif->notifyUser($user->id, 'Pengajuan Terkirim', "Pengajuan {$kode} berhasil dikirim.", 'info', route('borrowings.show', $borrowing));
            $this->auditNotif->notifyStaff('Pengajuan Peminjaman Baru', "{$user->name} mengajukan peminjaman {$kode}.", 'warning', route('borrowings.show', $borrowing));

            return $borrowing;
        });
    }

    public function processApproval(Borrowing $borrowing, User $petugas, string $keputusan, ?string $alasan, array $approvedQuantities = []): void
    {
        DB::transaction(function () use ($borrowing, $petugas, $keputusan, $alasan, $approvedQuantities) {
            $borrowing = Borrowing::lockForUpdate()->with('details.item')->findOrFail($borrowing->id);

            if ($borrowing->status !== BorrowingStatus::MENUNGGU_PERSETUJUAN) {
                throw new RuntimeException('Pengajuan ini sudah diproses sebelumnya.');
            }

            Approval::create([
                'borrowing_id' => $borrowing->id,
                'petugas_id' => $petugas->id,
                'keputusan' => $keputusan,
                'alasan_catatan' => $alasan,
                'waktu_keputusan' => now(),
            ]);

            if ($keputusan === 'ditolak') {
                $borrowing->update(['status' => BorrowingStatus::DITOLAK]);
                $this->auditNotif->log('Persetujuan', 'Penolakan Peminjaman', "Menolak {$borrowing->kode_peminjaman}: {$alasan}");
                $this->auditNotif->notifyUser($borrowing->user_id, 'Pengajuan Ditolak', "Pengajuan {$borrowing->kode_peminjaman} ditolak. Alasan: {$alasan}", 'danger', route('borrowings.show', $borrowing));
                return;
            }

            foreach ($borrowing->details as $detail) {
                $qtyApproved = (int) ($approvedQuantities[$detail->id] ?? $detail->jumlah_diminta);
                if ($qtyApproved < 1 || $qtyApproved > $detail->item->jumlah_tersedia) {
                    throw new RuntimeException("Jumlah disetujui untuk {$detail->item->nama_barang} melebihi stok.");
                }
                $detail->update(['jumlah_disetujui' => $qtyApproved]);
            }

            $borrowing->update(['status' => BorrowingStatus::SIAP_DIAMBIL]);
            $this->auditNotif->log('Persetujuan', 'Persetujuan Peminjaman', "Menyetujui {$borrowing->kode_peminjaman}");
            $this->auditNotif->notifyUser($borrowing->user_id, 'Pengajuan Disetujui', "Pengajuan {$borrowing->kode_peminjaman} disetujui dan siap diambil.", 'success', route('borrowings.show', $borrowing));
        });
    }

    public function processHandover(Borrowing $borrowing, User $petugas, array $data): void
    {
        DB::transaction(function () use ($borrowing, $petugas, $data) {
            $borrowing = Borrowing::lockForUpdate()->with('details')->findOrFail($borrowing->id);

            if (!in_array($borrowing->status, [BorrowingStatus::DISETUJUI, BorrowingStatus::SIAP_DIAMBIL])) {
                throw new RuntimeException('Status transaksi tidak valid untuk serah terima.');
            }

            Handover::create([
                'borrowing_id' => $borrowing->id,
                'petugas_id' => $petugas->id,
                'penerima_aktual' => $data['penerima_aktual'],
                'waktu_penyerahan' => now(),
                'catatan_kondisi_awal' => $data['catatan_kondisi_awal'] ?? null,
            ]);

            foreach ($borrowing->details as $detail) {
                $item = Item::lockForUpdate()->findOrFail($detail->item_id);
                $qtyAktual = (int) ($data['jumlah_aktual'][$detail->id] ?? $detail->jumlah_disetujui);

                if ($qtyAktual > $item->jumlah_tersedia) {
                    throw new RuntimeException("Stok {$item->nama_barang} tidak cukup saat penyerahan.");
                }

                $stokSebelum = $item->jumlah_tersedia;
                $item->decrement('jumlah_tersedia', $qtyAktual);
                $item->increment('jumlah_dipinjam', $qtyAktual);
                $detail->update(['jumlah_diserahkan' => $qtyAktual]);

                StockMovement::create([
                    'item_id' => $item->id,
                    'user_id' => $petugas->id,
                    'tipe_mutasi' => 'dipinjam',
                    'jumlah_perubahan' => -$qtyAktual,
                    'stok_tersedia_sebelum' => $stokSebelum,
                    'stok_tersedia_sesudah' => $item->fresh()->jumlah_tersedia,
                    'referensi_kode' => $borrowing->kode_peminjaman,
                    'keterangan' => "Diserahkan kepada {$data['penerima_aktual']}",
                ]);
            }

            $borrowing->update(['status' => BorrowingStatus::SEDANG_DIPINJAM]);
            $this->auditNotif->log('Penyerahan', 'Serah Terima Barang', "Menyerahkan barang untuk {$borrowing->kode_peminjaman}");
        });
    }

    public function processReturn(Borrowing $borrowing, User $petugas, array $data, ?string $fotoBuktiPath = null): ItemReturn
    {
        return DB::transaction(function () use ($borrowing, $petugas, $data, $fotoBuktiPath) {
            $borrowing = Borrowing::lockForUpdate()->with('details')->findOrFail($borrowing->id);

            if ($borrowing->status !== BorrowingStatus::SEDANG_DIPINJAM) {
                throw new RuntimeException('Transaksi ini tidak dalam status sedang dipinjam.');
            }

            $tglAktual = Carbon::parse($data['tanggal_kembali_aktual']);
            $isTerlambat = $tglAktual->gt($borrowing->estimasi_kembali);
            $hariTerlambat = $isTerlambat ? $borrowing->estimasi_kembali->diffInDays($tglAktual) : 0;

            $itemReturn = ItemReturn::create([
                'kode_pengembalian' => 'KMB-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
                'borrowing_id' => $borrowing->id,
                'petugas_id' => $petugas->id,
                'tanggal_kembali_aktual' => $tglAktual,
                'is_terlambat' => $isTerlambat,
                'hari_terlambat' => $hariTerlambat,
                'foto_bukti' => $fotoBuktiPath,
                'catatan_petugas' => $data['catatan_petugas'] ?? null,
            ]);

            foreach ($borrowing->details as $detail) {
                $input = $data['returns'][$detail->id] ?? null;
                if (!$input) continue;

                $baik = (int) ($input['jumlah_baik'] ?? 0);
                $rusakRingan = (int) ($input['jumlah_rusak_ringan'] ?? 0);
                $rusakBerat = (int) ($input['jumlah_rusak_berat'] ?? 0);
                $hilang = (int) ($input['jumlah_hilang'] ?? 0);

                $totalKembali = $baik + $rusakRingan + $rusakBerat + $hilang;
                if ($totalKembali === 0) continue;

                $sisa = $detail->jumlah_diserahkan - $detail->jumlah_dikembalikan;
                if ($totalKembali > $sisa) {
                    throw new RuntimeException("Jumlah pengembalian melebihi sisa barang yang dipinjam.");
                }

                ReturnDetail::create([
                    'return_id' => $itemReturn->id,
                    'borrowing_detail_id' => $detail->id,
                    'item_id' => $detail->item_id,
                    'jumlah_baik' => $baik,
                    'jumlah_rusak_ringan' => $rusakRingan,
                    'jumlah_rusak_berat' => $rusakBerat,
                    'jumlah_hilang' => $hilang,
                    'keterangan_kondisi' => $input['keterangan_kondisi'] ?? null,
                ]);

                $item = Item::lockForUpdate()->findOrFail($detail->item_id);
                $stokSebelum = $item->jumlah_tersedia;

                $item->decrement('jumlah_dipinjam', $totalKembali);

                if ($baik > 0) {
                    $item->increment('jumlah_tersedia', $baik);
                    StockMovement::create([
                        'item_id' => $item->id,
                        'user_id' => $petugas->id,
                        'tipe_mutasi' => 'dikembalikan_baik',
                        'jumlah_perubahan' => $baik,
                        'stok_tersedia_sebelum' => $stokSebelum,
                        'stok_tersedia_sesudah' => $item->fresh()->jumlah_tersedia,
                        'referensi_kode' => $itemReturn->kode_pengembalian,
                        'keterangan' => 'Pengembalian kondisi baik',
                    ]);
                }

                $totalRusak = $rusakRingan + $rusakBerat;
                if ($totalRusak > 0) {
                    $item->increment('jumlah_rusak', $totalRusak);
                    StockMovement::create([
                        'item_id' => $item->id,
                        'user_id' => $petugas->id,
                        'tipe_mutasi' => 'dikembalikan_rusak',
                        'jumlah_perubahan' => 0,
                        'stok_tersedia_sebelum' => $item->fresh()->jumlah_tersedia,
                        'stok_tersedia_sesudah' => $item->fresh()->jumlah_tersedia,
                        'referensi_kode' => $itemReturn->kode_pengembalian,
                        'keterangan' => "Dikembalikan rusak (Ringan: {$rusakRingan}, Berat: {$rusakBerat})",
                    ]);
                }

                if ($hilang > 0) {
                    $item->increment('jumlah_hilang', $hilang);
                    StockMovement::create([
                        'item_id' => $item->id,
                        'user_id' => $petugas->id,
                        'tipe_mutasi' => 'dilaporkan_hilang',
                        'jumlah_perubahan' => 0,
                        'stok_tersedia_sebelum' => $item->fresh()->jumlah_tersedia,
                        'stok_tersedia_sesudah' => $item->fresh()->jumlah_tersedia,
                        'referensi_kode' => $itemReturn->kode_pengembalian,
                        'keterangan' => "Dilaporkan hilang sejumlah {$hilang} unit",
                    ]);
                }

                $detail->increment('jumlah_dikembalikan', $totalKembali);
            }

            $semuaKembali = $borrowing->fresh()->details->every(fn ($d) => $d->jumlah_dikembalikan >= $d->jumlah_diserahkan);
            if ($semuaKembali) {
                $borrowing->update([
                    'status' => BorrowingStatus::SELESAI,
                    'tanggal_selesai' => $tglAktual,
                ]);
            }

            $this->auditNotif->log('Pengembalian', 'Proses Pengembalian', "Memproses pengembalian {$itemReturn->kode_pengembalian}");
            $this->auditNotif->notifyUser($borrowing->user_id, 'Pengembalian Dicatat', "Pengembalian {$itemReturn->kode_pengembalian} telah diproses petugas.", 'success', route('borrowings.show', $borrowing));

            return $itemReturn;
        });
    }
}
