<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Claim - FoodRescue</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            background: #f4f7f5;
            font-family: Arial, sans-serif;
            color: #26352b;
        }

        .container {
            max-width: 1300px;
            margin: auto;
            padding: 28px;
            background: white;
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(0,0,0,.05);
        }

        h1 {
            color: #237a45;
            margin-top: 0;
        }

        .description {
            color: #77847b;
            margin-bottom: 25px;
        }

        .top-actions {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 22px;
        }

        .btn {
            display: inline-block;
            padding: 9px 12px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-add {
            background: #237a45;
            color: white;
        }

        .btn-back {
            background: #e8ece9;
            color: #333;
        }

        .btn-detail {
            background: #e8f0fe;
            color: #2458a6;
        }

        .btn-edit {
            background: #fff3cd;
            color: #856404;
        }

        .btn-delete,
        .btn-reject {
            background: #dc3545;
            color: white;
        }

        .btn-approve {
            background: #237a45;
            color: white;
        }

        .btn-complete {
            background: #0d6efd;
            color: white;
        }

        .btn:hover {
            opacity: .85;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 7px;
            margin-bottom: 18px;
        }

        .success {
            background: #e8f5e9;
            color: #237a45;
        }

        .error {
            background: #fdeaea;
            color: #b42318;
        }

        .table-wrapper {
            overflow-x: auto;
            border: 1px solid #edf0ed;
            border-radius: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1120px;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
            font-size: 14px;
        }

        th {
            background: #e8f4ec;
            color: #237a45;
            font-size: 13px;
        }

        tr:hover {
            background: #fafcfb;
        }

        .claim-code {
            display: inline-block;
            background: #f1f5f3;
            color: #26352b;
            border: 1px solid #dce5df;
            padding: 4px 8px;
            border-radius: 6px;
            font-family: monospace;
            font-size: 12px;
            font-weight: bold;
        }

        .sub-info {
            color: #7b877e;
            font-size: 12px;
            margin-top: 4px;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: capitalize;
        }

        .pending {
            background: #fff3cd;
            color: #856404;
        }

        .approved {
            background: #d1e7dd;
            color: #0f5132;
        }

        .rejected {
            background: #f8d7da;
            color: #842029;
        }

        .completed {
            background: #cfe2ff;
            color: #084298;
        }

        .action-buttons {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            align-items: center;
        }

        .action-buttons form {
            margin: 0;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #77847b;
        }

        .role-note {
            display: inline-block;
            margin-top: 5px;
            padding: 2px 7px;
            border-radius: 5px;
            font-size: 11px;
            font-weight: bold;
        }

        .role-buyer {
            background: #e8f5e9;
            color: #237a45;
        }

        .role-merchant {
            background: #fff4d6;
            color: #8a6200;
        }

        .pagination {
            margin-top: 20px;
        }

        /* MODAL KONFIRMASI */
        .confirm-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 30, 20, .58);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            z-index: 9999;
            backdrop-filter: blur(4px);
        }

        .confirm-overlay.active {
            display: flex;
        }

        .confirm-modal {
            width: 100%;
            max-width: 410px;
            background: white;
            border-radius: 18px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0,0,0,.2);
            animation: modalAppear .2s ease;
        }

        @keyframes modalAppear {
            from {
                opacity: 0;
                transform: translateY(15px) scale(.97);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .confirm-icon {
            width: 68px;
            height: 68px;
            margin: 0 auto 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            background: #fff3cd;
        }

        .confirm-icon.danger {
            background: #fdeaea;
        }

        .confirm-icon.success {
            background: #e8f5e9;
        }

        .confirm-modal h2 {
            margin: 0 0 10px;
            color: #26352b;
            font-size: 21px;
        }

        .confirm-modal p {
            color: #6b756e;
            font-size: 14px;
            line-height: 1.7;
            margin: 0 0 25px;
        }

        .confirm-actions {
            display: flex;
            gap: 10px;
        }

        .confirm-actions button {
            flex: 1;
            border: none;
            padding: 13px;
            border-radius: 9px;
            font-weight: bold;
            cursor: pointer;
            font-size: 14px;
            transition: .2s;
        }

        .confirm-actions button:hover {
            opacity: .85;
            transform: translateY(-1px);
        }

        .confirm-cancel {
            background: #edf1ee;
            color: #46534a;
        }

        .confirm-submit {
            background: #237a45;
            color: white;
        }

        .confirm-submit.danger {
            background: #dc3545;
        }

        .confirm-submit:disabled {
            opacity: .6;
            cursor: not-allowed;
        }

        @media(max-width: 600px) {
            body {
                padding: 12px;
            }

            .container {
                padding: 16px;
            }

            .confirm-modal {
                padding: 25px 20px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Data Claim</h1>

    <p class="description">
        Pantau pengajuan makanan milikmu dan klaim yang masuk ke tokomu.
    </p>

    @if(session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="top-actions">

        <a href="{{ route('dashboard') }}" class="btn btn-back">
            Kembali ke Dashboard
        </a>

        <a href="{{ route('claims.create') }}" class="btn btn-add">
            + Buat Claim
        </a>

    </div>

    <div class="table-wrapper">

        <table>

            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Klaim</th>
                    <th>Penerima</th>
                    <th>Makanan</th>
                    <th>Merchant</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($claims as $claim)

                    @php
                        $isBuyer = (int) $claim->user_id === (int) auth()->id();

                        $isMerchantOwner =
                            $claim->foodSurplus &&
                            $claim->foodSurplus->merchant &&
                            (int) $claim->foodSurplus->merchant->user_id === (int) auth()->id();
                    @endphp

                    <tr>

                        <td>
                            {{ $claims->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <span class="claim-code">
                                #CLM-{{ str_pad($claim->id, 4, '0', STR_PAD_LEFT) }}
                            </span>
                        </td>

                        <td>
                            <strong>{{ $claim->user->name ?? '-' }}</strong>

                            @if($isBuyer)
                                <div>
                                    <span class="role-note role-buyer">Klaim Saya</span>
                                </div>
                            @elseif($isMerchantOwner)
                                <div>
                                    <span class="role-note role-merchant">Klaim Masuk</span>
                                </div>
                            @endif
                        </td>

                        <td>
                            <strong>{{ $claim->foodSurplus->food_name ?? '-' }}</strong>
                        </td>

                        <td>
                            <strong>{{ $claim->foodSurplus->merchant->merchant_name ?? '-' }}</strong>
                            @if(!empty($claim->foodSurplus->merchant->address))
                                <div class="sub-info">
                                    📍 {{ \Illuminate\Support\Str::limit($claim->foodSurplus->merchant->address, 35) }}
                                </div>
                            @endif
                        </td>

                        <td>
                            {{ $claim->quantity }} porsi
                        </td>

                        <td>
                            <span class="status {{ $claim->status }}">
                                {{ ucfirst($claim->status) }}
                            </span>
                        </td>

                        <td>
                            {{ $claim->created_at->format('d-m-Y') }}
                        </td>

                        <td>

                            <div class="action-buttons">

                                <a href="{{ route('claims.show', $claim->id) }}"
                                   class="btn btn-detail">
                                    Detail
                                </a>

                                {{-- Pembeli hanya mengedit klaim miliknya --}}
                                @if($isBuyer && $claim->status === 'pending')

                                    <a href="{{ route('claims.edit', $claim->id) }}"
                                       class="btn btn-edit">
                                        Edit
                                    </a>

                                @endif

                                {{-- Pemilik toko mengelola klaim yang masuk --}}
                                @if($isMerchantOwner && $claim->status === 'pending')

                                    <form action="{{ route('claims.updateStatus', $claim->id) }}"
                                          method="POST"
                                          data-confirm-type="approve"
                                          data-confirm-message="Yakin ingin menyetujui pengajuan klaim ini?">

                                        @csrf
                                        @method('PATCH')

                                        <input type="hidden" name="status" value="approved">

                                        <button type="submit" class="btn btn-approve">
                                            Setujui
                                        </button>

                                    </form>

                                    <form action="{{ route('claims.updateStatus', $claim->id) }}"
                                          method="POST"
                                          data-confirm-type="reject"
                                          data-confirm-message="Yakin ingin menolak pengajuan klaim ini?">

                                        @csrf
                                        @method('PATCH')

                                        <input type="hidden" name="status" value="rejected">

                                        <button type="submit" class="btn btn-reject">
                                            Tolak
                                        </button>

                                    </form>

                                @endif

                                {{-- Pemilik toko menyelesaikan klaim yang disetujui --}}
                                @if($isMerchantOwner && $claim->status === 'approved')

                                    <form action="{{ route('claims.updateStatus', $claim->id) }}"
                                          method="POST"
                                          data-confirm-type="complete"
                                          data-confirm-message="Tandai klaim ini sebagai selesai?">

                                        @csrf
                                        @method('PATCH')

                                        <input type="hidden" name="status" value="completed">

                                        <button type="submit" class="btn btn-complete">
                                            Selesai
                                        </button>

                                    </form>

                                @endif

                                {{-- Pembeli hanya menghapus klaim miliknya yang belum disetujui --}}
                                @if($isBuyer && in_array($claim->status, ['pending', 'rejected']))

                                    <form action="{{ route('claims.destroy', $claim->id) }}"
                                          method="POST"
                                          data-confirm-type="delete"
                                          data-confirm-message="Yakin ingin menghapus klaim ini? Tindakan ini tidak dapat dibatalkan.">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-delete">
                                            Hapus
                                        </button>

                                    </form>

                                @endif

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="9" class="empty">
                            Belum ada pengajuan Claim untuk akun ini.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="pagination">
        {{ $claims->links() }}
    </div>

</div>


<!-- MODAL KONFIRMASI -->
<div class="confirm-overlay" id="confirmOverlay">

    <div class="confirm-modal">

        <div class="confirm-icon" id="confirmIcon">
            ⚠️
        </div>

        <h2 id="confirmTitle">
            Konfirmasi Tindakan
        </h2>

        <p id="confirmMessage">
            Apakah kamu yakin ingin melanjutkan?
        </p>

        <div class="confirm-actions">

            <button type="button"
                    class="confirm-cancel"
                    id="confirmCancel">
                Batal
            </button>

            <button type="button"
                    class="confirm-submit"
                    id="confirmSubmit">
                Ya, Lanjutkan
            </button>

        </div>

    </div>

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const overlay = document.getElementById('confirmOverlay');
    const message = document.getElementById('confirmMessage');
    const title = document.getElementById('confirmTitle');
    const icon = document.getElementById('confirmIcon');
    const cancel = document.getElementById('confirmCancel');
    const submit = document.getElementById('confirmSubmit');

    let pendingForm = null;

    // Membuka modal ketika form tindakan dikirim
    document.querySelectorAll('form[data-confirm-type]').forEach(form => {

        form.addEventListener('submit', function (event) {

            if (form.dataset.confirmed === 'true') {
                return;
            }

            event.preventDefault();

            pendingForm = form;

            const type = form.dataset.confirmType;
            message.textContent = form.dataset.confirmMessage;

            // Atur tampilan sesuai tindakan
            icon.className = 'confirm-icon';
            submit.className = 'confirm-submit';

            if (type === 'approve') {

                title.textContent = 'Setujui Klaim?';
                icon.textContent = '✓';
                icon.classList.add('success');
                submit.textContent = 'Ya, Setujui';

            } else if (type === 'reject') {

                title.textContent = 'Tolak Klaim?';
                icon.textContent = '✕';
                icon.classList.add('danger');
                submit.textContent = 'Ya, Tolak';
                submit.classList.add('danger');

            } else if (type === 'delete') {

                title.textContent = 'Hapus Klaim?';
                icon.textContent = '🗑';
                icon.classList.add('danger');
                submit.textContent = 'Ya, Hapus';
                submit.classList.add('danger');

            } else if (type === 'complete') {

                title.textContent = 'Selesaikan Klaim?';
                icon.textContent = '✓';
                icon.classList.add('success');
                submit.textContent = 'Ya, Selesaikan';

            }

            overlay.classList.add('active');

        });

    });


    // Membatalkan tindakan
    function closeModal() {
        overlay.classList.remove('active');
        pendingForm = null;
    }

    cancel.addEventListener('click', closeModal);


    // Melanjutkan tindakan setelah konfirmasi
    submit.addEventListener('click', function () {

        if (!pendingForm) {
            return;
        }

        const form = pendingForm;

        pendingForm = null;
        overlay.classList.remove('active');

        form.dataset.confirmed = 'true';

        form.requestSubmit();

    });


    // Tutup jika klik area luar modal
    overlay.addEventListener('click', function (event) {

        if (event.target === overlay) {
            closeModal();
        }

    });


    // Tutup modal dengan tombol Escape
    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape' && overlay.classList.contains('active')) {
            closeModal();
        }

    });

});
</script>

</body>
</html>