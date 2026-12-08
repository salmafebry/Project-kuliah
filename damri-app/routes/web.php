<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Livewire\LokasiPage;
use App\Livewire\BusPage;
use App\Livewire\JarakWaktuPage;
use App\Livewire\HargaPage;
use App\Livewire\RiwayatTransaksiPage;
use App\Livewire\Passenger\PassengerHome;
use App\Livewire\Passenger\PassengerBusList;
use App\Livewire\Passenger\PassengerCekOngkos;
use App\Livewire\Auth\LoginPage;
use App\Livewire\Auth\RegisterPage;
use App\Livewire\Auth\ForgotPasswordPage;
use App\Livewire\Auth\ResetPasswordPage;
use App\Http\Controllers\MapsController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/login', LoginPage::class)->name('login');
Route::get('/register', RegisterPage::class)->name('register');
Route::get('/forgot-password', ForgotPasswordPage::class)->name('password.request');
Route::get('/reset-password/{token}', ResetPasswordPage::class)->name('password.reset');
Route::get('/driver/register', \App\Livewire\Auth\DriverRegisterPage::class)->name('driver.register');
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout');

Route::get('/', function () {
    return view('pages.landing');
});

Route::get('/lokasi', LokasiPage::class)->name('lokasi');
Route::get('/bus', BusPage::class)->name('bus');
Route::get('/jarak-waktu', JarakWaktuPage::class)->name('jarak-waktu');
Route::get('/harga', HargaPage::class)->name('harga');
Route::get('/riwayat-transaksi', RiwayatTransaksiPage::class)->name('riwayat-transaksi');
Route::get('/admin/refunds', \App\Livewire\Admin\AdminRefundPage::class)->name('admin.refunds');
Route::get('/admin/withdrawals', \App\Livewire\Admin\AdminWithdrawalPage::class)->name('admin.withdrawals');

// Maps API Routes
Route::prefix('api/maps')->group(function () {
    Route::get('/all-locations', [MapsController::class, 'getAllLocations']);
    Route::get('/distance-duration', [MapsController::class, 'getDistanceAndDuration']);
    Route::get('/directions', [MapsController::class, 'getDirections']);
    Route::get('/nearest-locations', [MapsController::class, 'getNearestLocations']);
});

// Tripay Callback
Route::any('/api/tripay/callback', [\App\Http\Controllers\TripayCallbackController::class, 'handle']);

// Passenger Routes
Route::get('/passenger', PassengerHome::class)->name('passenger.home');
Route::get('/passenger/bus', PassengerBusList::class)->name('passenger.bus');
Route::get('/passenger/cek-ongkos/{id}', PassengerCekOngkos::class)->name('passenger.cek-ongkos');
Route::get('/passenger/booking/{id}', \App\Livewire\Passenger\PassengerBooking::class)->name('passenger.booking');
Route::get('/passenger/payment/{id}', \App\Livewire\Passenger\PassengerPayment::class)->name('passenger.payment');
Route::get('/passenger/receipt/{id}', \App\Livewire\Passenger\PassengerReceipt::class)->name('passenger.receipt');
Route::get('/passenger/refund', \App\Livewire\Passenger\PassengerRefund::class)->name('passenger.refund');
Route::get('/passenger/tracking/{id}', \App\Livewire\Passenger\PassengerTracking::class)->name('passenger.tracking');

// Driver & Petugas Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/driver', \App\Livewire\Driver\DriverHome::class)->name('driver.home');
    Route::get('/driver/scan', \App\Livewire\Driver\DriverScan::class)->name('driver.scan');
    Route::get('/driver/withdraw', \App\Livewire\Driver\DriverWithdraw::class)->name('driver.withdraw');
    Route::get('/driver/verify/{id}', \App\Livewire\Driver\DriverVerifyReceipt::class)->name('driver.verify');
    Route::get('/petugas/status', \App\Livewire\Petugas\StatusJalanPage::class)->name('petugas.status');
});

// Static Pages for Legal & Support
Route::view('/privacy-policy', 'pages.privacy')->name('page.privacy');
Route::view('/terms-of-service', 'pages.terms')->name('page.terms');
Route::view('/about-us', 'pages.about')->name('page.about');
Route::view('/contact-support', 'pages.contact')->name('page.contact');

Route::get('/emergency-seed', function () {
    \Illuminate\Support\Facades\Artisan::call('db:seed', ['--class' => 'AdminAccountSeeder']);
    \Illuminate\Support\Facades\Artisan::call('db:seed', ['--class' => 'DriverAccountSeeder']);
    \Illuminate\Support\Facades\Artisan::call('db:seed', ['--class' => 'PassengerAccountSeeder']);
    return "Akun Admin, Supir, dan Penumpang Berhasil Dibuat! Silakan Login Kembali.";
});