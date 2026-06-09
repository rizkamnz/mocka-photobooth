<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PhotoboothController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;

/**
 * Otomatisasi Instalasi Database dan Storage Link.
 * Membantu agar saat user mengakses web untuk pertama kali,
 * database photobooth_db langsung terbuat dan termigrasi di MySQL lokal.
 */
function checkAndSetupDatabaseAndStorage() {
    // Bypass auto-setup on production (InfinityFree)
    if (app()->environment('production')) {
        return;
    }

    // 0. Salin file bingkai (Mocka frames) ke folder public jika belum ada
    $framesDir = public_path('images/frames');
    if (!file_exists($framesDir . '/mocka_frame1.png') || !file_exists($framesDir . '/mocka_frame2.png')) {
        if (!file_exists($framesDir)) {
            mkdir($framesDir, 0755, true);
        }
        $src1 = 'C:/Users/Hp/.gemini/antigravity/brain/767b9cc3-11a2-49e7-877e-0d4d0bfe1fc1/media__1780932505721.png';
        if (file_exists($src1)) {
            copy($src1, $framesDir . '/mocka_frame1.png');
        }
        $src2 = 'C:/Users/Hp/.gemini/antigravity/brain/767b9cc3-11a2-49e7-877e-0d4d0bfe1fc1/media__1780932522633.png';
        if (file_exists($src2)) {
            copy($src2, $framesDir . '/mocka_frame2.png');
        }
    }

    $flagPath = storage_path('framework/photobooth_setup.flag');
    if (file_exists($flagPath)) {
        return;
    }

    try {
        $host = env('DB_HOST', '127.0.0.1');
        $port = env('DB_PORT', '3306');
        $username = env('DB_USERNAME', 'root');
        $password = env('DB_PASSWORD', '');
        
        // 1. Buat database photobooth_db jika belum ada (Timeout 5 detik agar tidak hang 60 detik)
        $pdo = new PDO("mysql:host=$host;port=$port", $username, $password, [
            PDO::ATTR_TIMEOUT => 5,
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `photobooth_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        
        DB::purge(); // Reset koneksi Laravel agar terhubung ke database baru

        // 2. Jalankan migrasi tabel
        Artisan::call('migrate', ['--force' => true]);

        // 3. Buat symbolic link untuk storage/public agar foto bisa tampil
        if (!file_exists(public_path('storage'))) {
            Artisan::call('storage:link');
        }

        // 4. Buat file flag agar tidak dijalankan terus menerus
        file_put_contents($flagPath, 'ready');
    } catch (\Exception $e) {
        Log::error('Auto setup database error: ' . $e->getMessage());
        
        // Tampilkan pesan kesalahan ramah pengguna alih-alih loading gantung
        dd([
            'PESAN ERROR' => 'Gagal terhubung ke database MySQL XAMPP Anda!',
            'PENYEBAB' => 'Layanan MySQL belum diaktifkan (Start) di XAMPP Control Panel.',
            'SOLUSI' => [
                '1. Buka aplikasi XAMPP Control Panel.',
                '2. Klik tombol "Start" pada baris MySQL hingga berwarna hijau.',
                '3. Jika Apache belum aktif, klik "Start" juga pada Apache.',
                '4. Setelah aktif, silakan Refresh halaman browser Anda.'
            ],
            'DETAIL_ERROR' => $e->getMessage()
        ]);
    }
}

// Jalankan otomatis
checkAndSetupDatabaseAndStorage();

// ==========================================
// ROUTING APLIKASI VINTAGE PHOTOBOOTH
// ==========================================

// Halaman Utama / Beranda (Vintage Style)
Route::get('/', function () {
    return view('index');
})->name('home');

// Reservasi Sewa Photobooth Fisik (CRUD)
Route::get('/booking', [BookingController::class, 'create'])->name('booking.create');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');

// Autentikasi User (Login, Register, Logout)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Fitur Terproteksi (Hanya jika Login)
Route::middleware('auth')->group(function () {
    // Dashboard User
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Halaman Virtual Photobooth (Akses Webcam & Filter)
    Route::get('/booth', [PhotoboothController::class, 'showBooth'])->name('booth');
    Route::post('/booth/upload', [PhotoboothController::class, 'upload'])->name('booth.upload');

    // Galeri Foto Publik (Polaroid Grid & Like)
    Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');
    Route::post('/gallery/{id}/like', [GalleryController::class, 'like'])->name('gallery.like');
    Route::delete('/gallery/{id}', [GalleryController::class, 'destroy'])->name('gallery.destroy');
});

// Dashboard Admin (Proteksi Middleware 'admin' dan 'auth')
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/booking/{id}/status', [AdminController::class, 'updateBookingStatus'])->name('admin.booking.status');
});

// Route for running migrations on InfinityFree (without SSH)
Route::get('/run-migrations', function () {
    if (request()->query('key') !== env('MIGRATION_KEY', 'some-secret-key')) {
        abort(403, 'Unauthorized');
    }
    try {
        Artisan::call('migrate', ['--force' => true]);
        return 'Migrations run successfully: <br><pre>' . Artisan::output() . '</pre>';
    } catch (\Exception $e) {
        return 'Error running migrations: ' . $e->getMessage();
    }
});
