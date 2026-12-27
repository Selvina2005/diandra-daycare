@php
    $bankList = collect($banks ?? [
        ['code' => 'bca',     'name' => 'Bank BCA'],
        ['code' => 'bni',     'name' => 'Bank BNI'],
        ['code' => 'bri',     'name' => 'Bank BRI'],
        ['code' => 'mandiri', 'name' => 'Bank Mandiri'],
        ['code' => 'permata', 'name' => 'Bank Permata'],
        ['code' => 'cimb',    'name' => 'CIMB Niaga'],
    ])->map(function ($b) {
        $row = is_array($b) ? $b : (array) $b;
        return [
            'code' => (string) ($row['code'] ?? ''),
            'name' => (string) ($row['name'] ?? ''),
        ];
    })->filter(fn ($b) => $b['code'] !== '' && $b['name'] !== '')->values();

    $bankAktif = (string) ($selectedBank ?? ($bankList->first()['code'] ?? 'bca'));
    $namaBankAktif = $bankList->firstWhere('code', $bankAktif)['name']
        ?? ($bankList->first()['name'] ?? 'Bank BCA');
@endphp

<div id="modal-pilih-bank"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-[2px] px-4"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modal-bank-title"
     onclick="tutupModalBankBackdrop(event)">
    <div class="w-full max-w-md bg-white rounded-3xl border-t-4 border-[#D84F7D] shadow-2xl p-6">

        {{-- HEADER POPUP --}}
        <div class="flex items-center justify-between gap-3 pb-4 border-b border-dashed border-slate-200">
            <div class="flex items-center gap-3">
                <button type="button"
                        onclick="tutupModalBank()"
                        class="text-slate-600 hover:text-[#D84F7D] transition"
                        title="Tutup">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
                <div>
                    <h2 id="modal-bank-title" class="text-sm font-extrabold text-slate-800">
                        Transfer Bank (Virtual Account)
                    </h2>
                    <p id="modal-sub-bank-label" class="text-[11px] text-slate-400">
                        {{ $namaBankAktif }}
                    </p>
                </div>
            </div>

            <span class="w-5 h-5 rounded bg-[#D84F7D] text-white flex items-center justify-center text-xs">
                ✓
            </span>
        </div>

        {{-- DAFTAR BANK --}}
        <p class="text-xs text-slate-500 mt-4 mb-2">
            Pilih bank untuk pembayaran Virtual Account.
        </p>

        <div class="divide-y divide-slate-100 max-h-72 overflow-y-auto">
            @foreach ($bankList as $bank)
                @php $isActive = $bank['code'] === $bankAktif; @endphp
                <button type="button"
                        data-code="{{ $bank['code'] }}"
                        data-name="{{ $bank['name'] }}"
                        onclick="pilihBankDiModal(this)"
                        class="modal-bank-option w-full py-3.5 px-2 flex items-center justify-between text-left text-xs transition hover:bg-[#FDF5F8] {{ $isActive ? 'font-bold text-slate-800' : 'text-slate-600' }}">
                    <span>{{ $bank['name'] }}</span>
                    <span class="modal-bank-check text-[#D84F7D] text-sm {{ $isActive ? '' : 'hidden' }}">✓</span>
                </button>
            @endforeach
        </div>

        <button type="button"
                onclick="konfirmasiBankModal()"
                class="mt-6 w-full bg-[#D84F7D] hover:bg-[#C43E6D] text-white text-xs font-extrabold py-3.5 rounded-xl shadow-sm transition">
            Konfirmasi
        </button>

        <p class="text-[10px] text-center text-slate-400 mt-4">
            Pembayaran diproses melalui Midtrans.
        </p>
    </div>
</div>

<script>
    let draftBankCode = document.getElementById('bank-pembayaran')?.value || @json($bankAktif);
    let draftBankName = document.getElementById('selected-bank-label')?.textContent?.trim() || @json($namaBankAktif);

    function sinkronTampilanBankModal(code) {
        document.querySelectorAll('.modal-bank-option').forEach(btn => {
            const active = btn.dataset.code === code;
            btn.classList.toggle('font-bold', active);
            btn.classList.toggle('text-slate-800', active);
            btn.classList.toggle('text-slate-600', !active);
            btn.querySelector('.modal-bank-check')?.classList.toggle('hidden', !active);
        });
    }

    function bukaModalBank() {
        const modal = document.getElementById('modal-pilih-bank');
        if (!modal) return;

        draftBankCode = document.getElementById('bank-pembayaran')?.value || draftBankCode;
        draftBankName = document.getElementById('selected-bank-label')?.textContent?.trim() || draftBankName;

        const subLabel = document.getElementById('modal-sub-bank-label');
        if (subLabel) subLabel.textContent = draftBankName;
        sinkronTampilanBankModal(draftBankCode);

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function tutupModalBank() {
        const modal = document.getElementById('modal-pilih-bank');
        if (!modal) return;

        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function tutupModalBankBackdrop(event) {
        if (event.target.id === 'modal-pilih-bank') {
            tutupModalBank();
        }
    }

    function pilihBankDiModal(el) {
        draftBankCode = el.dataset.code;
        draftBankName = el.dataset.name;
        const subLabel = document.getElementById('modal-sub-bank-label');
        if (subLabel) subLabel.textContent = draftBankName;
        sinkronTampilanBankModal(draftBankCode);
    }

    function konfirmasiBankModal() {
        const inputBank = document.getElementById('bank-pembayaran');
        const labelBank = document.getElementById('selected-bank-label');
        const codeBank  = document.getElementById('selected-bank-code');

        if (inputBank) inputBank.value = draftBankCode;
        if (labelBank) labelBank.textContent = draftBankName;
        if (codeBank)  codeBank.textContent = draftBankCode;

        tutupModalBank();
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') tutupModalBank();
    });
</script>