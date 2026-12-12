<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Produk SAGATA GADGET</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #333;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #222;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 22px;
            letter-spacing: 2px;
        }

        .header p {
            margin: 5px 0;
            color: #666;
        }

        .info {
            margin-bottom: 20px;
        }

        .summary {
            margin-bottom: 20px;
            width: 100%;
        }

        .summary td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }

        .summary h2 {
            margin: 5px 0;
            font-size: 20px;
        }

        table.products {
            width: 100%;
            border-collapse: collapse;
        }

        table.products th {
            background: #263238;
            color: white;
            padding: 10px;
        }

        table.products td {
            border: 1px solid #ddd;
            padding: 8px;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
            color: #777;
            font-size: 10px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>SAGATA GADGET</h1>
        <p>Pusat Informasi dan Koleksi Gadget</p>
        <p>LAPORAN DATA PRODUK</p>
    </div>

    <div class="info">
        <strong>Tanggal Laporan:</strong>
        {{ date('d-m-Y') }}
    </div>

    <table class="summary">
        <tr>
            <td>
                Total Produk
                <h2>{{ $totalProduk }}</h2>
            </td>
            <td>
                Total Stok
                <h2>{{ $totalStok }}</h2>
            </td>
        </tr>
    </table>

    <h3>Daftar Produk</h3>

    <table class="products">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse($products as $product)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category }}</td>
                    <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>{{ $product->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;">
                        Belum ada data produk.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak otomatis oleh sistem SAGATA GADGET.
    </div>

</body>
</html>
