<?php

use App\Http\Controllers\AdminPetugasController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\DasboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LoginAdminController;
use App\Http\Controllers\LoginPetugasController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\registerLoginController;
use App\Http\Controllers\UlasanController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\DasboardAdminPetugasController;
use App\Http\Controllers\MikasController;
use Illuminate\Support\Facades\Route;





Route::get('/', function () {
    return view('welcome');
});
//REGISTER
    Route::get('/register', [registerLoginController::class, 'showRegister'])->name('register');
    Route::post('/register', [registerLoginController::class, 'register'])->name('register.post');

//LOGIN
Route::get('/login', [registerLoginController::class, 'showLogin'])->name('login');
Route::post('/login', [registerLoginController::class, 'login'])->name('login.post');

 // Logout (disarankan POST, tapi GET juga aman)
    Route::post('/logout', [registerLoginController::class, 'logout'])->name('logout');

// Home umum (tanpa login)
Route::get('/dasboard', [DasboardController::class, 'index'])->name('dasboard');

// MIKAS CHATBOT

// Route POST digunakan untuk mengirim pesan pengguna ke Mikas.
// Pemeriksaan akses pengguna dilakukan di dalam MikasController.
Route::post('/mikas/chat', [MikasController::class, 'chat'])
    ->name('mikas.chat');

//PROFILE
Route::get('/profile', [ProfileController::class, 'profile'])->name('profile');

Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');

//KATEGORI
Route::get('/kategori/{id}', [KategoriController::class, 'show'])
    ->name('kategori.show');

//KATALOG BUKU
Route::get('/katalogBuku/{id}', [BukuController::class, 'show'])
        ->name('katalogBuku.show');

// PEMINJAMAN USER
Route::get('/peminjaman/{id}', [PeminjamanController::class, 'index'])
    ->name('peminjaman.index');

Route::post('/peminjaman/store', [PeminjamanController::class, 'store'])
    ->name('peminjaman.store');

//NOTIFIKASI
Route::get('/notifikasi',
    [PeminjamanController::class, 'notifikasi'])
    ->name('notifikasi');

//RAK PEMINJAMAN
Route::get('/rakPeminjaman',[PeminjamanController::class, 'rak'])
    ->name('rakPeminjaman');

//PENGEMBALIAN
Route::get(
    '/pengembalian/{id}',
    [PengembalianController::class, 'pengembalian']
)->name('pengembalian');

Route::post(
    '/pengembalian/store/{id}',
    [PengembalianController::class, 'ajukanPengembalian']
)->name('pengembalian.store');

// PROSES SELESAI PENGEMBALIAN
Route::post(
    '/pengembalian/selesai/{id}',
    [PengembalianController::class, 'selesaiPengembalian']
)->name('selesaiPengembalian');

// RIWAYAT USER
Route::get(
    '/riwayat',
    [PengembalianController::class, 'riwayat']
)->name('riwayat');

//ULASAN
Route::get(
    '/ulasan',
    [UlasanController::class, 'index']
)->name('ulasan');

//ISI ULASAN
Route::get(
    '/isiUlasan/{id}',
    [UlasanController::class, 'isiUlasan']
)->name('isiUlasan');

Route::post(
    '/ulasan/store',
    [UlasanController::class, 'store']
)->name('ulasan.store');

//WISHLIST
Route::post('/wishlist/{id}', [WishlistController::class, 'toggle'])
    ->name('wishlist.toggle');

//HALAMAN   WISHLIST
Route::get('/wishlist', [WishlistController::class, 'index'])
    ->name('wishlist');

//-----PETUGAS-----\\

// LOGIN PETUGAS
Route::get('/loginPetugas', [LoginPetugasController::class, 'showLogin']);

Route::post('/loginPetugas', [LoginPetugasController::class, 'login'])
    ->name('loginPetugas.post');

//LOG OUT PETUGAS
Route::post('/logoutPetugas', [LoginPetugasController::class, 'logout']);

//DASBOARD
Route::get('/dasboardPetugas', [DasboardAdminPetugasController::class, 'petugas'])
    ->name('dasboardPetugas');

//KELOLA BUKU
Route::get('/kelolaBuku', [BukuController::class, 'index'])->name('kelolaBuku');
Route::post('/tambahBuku', [BukuController::class, 'store'])->name('tambahBuku');

//PEMINJAMAN
Route::get('/peminjamanPetugas', [PeminjamanController::class, 'petugas'])
    ->name('petugas.peminjamanPetugas');

//PENGEMBALIAN
Route::get(
    '/pengembalianPetugas',
    [PengembalianController::class, 'pengembalianPetugas']
)->name('petugas.pengembalianPetugas');

//LAPORAN
Route::get(
    '/laporanPetugas',
    [LaporanController::class, 'petugas']
)->name('laporan.petugas');





//-----ADMIN-----\\

//DASBOARD
Route::get('/dasboardAdmin', [DasboardAdminPetugasController::class, 'admin'])
    ->name('dasboardAdmin');

//LOGIN
Route::get('/loginAdmin', [LoginAdminController::class, 'showLogin']);
Route::post('/loginAdmin', [LoginAdminController::class, 'login'])->name('login.admin');
Route::post('/logoutAdmin', [LoginAdminController::class, 'logout']);

//DATA PETUGAS
Route::get('/dataPetugas', [AdminPetugasController::class, 'index'])->name('dataPetugas');
Route::post('/dataPetugas/store', [AdminPetugasController::class, 'store'])->name('petugas.store');
Route::post('/dataPetugas/{id}/status', [AdminPetugasController::class, 'updateStatus'])
    ->name('petugas.status');

Route::delete('/dataPetugas/{id}', [AdminPetugasController::class, 'destroy'])->name('petugas.delete');

//KELOLA BUKU
Route::get('/kelolaBukuAdmin', [BukuController::class, 'adminIndex'])
    ->name('kelolaBukuAdmin');
Route::post('/updateStatus/{id}', [BukuController::class, 'updateStatus'])
    ->name('updateStatus');
Route::post('/tambahBuku', [BukuController::class, 'store'])->name('tambahBuku');
Route::post('/tambahKategori', [KategoriController::class, 'store'])
    ->name('tambahKategori');
    Route::post('/updateBuku/{id}', [BukuController::class, 'updateBuku'])
    ->name('updateBuku');

Route::delete('/hapusBuku/{id}', [BukuController::class, 'hapusBuku'])
    ->name('hapusBuku');


//PEMINJAMAN
Route::get('/peminjamanAdmin', [PeminjamanController::class, 'admin'])
    ->name('admin.peminjamanAdmin');

//PENGEMBALIAN
Route::get(
    '/pengembalianAdmin',
    [PengembalianController::class, 'pengembalianAdmin']
)->name('admin.pengembalianAdmin');

//ULASAN
Route::get(
    '/ulasanAdmin',
    [UlasanController::class, 'ulasanAdmin']
)->name('admin.ulasan');

Route::delete(
    '/ulasan/{id}',
    [UlasanController::class, 'destroy']
)->name('ulasan.destroy');

//LAPORAN
Route::get(
    '/laporanAdmin',
    [LaporanController::class, 'admin']
)->name('laporan.admin');

//BANNER
Route::get('/bannerAdmin',
    [BannerController::class, 'index'])
    ->name('bannerAdmin');

Route::post('/banner/store',
    [BannerController::class, 'store'])
    ->name('banner.store');

Route::resource('banner', BannerController::class);

//DATA USER
Route::get('/dataUser', [AdminPetugasController::class, 'dataUser'])
    ->name('dataUser');

Route::delete('/dataUser/{id}', [AdminPetugasController::class, 'destroyUser'])->name('user.delete');



//-------\\
// UPDATE STATUS
Route::post('/peminjaman/update-status/{id}',
    [PeminjamanController::class, 'updateStatus'])
    ->name('peminjaman.updateStatus');


// AKSI PINJAM
Route::get('/peminjaman/pinjam/{id}',
    [PeminjamanController::class, 'pinjam'])
    ->name('peminjaman.pinjam');


// AKSI BATAL
Route::get('/peminjaman/batal/{id}',
    [PeminjamanController::class, 'batal'])
    ->name('peminjaman.batal');

//PENGEMBALIAN POST
Route::post(
    '/pengembalian/selesai/{id}',
    [PengembalianController::class, 'selesaiPengembalian']
)->name('selesaiPengembalian');

//HASIL LAPORAN
Route::get(
    '/hasilLaporan',
    [LaporanController::class, 'hasilLaporan']
)->name('hasil.laporan');
