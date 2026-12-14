<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Claim - FoodRescue</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 30px;
            background: #f4f7f5;
            font-family: Arial, sans-serif;
            color: #26352b;
        }

        .container {
            max-width: 850px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(0,0,0,.05);
        }

        .header-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 20px;
        }

        h1 { color: #237a45; margin: 0 0 6px; }

        .subtitle { margin: 0; color: #77847b; font-size: 14px; }

        .ticket-box {
            background: #f1f6f1;
            border: 1.5px dashed #237a45;
            padding: 12px 18px;
            border-radius: 10px;
            text-align: right;
        }

        .ticket-box small {
            display: block;
            font-size: 11px;
            color: #5b6d60;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 4px;
        }

        .ticket-box strong {
            font-family: monospace;
            font-size: 20px;
            color: #174d35;
        }

        /* BANNER PANDUAN STATUS */
        .status-banner {
            padding: 15px 18px;
            border-radius: 10px;
            margin-bottom: 22px;
            font-size: 14px;
            line-height: 1.6;
        }

        .banner-pending { background: #fff8e5; border-left: 4px solid #e9b949; color: #795a19; }
        .banner-approved { background: #e8f5e9; border-left: 4px solid #237a45; color: #174d35; }
        .banner-completed { background: #eef4ff; border-left: 4px solid #0d6efd; color: #084298; }
        .banner-rejected { background: #fdeaea; border-left: 4px solid #dc3545; color: #842029; }

        .detail {
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }

        .detail strong {
            display: block;
            margin-bottom: 6px;
            color: #6b776e;
            font-size: 13px;
        }

        .detail span { font-size: 15px; color: #26352b; }

        .status {
            display: inline-block;
            padding: 6px 13px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 13px;
        }

        .status.pending { background: #fff3cd; color: #856404; }
        .status.approved { background: #d1e7dd; color: #0f5132; }
        .status.rejected { background: #f8d7da; color: #842029; }
        .status.completed { background: #cfe2ff; color: #084298; }

        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .btn {
            display: inline-block;
            padding: 11px 17px;
            border-radius: 8px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
        }

        .back { background: #e8ece9; color: #333; }
        .edit { background: #237a45; color: white; }

        @media (max-width: 600px) {
            body { padding: 15px; }
            .container { padding: 20px; }
            .ticket-box { text-align: left; width: 100%; }
        }
    </style>
</head>
<body>

@php
    $isBuyer = (int) $claim->user_id === (int) auth()->id();
    $merchant = $claim->foodSurplus->merchant ?? null;
    $ticketCode = '#CLM-' . str_pad($claim->id, 4, '0', STR_PAD_LEFT);
@endphp

<div class="container">
    <div class="header-row">
        <div>
            <h1>Detail Claim</h1>
            <p class="subtitle">Informasi lengkap transaksi & pengambilan makanan surplus.</p>
        </div>

        <div class="ticket-box">
            <small>Kode Bukti Klaim</small>
            <strong>{{ $ticketCode }}</strong>
        </div>
    </div>

    {{-- PANDUAN ALUR TRANSAKSI BERDASARKAN STATUS --}}
    @if($claim->status === 'pending')
        <div class="status-banner banner-pending">
            ⏳ <strong>Menunggu Persetujuan Merchant:</strong> Pengajuan sedang ditinjau oleh toko. Makanan baru bisa diambil setelah status berubah menjadi <em>Approved</em>.
        </div>
    @elseif($claim->status === 'approved')
        <div class="status-banner banner-approved">
            ✅ <strong>Siap Diambil!</strong> Tunjukkan kode bukti <strong>{{ $ticketCode }}</strong> kepada pihak toko saat mengambil makanan di alamat yang tertera di bawah.
        </div>
    @elseif($claim->status === 'completed')
        <div class="status-banner banner-completed">
            🎉 <strong>Transaksi Selesai:</strong> Makanan surplus telah diserahkan dan diterima dengan baik. Terima kasih sudah ikut mengurangi pemborosan makanan!
        </div>
    @elseif($claim->status === 'rejected')
        <div class="status-banner banner-rejected">
            ❌ <strong>Pengajuan Ditolak:</strong> Maaf, merchant tidak dapat memproses klaim ini. Silakan cari makanan surplus lainnya di katalog.
        </div>
    @endif

    <div class="detail">
        <strong>Status Transaksi</strong>
        <span class="status {{ $claim->status }}">{{ ucfirst($claim->status) }}</span>
    </div>

    <div class="detail">
        <strong>Nama Penerima</strong>
        <span>{{ $claim->user->name ?? '-' }}</span>
    </div>

    <div class="detail">
        <strong>Makanan Surplus</strong>
        <span>{{ $claim->foodSurplus->food_name ?? '-' }} ({{ $claim->quantity }} porsi)</span>
    </div>

    @if(!empty($claim->foodSurplus->expired_at))
        <div class="detail">
            <strong>Batas Kedaluwarsa Makanan</strong>
            <span>{{ \Carbon\Carbon::parse($claim->foodSurplus->expired_at)->format('d-m-Y H:i') }}</span>
        </div>
    @endif

    <div class="detail">
        <strong>Merchant / Toko Penyedia</strong>
        <span>{{ $merchant->merchant_name ?? '-' }}</span>
    </div>

    @if(!empty($merchant->address))
        <div class="detail">
            <strong>Alamat Pengambilan</strong>
            <span>📍 {{ $merchant->address }}</span>
        </div>
    @endif

    @if(!empty($merchant->phone))
        <div class="detail">
            <strong>Kontak Merchant</strong>
            <span>📞 {{ $merchant->phone }}</span>
        </div>
    @endif

    <div class="detail">
        <strong>Catatan Pengajuan</strong>
        <span>{{ $claim->notes ?: 'Tidak ada catatan.' }}</span>
    </div>

    <div class="detail">
        <strong>Tanggal Pengajuan</strong>
        <span>{{ $claim->created_at->format('d-m-Y H:i') }}</span>
    </div>

    <div class="actions">
        <a href="{{ route('claims.index') }}" class="btn back">
            ← Kembali ke Data Claim
        </a>

        @if($isBuyer && $claim->status === 'pending')
            <a href="{{ route('claims.edit', $claim->id) }}" class="btn edit">
                Edit Claim
            </a>
        @endif
    </div>
</div>

</body>
</html>