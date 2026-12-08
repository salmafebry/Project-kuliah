<div>
    <style>
        .premium-card {
            border: 4px solid #3b82f6;
            border-radius: 12px;
            padding: 20px;
            background-color: #f1f5f9;
            margin-bottom: 20px;
        }

        .info-box {
            background-color: #ffffff;
            border: 1px solid #3b82f6;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .info-box h2 {
            font-size: 1.1rem;
            font-weight: 800;
            margin-bottom: 10px;
            color: #1e293b;
        }

        .info-box p {
            font-size: 0.85rem;
            color: #475569;
            line-height: 1.5;
        }

        .select-label {
            font-size: 1.2rem;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 8px;
            display: block;
        }

        .custom-select-wrapper {
            position: relative;
            background: white;
            border: 2px solid #3b82f6;
            border-radius: 4px;
            padding: 5px 10px;
            display: flex;
            align-items: center;
        }

        .custom-select-wrapper select {
            border: none;
            outline: none;
            width: 100%;
            font-weight: 700;
            font-size: 0.9rem;
            background: transparent;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
        }

        .select-arrow {
            width: 0;
            height: 0;
            border-left: 8px solid transparent;
            border-right: 8px solid transparent;
            border-top: 10px solid #3b82f6;
            margin-left: 10px;
        }

        .btn-cari {
            background-color: #2d5dbd;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 12px 40px;
            font-weight: 800;
            font-size: 1.1rem;
            transition: all 0.2s;
            display: block;
            margin: 30px auto 10px;
        }

        .btn-cari:hover {
            background-color: #1e40af;
            transform: translateY(-2px);
        }

        .big-arrow {
            font-size: 3rem;
            color: #2d5dbd;
            display: flex;
            align-items: center;
            justify-content: center;
            padding-top: 30px;
        }
    </style>

    <div class="premium-card">
        <div class="info-box shadow-sm">
            <h2 class="mb-2">Hi {{ auth()->user()->name ?? 'Salma' }}!</h2>
            <p>
                Di aplikasi ini kamu bisa cek harga ongkos bus, daftar bus yang lewat tujuanmu beserta rutenya dan
                jam operasionalnya. Selain itu kamu bisa langsung booking bus kamu dan bayar ongkosnya secara
                digital, jadi kamu ga perlu bawa uang receh tunai lagi deh!
                <br><strong>Yuk masukin Titik Berangkat dan Tujuan kamu di bawah :)</strong>
            </p>
            <p class="small text-muted fst-italic mt-2" style="font-size: 0.75rem;">
                Oiya biar jauh lebih murah & lengkap kamu bisa <strong>subscribe</strong> yaa, serius!
            </p>
        </div>

        <div class="row g-3 align-items-center">
            <div class="col-5">
                <label class="select-label">Titik Berangkat</label>
                <div class="custom-select-wrapper">
                    <select wire:model.live="titik_berangkat">
                        <option value="">Pilih Lokasi...</option>
                        @foreach($lokasis as $lokasi)
                            <option value="{{ $lokasi->nama_jalan }}">{{ $lokasi->titik_lokasi }}</option>
                        @endforeach
                    </select>
                    <div class="select-arrow"></div>
                </div>
            </div>
            <div class="col-2 text-center">
                <div class="big-arrow">
                    <i class="bi bi-arrow-right"></i>
                </div>
            </div>
            <div class="col-5">
                <label class="select-label">Titik Tujuan</label>
                <div class="custom-select-wrapper">
                    <select wire:model.live="titik_tujuan">
                        <option value="">Pilih Lokasi...</option>
                        @foreach($lokasis as $lokasi)
                            <option value="{{ $lokasi->nama_jalan }}">{{ $lokasi->titik_lokasi }}</option>
                        @endforeach
                    </select>
                    <div class="select-arrow"></div>
                </div>
            </div>
        </div>

        @error('titik_berangkat')
            <div class="text-danger small mt-2 fw-bold">{{ $message }}</div>
        @enderror

        <button wire:click="cariDamri" class="btn-cari shadow">
            Cari Bus
        </button>
    </div>

</div>
