<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekap Stock Produk Gudang</title>
    <style>
        /* ===== Reset kecil */
        * { box-sizing: border-box; }
        body { font-family: DejaVu Sans, Arial, Helvetica, sans-serif; font-size: 12px; color:#000; }

        /* ===== Header (logo kiri, judul tengah) */
        .header-wrap{
            width:100%;
            display:flex;
            align-items:center;
            gap:12px;
        }
        .logo{
            width:85px; height:70px; object-fit:contain;
            display:block;
        }
        .titles{
            flex:1;
            text-align:center;
            line-height:1.2;
        }
        .titles .company{ font-weight:700; font-size:18px; }
        .titles .report { font-weight:700; font-size:14px; margin-top:4px; }

        /* ===== Periode */
        .periode{
            text-align:center;
            font-weight:700;
            margin:6px 0 10px 0;
        }

        /* ===== Tabel utama */
        table { width:100%; border-collapse:collapse; }
        th, td {
            border: 2px solid #000;     /* border tebal semua sisi */
            padding: 6px;
            text-align: center;         /* rata tengah semua isi */
            vertical-align: middle;     /* align vertical tengah */
        }
        thead th{
            background:#f2f2f2;
            font-weight:700;
        }

        /* ===== Catatan footer tengah */
        .footer-note{
            text-align:center;
            font-style:italic;
            margin:14px 0 30px 0;
        }

        /* ===== Blok tanda tangan di kanan (G-I) */
        .signature{
            width:35%;
            margin-left:auto;   /* dorong ke kanan */
            text-align:center;
        }
        .signature .known{ margin-bottom:60px; } /* "Diketahui" + 4 baris (kurang-lebih) */
        .signature .line { margin-top:40px; }
        .signature .role{ font-weight:700; margin-top:6px; }
    </style>
</head>
<body>

    {{-- ===== Header: Logo kiri, Judul tengah ===== --}}
    <div class="header-wrap">
        @if(!empty($logoDataUri))
        <img class="logo" src="{{ $logoDataUri }}" alt="Logo">
        @else
        <div class="logo" style="font-size:10px;color:#555;">Logo</div>
        @endif
        <div class="titles">
            <div class="company">PT MENCARI CINTA SEJATI</div>
            <div class="report">Rekap Stock Produk Gudang</div>
        </div>
    </div>

    {{-- ===== Periode: start = data tertua, end = hari ini ===== --}}
    @php
        $firstDate = $products->isNotEmpty() ? \Carbon\Carbon::parse($products->min('created_at'))->format('d-m-Y') : '-';
        $todayDate = ($date ?? now()->format('d-m-Y'));
    @endphp
    <div class="periode">Periode : {{ $firstDate }} s.d {{ $todayDate }}</div>

    {{-- ===== Tabel: kolom Barang Masuk di-merge (colspan 3) ===== --}}
    <table>
        <thead>
            <tr>
                <th style="width:18%;">Name</th>
                <th style="width:8%;">Unit</th>
                <th style="width:16%;">Category</th>
                <th style="width:20%;">Description</th>
                <th style="width:8%;">Stock</th>
                <th style="width:14%;">Supplier</th>
                <th colspan="3" style="width:16%;">Barang Masuk</th> {{-- Header G–I merge --}}
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $p)
            <tr>
                <td>{{ $p->product_name }}</td>
                <td>{{ $p->unit }}</td>
                <td>{{ $p->type }}</td>
                <td>{{ $p->information }}</td>
                <td>{{ $p->qty }}</td>
                <td>{{ $p->producer }}</td>
                <td colspan="3">{{ \Carbon\Carbon::parse($p->created_at)->format('d-m-Y H:i') }}</td> {{-- Isi G–I merge --}}
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- ===== Catatan footer (tengah) ===== --}}
    <div class="footer-note">
        Data ini bersifat rahasia, tanggal cetak : {{ $todayDate }}
    </div>

    {{-- ===== Blok tanda tangan di kanan (dengan jarak 4 baris) ===== --}}
    <div class="signature">
        <div class="known">Diketahui</div>
        <div class="line">(....................................)</div>
        <div class="role">Kepala Logistik</div>
    </div>

</body>
</html>
