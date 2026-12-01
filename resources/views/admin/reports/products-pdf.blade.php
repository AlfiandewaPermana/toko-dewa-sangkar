<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Laporan Produk Toko Dewa Sangkar</title>

    <style>
        @page {
            margin: 30px 35px;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #333;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #72502b;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h1 {
            color: #72502b;
            margin: 0;
            font-size: 22px;
        }

        .header p {
            margin: 5px 0 0;
            color: #666;
        }

        .report-title {
            text-align: center;
            margin: 20px 0;
        }

        .report-title h2 {
            margin-bottom: 5px;
            font-size: 16px;
        }

        .info {
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th {
            background: #72502b;
            color: white;
            padding: 9px 6px;
            text-align: center;
            border: 1px solid #72502b;
        }

        table td {
            padding: 8px 6px;
            border: 1px solid #ccc;
        }

        .center {
            text-align: center;
        }

        .right {
            text-align: right;
        }

        .summary {
            margin-top: 18px;
            padding: 10px;
            background: #f5f1eb;
            border: 1px solid #ddd;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            color: #777;
            font-size: 9px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>TOKO DEWA SANGKAR</h1>
        <p>Company Profile dan Katalog Produk Sangkar Burung</p>
    </div>

    <div class="report-title">
        <h2>LAPORAN DATA PRODUK SANGKAR</h2>
        <p>Daftar produk Toko Dewa Sangkar</p>
    </div>

    <div class="info">
        <strong>Tanggal Cetak:</strong>
        {{ now()->format('d-m-Y H:i') }}

        <br>

        <strong>Dicetak Oleh:</strong>
        Administrator
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="25%">Nama Produk</th>
                <th width="20%">Kategori</th>
                <th width="18%">Harga</th>
                <th width="10%">Stok</th>
                <th width="12%">Status</th>
            </tr>
        </thead>

        <tbody>

            @forelse($products as $index => $product)

                <tr>
                    <td class="center">{{ $index + 1 }}</td>

                    <td>{{ $product->name }}</td>

                    <td class="center">
                        {{ $product->category?->name ?? '-' }}
                    </td>

                    <td class="right">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </td>

                    <td class="center">
                        {{ $product->stock }}
                    </td>

                    <td class="center">
                        {{ $product->status === 'active' ? 'Aktif' : 'Tidak Aktif' }}
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="6" class="center">
                        Belum ada data produk.
                    </td>
                </tr>

            @endforelse

        </tbody>
    </table>

    <div class="summary">
        <strong>Total Produk:</strong> {{ $products->count() }} produk

        <br>

        <strong>Total Stok:</strong> {{ $products->sum('stock') }} unit
    </div>

    <div class="footer">
        Dokumen ini dibuat secara otomatis oleh Sistem Administrasi
        Toko Dewa Sangkar.
        <br>
        &copy; 2026 Toko Dewa Sangkar. All rights reserved.
    </div>

</body>
</html>
