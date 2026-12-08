<div class="row align-items-center mb-5 px-2">
    <div class="col-md-5 mb-3 mb-md-0">
        <label class="fw-bold mb-2 small text-primary">
            <i class="bi bi-geo-alt-fill me-1"></i> Titik Berangkat
        </label>
        <div class="premium-select-container">
            <select class="form-select border-0 fw-bold shadow-none" wire:model.live="titik_berangkat"
                style="background-color: #f0f7ff; padding: 12px 35px 12px 15px; font-size: 0.9rem; border-radius: 15px; border: 2px solid #e3f2fd !important;">
                <option value="">Pilih Lokasi Jemput...</option>
                @foreach($lokasis as $lokasi)
                    <option value="{{ $lokasi->nama_jalan }}">{{ $lokasi->titik_lokasi }}</option>
                @endforeach
            </select>
            <i class="bi bi-chevron-down position-absolute"
                style="right: 15px; top: 18px; color: #1565c0; pointer-events: none;"></i>
        </div>
        <div id="gps-status-badge" class="mt-2 text-start" style="display: none;">
            <span id="status-text" class="badge rounded-pill px-3 py-2 small fw-bold shadow-sm"></span>
        </div>
        @error('titik_berangkat')
            <div class="alert alert-danger border-0 small fw-bold mt-2 shadow-sm py-2 px-3" style="border-radius: 12px;">
                <i class="bi bi-geo-fill me-1"></i> {{ $message }}
            </div>
        @enderror
    </div>
    <div class="col-md-2 text-center d-none d-md-block">
        <div class="arrow-container"
            style="background: #e3f2fd; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
            <i class="bi bi-arrow-right-short fs-1 text-primary"></i>
        </div>
    </div>
    <div class="col-12 text-center d-md-none mb-2">
        <i class="bi bi-arrow-down-short fs-1 text-primary"></i>
    </div>
    <div class="col-md-5">
        <label class="fw-bold mb-2 small text-danger">
            <i class="bi bi-flag-fill me-1"></i> Titik Tujuan
        </label>
        <div class="premium-select-container">
            <select class="form-select border-0 fw-bold shadow-none" wire:model.live="titik_tujuan"
                style="background-color: #fff0f0; padding: 12px 35px 12px 15px; font-size: 0.9rem; border-radius: 15px; border: 2px solid #ffebee !important;">
                <option value="">Pilih Lokasi Tujuan...</option>
                @foreach($lokasis as $lokasi)
                    <option value="{{ $lokasi->nama_jalan }}">{{ $lokasi->titik_lokasi }}</option>
                @endforeach
            </select>
            <i class="bi bi-chevron-down position-absolute"
                style="right: 15px; top: 18px; color: #c62828; pointer-events: none;"></i>
        </div>
    </div>
</div>
<div class="text-center mb-5">
    <button wire:click="cariDamri" id="btn-order"
        class="btn btn-primary fw-bold py-3 px-5 rounded-pill shadow-lg border-0"
        style="background: linear-gradient(135deg, #1a237e 0%, #3949ab 100%); min-width: 280px; transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); letter-spacing: 1px;">
        <i class="bi bi-search me-2"></i> CARI BUS SEKARANG
    </button>
</div>
