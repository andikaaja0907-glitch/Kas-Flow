
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan KasFlow</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .header h2 {
            margin-bottom: 5px;
            color: #172554;
        }

        .header p {
            margin: 0;
        }

        .summary {
            width: 100%;
            margin-bottom: 20px;
        }

        .summary td {
            border: 1px solid #ddd;
            padding: 12px;
            width: 50%;
        }

        table.report {
            width: 100%;
            border-collapse: collapse;
        }

        table.report th,
        table.report td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }

        table.report th {
            background-color: #172554;
            color: white;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .footer {
            margin-top: 25px;
            text-align: right;
            font-size: 10px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>LAPORAN KEUANGAN KASFLOW</h2>
        <p>Laporan Pemasukan Kas Anggota</p>
        <p>Periode:
            {{ \Carbon\Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('F Y') }}
        </p>
    </div>

    <table class="summary">
        <tr>
            <td>
                <strong>Total Pemasukan</strong><br>
                Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
            </td>
            <td>
                <strong>Jumlah Transaksi Lunas</strong><br>
                {{ $jumlahTransaksi }} Transaksi
            </td>
        </tr>
    </table>

    <table class="report">
        <thead>
            <tr>
                <th>No</th>
                <th>Order ID</th>
                <th>Nama Anggota</th>
                <th>Nama Tagihan</th>
                <th>Nominal</th>
                <th>Metode Pembayaran</th>
                <th>Tanggal Pembayaran</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse($transaksis as $index => $transaksi)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $transaksi->order_id }}</td>
                    <td>{{ $transaksi->tagihan->anggota->nama ?? '-' }}</td>
                    <td>{{ $transaksi->tagihan->nama_tagihan ?? '-' }}</td>
                    <td>
                        Rp {{ number_format($transaksi->nominal, 0, ',', '.') }}
                    </td>
                    <td>{{ $transaksi->metode_pembayaran ?? '-' }}</td>
                    <td>
                        {{ $transaksi->tanggal_pembayaran
                            ? \Carbon\Carbon::parse($transaksi->tanggal_pembayaran)->format('d-m-Y H:i')
                            : '-' }}
                    </td>
                    <td>{{ $transaksi->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">
                        Tidak ada transaksi lunas pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ date('d-m-Y H:i') }}
        <br>
        KasFlow - Sistem Informasi Keuangan Kas
    </div>

</body>
</html>
