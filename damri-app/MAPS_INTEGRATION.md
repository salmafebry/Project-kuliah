# INTEGRASI GOOGLE MAPS - SETUP GUIDE

## ✅ Yang Sudah Diimplementasi

### 1. **Database Schema Update**
- Tambah kolom `latitude` dan `longitude` di table `lokasis`
- Migration: `2026_01_10_025308_create_lokasis_table.php`

### 2. **Google Maps Service**
- **File**: `app/Services/GoogleMapsService.php`
- **Fitur**:
  - Geocode address → koordinat
  - Distance Matrix (hitung jarak & waktu)
  - Directions API (tampilkan rute)
  - Place Autocomplete
  - Place Details

### 3. **Model Lokasi Enhancement**
- **File**: `app/Models/Lokasi.php`
- **Method baru**:
  - `getCoordinates()` - return format [lat, lng]
  - `calculateDistance()` - hitung jarak pakai Haversine formula

### 4. **Fitur Master Data Lokasi**
- **Component**: `app/Livewire/LokasiPage.php`
- **Fitur**:
  - ✅ Map picker untuk select lokasi
  - ✅ Autocomplete address (Google Places)
  - ✅ Drag marker untuk fine-tune koordinat
  - ✅ Automatic geocoding
  - ✅ Simpan koordinat ke database

### 5. **API Endpoints**
- **Controller**: `app/Http/Controllers/MapsController.php`
- **Routes**: Prefix `/api/maps`

| Endpoint | Param | Fungsi |
|----------|-------|--------|
| `/all-locations` | - | List semua lokasi aktif |
| `/distance-duration` | from_id, to_id | Hitung jarak & waktu |
| `/directions` | from_id, to_id | Get rute lengkap |
| `/nearest-locations` | latitude, longitude, radius | Lokasi terdekat |

### 6. **Rute Display Component**
- **Component**: `app/Livewire/RuteDisplay.php`
- **View**: `resources/views/livewire/rute-display.blade.php`
- **Fitur**:
  - Display polyline rute
  - Marker awal (hijau) & akhir (merah)
  - Jarak & estimasi waktu
  - Auto fit bounds

## 🔧 SETUP STEPS

### Step 1: Get Google Maps API Key
1. Buka https://console.cloud.google.com
2. Create project baru
3. Enable API:
   - Maps JavaScript API
   - Places API
   - Distance Matrix API
   - Directions API
   - Geocoding API
4. Create API key
5. Setup restrictions (opsional)

### Step 2: Update Environment
```bash
# Di .env file
VITE_GOOGLE_MAPS_API_KEY=YOUR_API_KEY_HERE
GOOGLE_MAPS_API_KEY=YOUR_API_KEY_HERE
```

### Step 3: Install NPM Package
```bash
npm install @googlemaps/js-api-loader
npm run build
```

### Step 4: Run Migration
```bash
php artisan migrate
```

### Step 5: Update Transaksi Model (Optional)
Jika ingin menampilkan rute di RiwayatTransaksi, tambah relation:

```php
// app/Models/RiwayatTransaksi.php
public function lokasiAwal()
{
    return $this->belongsTo(Lokasi::class, 'lokasi_awal_id');
}

public function lokasiAkhir()
{
    return $this->belongsTo(Lokasi::class, 'lokasi_akhir_id');
}
```

### Step 6: Update RiwayatTransaksiPage Component
Tambah di view untuk tampilkan rute:
```blade
<livewire:rute-display :transaksiId="$transaksi->id" />
```

## 📍 CARA PAKAI

### Di Master Data Lokasi
```blade
<livewire:lokasi-page />
```
- Klik "Tambah" untuk form
- Input nama jalan / alamat
- Klik tombol "Cari" untuk geocode otomatis
- Atau klik langsung di peta untuk select koordinat
- Drag marker untuk fine-tune
- Klik "Simpan"

### Untuk Menampilkan Rute
```blade
<livewire:rute-display :transaksiId="$transaksi->id" />
```

### Untuk API Usage
```javascript
// Get all locations
fetch('/api/maps/all-locations')
    .then(r => r.json())
    .then(data => console.log(data.locations));

// Get distance & duration
fetch('/api/maps/distance-duration?from_id=1&to_id=2')
    .then(r => r.json())
    .then(data => {
        console.log(data.distance.km + ' km');
        console.log(data.duration.minutes + ' menit');
    });

// Get directions
fetch('/api/maps/directions?from_id=1&to_id=2')
    .then(r => r.json())
    .then(data => {
        // data.polyline -> encoded polyline
        // data.steps -> langkah per langkah
    });

// Get nearest locations (5km radius)
fetch('/api/maps/nearest-locations?latitude=-6.9271&longitude=107.6411&radius=5')
    .then(r => r.json())
    .then(data => console.log(data.locations));
```

## ⚠️ PENTING

1. **API Key Security**: Jangan commit `.env` ke git!
2. **API Quota**: Google Maps ada free quota limited. Monitor di Cloud Console.
3. **CORS**: Pastikan API key di-restrict ke domain yang tepat.
4. **Browser Compatibility**: Perlu HTML5 Geolocation API support.

## 🚀 Next Features (Future)
- [ ] Real-time tracking bus
- [ ] Heatmap lokasi pengguna
- [ ] Clustering untuk markers banyak
- [ ] Custom map style
- [ ] Offline maps caching

---
**Last Updated**: January 31, 2026
