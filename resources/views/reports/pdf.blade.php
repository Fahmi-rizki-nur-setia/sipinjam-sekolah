<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Laporan Inventaris Sekolah</title>
<style>body{font-family:sans-serif;font-size:12px} table{width:100%;border-collapse:collapse;margin-top:15px} th,td{border:1px solid #333;padding:6px;text-align:left} th{background:#e7f4f5}</style>
</head>
<body>
    <h2>LAPORAN {{ strtoupper($jenis) }} INVENTARIS SEKOLAH</h2>
    <p>Periode: {{ $start->format('d/m/Y') }} s/d {{ $end->format('d/m/Y') }}</p>
    <table>
        <thead><tr><th>Kode</th><th>Nama Barang</th><th>Kategori</th><th>Lokasi</th><th>Total</th><th>Tersedia</th><th>Dipinjam</th><th>Rusak</th></tr></thead>
        <tbody>
            @foreach($items as $i)
            <tr><td>{{ $i->kode_inventaris }}</td><td>{{ $i->nama_barang }}</td><td>{{ $i->category->nama_kategori }}</td><td>{{ $i->location->nama_lokasi }}</td><td>{{ $i->jumlah_total }}</td><td>{{ $i->jumlah_tersedia }}</td><td>{{ $i->jumlah_dipinjam }}</td><td>{{ $i->jumlah_rusak }}</td></tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
