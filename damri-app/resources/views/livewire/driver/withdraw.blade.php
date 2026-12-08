<div class="position-relative">
    <!-- Header Moved Contextually -->

    <!-- Saldo Info -->
    <div class="mb-4">
        <div class="fw-bold text-dark mb-1">Saldo:</div>
        <div class="fs-4 fw-bold text-dark">Rp {{ number_format($saldo, 0, ',', '.') }}</div>
    </div>

    <!-- Main Card -->
    <div class="border border-2 border-primary border-opacity-75 rounded-4 p-4 mb-4 bg-light bg-opacity-50" 
         style="min-height: 70vh; border-color: #3949ab !important;">
        
        <!-- Amount Input -->
        <div class="mb-4">
            <label class="fw-bold text-dark mb-2">Kamu mau tarik berapa?</label>
            <div class="position-relative">
                <input type="text" wire:model.live="amount" class="form-control rounded-3 py-2 px-3 border-2 border-primary border-opacity-75" 
                       placeholder="Rp 0,-" style="border-color: #3949ab !important;">
                @error('amount') <span class="text-danger small fw-bold d-block mt-1">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Method Selection -->
        <div class="mb-4">
            <label class="fw-bold text-dark mb-2">Mau dikirim ke mana?</label>
            <div class="border border-2 border-primary border-opacity-75 rounded-3 bg-white overflow-hidden" style="border-color: #3949ab !important;">
                
                <!-- Gopay Option -->
                <div class="p-3 d-flex align-items-center cursor-pointer border-bottom" wire:click="selectMethod('gopay')" style="cursor: pointer;">
                    <div class="rounded-circle border border-2 border-primary me-3 d-flex align-items-center justify-content-center" 
                         style="width: 24px; height: 24px; border-color: #3949ab !important;">
                        @if($method == 'gopay')
                            <div class="bg-primary rounded-circle" style="width: 14px; height: 14px; background-color: #3949ab !important;"></div>
                        @endif
                    </div>
                    <span class="fw-bold text-dark small">Gopay</span>
                </div>

                <!-- Bank Option -->
                <div class="p-3 d-flex align-items-center cursor-pointer" wire:click="selectMethod('bank')" style="cursor: pointer;">
                    <div class="rounded-circle border border-2 border-primary me-3 d-flex align-items-center justify-content-center" 
                         style="width: 24px; height: 24px; border-color: #3949ab !important;">
                        @if($method == 'bank')
                            <div class="bg-primary rounded-circle" style="width: 14px; height: 14px; background-color: #3949ab !important;"></div>
                        @endif
                    </div>
                    <span class="fw-bold text-dark small">Rekening Bank</span>
                </div>
            </div>
        </div>

        <!-- Dynamic Inputs -->
        @if($method == 'gopay')
            <div class="mb-4 animate-fade-in">
                <label class="fw-bold text-dark mb-2">Nomor Gopaymu?</label>
                <input type="text" wire:model.live="gopayNumber" class="form-control rounded-3 py-2 border-2 border-primary border-opacity-75" 
                       placeholder="Masukkan Nomor Gopaymu" style="border-color: #3949ab !important;">
                @error('gopayNumber') <span class="text-danger small fw-bold d-block mt-1">{{ $message }}</span> @enderror
            </div>
        @elseif($method == 'bank')
            <div class="animate-fade-in">
                <div class="mb-4">
                    <label class="fw-bold text-dark mb-2">Nama Bank Tujuan</label>
                    <input type="text" wire:model.live="bankName" class="form-control rounded-3 py-2 border-2 border-primary border-opacity-75" 
                           placeholder="Masukkan Nama Bank Tujuan punya mu" style="border-color: #3949ab !important;">
                    @error('bankName') <span class="text-danger small fw-bold d-block mt-1">{{ $message }}</span> @enderror
                </div>
                <div class="mb-4">
                    <label class="fw-bold text-dark mb-2">Nomor Rekening Bankmu?</label>
                    <input type="text" wire:model.live="accountNumber" class="form-control rounded-3 py-2 border-2 border-primary border-opacity-75" 
                           placeholder="Masukkan Nomor Rekening Bankmu" style="border-color: #3949ab !important;">
                    @error('accountNumber') <span class="text-danger small fw-bold d-block mt-1">{{ $message }}</span> @enderror
                </div>
            </div>
        @endif

        <!-- Spacer for push button to bottom -->
        <div class="mt-auto"></div>

        <!-- Submit Button -->
        <div class="mt-5 text-center">
            @php
                $isReady = $amount && $method && ($method == 'gopay' ? $gopayNumber : ($bankName && $accountNumber));
            @endphp
            <button wire:click="submit" 
                class="btn rounded-pill px-5 py-2 fw-bold text-white shadow-sm transition-all"
                style="background-color: {{ $isReady ? '#3949ab' : '#bdbdbd' }}; min-width: 200px; border: none;"
                {{ !$isReady ? 'disabled' : '' }}>
                Kirim
            </button>
        </div>
    </div>

    <!-- Success Modal -->
    @if($showSuccessModal)
        <div class="position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center px-4" 
             style="z-index: 2000; background-color: rgba(0,0,0,0.5);">
            <div class="bg-white rounded-5 p-5 shadow-lg w-100 position-relative animate-pop-in" style="max-width: 400px; border: 4px solid #3949ab;">
                <div class="text-center">
                    <div class="bg-success rounded-circle d-inline-flex align-items-center justify-content-center mb-4 shadow" style="width: 70px; height: 70px;">
                        <i class="bi bi-check-lg text-white fs-1"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Pengajuan Tarik Dana Berhasil!</h4>
                    <p class="text-muted small mb-5">
                        Mohon ditunggu yaa, Admin sedang memproses penarikan dana kamu. Kami akan menginformasikan kepadamu jika prosesnya telah selesai, paling lambat 1x24 jam. Terimakasih telah menunggu :)
                    </p>
                    <button wire:click="goHome" class="btn btn-primary rounded-3 px-5 py-2 fw-bold w-100 shadow-sm" style="background-color: #3949ab; border: none;">
                        Yes
                    </button>
                </div>
            </div>
        </div>
    @endif

    <style>
        .animate-fade-in {
            animation: fadeIn 0.3s ease-in-out;
        }
        .animate-pop-in {
            animation: popIn 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes popIn {
            from { transform: scale(0.8); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }
        .transition-all {
            transition: all 0.2s ease-in-out;
        }
    </style>
</div>
