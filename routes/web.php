<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\AturUlangKataSandiController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LupaKataSandiController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\BerkasController;
use App\Http\Controllers\Dosen;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\Pimpinan;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\SuratArsipController;
use App\Http\Controllers\SusController;
use App\Http\Controllers\TemplatProposalController;
use App\Http\Controllers\VerifikasiPublikController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman publik
|--------------------------------------------------------------------------
*/
Route::get('/', BerandaController::class)->name('beranda');
Route::get('/verifikasi/{kode}', VerifikasiPublikController::class)->name('verifikasi.publik');

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [LoginController::class, 'tampil'])->name('login');
    Route::post('/masuk', [LoginController::class, 'masuk'])->name('login.proses');

    Route::get('/lupa-kata-sandi', [LupaKataSandiController::class, 'tampil'])->name('password.request');
    Route::post('/lupa-kata-sandi', [LupaKataSandiController::class, 'kirim'])->middleware('throttle:reset-sandi')->name('password.email');
    Route::get('/atur-ulang-kata-sandi/{token}', [AturUlangKataSandiController::class, 'tampil'])->name('password.reset');
    Route::post('/atur-ulang-kata-sandi', [AturUlangKataSandiController::class, 'simpan'])->middleware('throttle:reset-sandi')->name('password.update');
});

/*
|--------------------------------------------------------------------------
| Bersama (semua peran yang sudah masuk)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/keluar', [LoginController::class, 'keluar'])->name('logout');
    Route::get('/dasbor', fn () => redirect(auth()->user()->ruteDasbor()))->name('dasbor');

    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::get('/notifikasi/{notifikasi}/buka', [NotifikasiController::class, 'buka'])->name('notifikasi.buka');
    Route::post('/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])->name('notifikasi.baca-semua');

    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/kata-sandi', [ProfilController::class, 'kataSandi'])->name('profil.kata-sandi');

    // Berkas privat lewat rute berotorisasi
    Route::get('/berkas/proposal/{permohonan}', [BerkasController::class, 'proposal'])->name('berkas.proposal');
    Route::get('/berkas/proposal-versi/{riwayatBerkas}', [BerkasController::class, 'proposalVersi'])->name('berkas.proposal-versi');
    Route::get('/berkas/surat/{permohonan}', [BerkasController::class, 'surat'])->name('berkas.surat');

    Route::get('/templat-proposal/{jenis}', TemplatProposalController::class)
        ->whereIn('jenis', ['penelitian', 'pengabdian'])->name('templat.unduh');

    Route::get('/kuesioner-sus', [SusController::class, 'form'])->name('sus.form');
    Route::post('/kuesioner-sus', [SusController::class, 'simpan'])->name('sus.simpan');
});

/*
|--------------------------------------------------------------------------
| Dosen
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'peran:dosen'])->prefix('dosen')->name('dosen.')->group(function () {
    Route::get('/dasbor', Dosen\DasborController::class)->name('dasbor');
    Route::get('/permohonan', [Dosen\PermohonanController::class, 'index'])->name('permohonan.index');
    Route::get('/permohonan/baru', [Dosen\PermohonanController::class, 'create'])->name('permohonan.create');
    Route::post('/permohonan', [Dosen\PermohonanController::class, 'store'])->name('permohonan.store');
    Route::get('/permohonan/{permohonan}', [Dosen\PermohonanController::class, 'show'])->name('permohonan.show');
    Route::get('/permohonan/{permohonan}/revisi', [Dosen\PermohonanController::class, 'edit'])->name('permohonan.edit');
    Route::put('/permohonan/{permohonan}', [Dosen\PermohonanController::class, 'update'])->name('permohonan.update');
    Route::delete('/permohonan/{permohonan}', [Dosen\PermohonanController::class, 'destroy'])->name('permohonan.destroy');
    Route::get('/permohonan/{permohonan}/surat', [BerkasController::class, 'surat'])->name('permohonan.surat');
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil');
});

/*
|--------------------------------------------------------------------------
| Admin LPPM
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'peran:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dasbor', Admin\DasborController::class)->name('dasbor');

    Route::get('/verifikasi', [Admin\VerifikasiController::class, 'index'])->name('verifikasi.index');
    Route::get('/verifikasi/{permohonan}', [Admin\VerifikasiController::class, 'show'])->name('verifikasi.show');
    Route::post('/verifikasi/{permohonan}/revisi', [Admin\VerifikasiController::class, 'revisi'])->name('verifikasi.revisi');
    Route::post('/verifikasi/{permohonan}/teruskan', [Admin\VerifikasiController::class, 'teruskan'])->name('verifikasi.teruskan');

    Route::get('/permohonan', [Admin\PermohonanController::class, 'index'])->name('permohonan.index');
    Route::get('/permohonan/{permohonan}', [Admin\PermohonanController::class, 'show'])->name('permohonan.show');

    Route::get('/surat', [SuratArsipController::class, 'index'])->name('surat.index');
    Route::get('/surat/terbitkan/{permohonan}', [Admin\SuratController::class, 'form'])->name('surat.terbitkan');
    Route::post('/surat/terbitkan/{permohonan}', [Admin\SuratController::class, 'terbitkan'])->name('surat.terbitkan.proses');
    Route::get('/surat/pratinjau/{permohonan}', [Admin\SuratController::class, 'pratinjau'])->name('surat.pratinjau');
    Route::get('/surat/sukses/{permohonan}', [Admin\SuratController::class, 'sukses'])->name('surat.sukses');

    Route::get('/pengguna/templat-impor', [Admin\PenggunaController::class, 'templat'])->name('pengguna.templat');
    Route::post('/pengguna/impor', [Admin\PenggunaController::class, 'impor'])->name('pengguna.impor');
    Route::post('/pengguna/{pengguna}/status', [Admin\PenggunaController::class, 'ubahStatus'])->name('pengguna.status');
    Route::post('/pengguna/{pengguna}/reset-sandi', [Admin\PenggunaController::class, 'resetSandi'])->name('pengguna.reset-sandi');
    Route::resource('pengguna', Admin\PenggunaController::class)->except('show')->parameters(['pengguna' => 'pengguna']);

    Route::get('/master', [Admin\MasterController::class, 'index'])->name('master.index');
    Route::post('/master/prodi', [Admin\MasterController::class, 'simpanProdi'])->name('master.prodi.simpan');
    Route::put('/master/prodi/{prodi}', [Admin\MasterController::class, 'ubahProdi'])->name('master.prodi.ubah');
    Route::delete('/master/prodi/{prodi}', [Admin\MasterController::class, 'hapusProdi'])->name('master.prodi.hapus');
    Route::post('/master/tahun', [Admin\MasterController::class, 'simpanTahun'])->name('master.tahun.simpan');
    Route::put('/master/tahun/{tahun}', [Admin\MasterController::class, 'ubahTahun'])->name('master.tahun.ubah');
    Route::delete('/master/tahun/{tahun}', [Admin\MasterController::class, 'hapusTahun'])->name('master.tahun.hapus');

    Route::get('/pengaturan', [Admin\PengaturanController::class, 'edit'])->name('pengaturan');
    Route::put('/pengaturan', [Admin\PengaturanController::class, 'update'])->name('pengaturan.update');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
    Route::get('/laporan/pdf', [LaporanController::class, 'pdf'])->name('laporan.pdf');
    Route::get('/laporan/excel', [LaporanController::class, 'excel'])->name('laporan.excel');
    Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');

    Route::get('/sus', [SusController::class, 'hasil'])->name('sus.index');
    Route::delete('/sus/{responden}', [SusController::class, 'hapus'])->name('sus.hapus');
    Route::get('/log-aktivitas', Admin\LogAktivitasController::class)->name('log');
});

/*
|--------------------------------------------------------------------------
| Pimpinan
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'peran:pimpinan'])->prefix('pimpinan')->name('pimpinan.')->group(function () {
    Route::get('/dasbor', Pimpinan\DasborController::class)->name('dasbor');
    Route::get('/persetujuan', [Pimpinan\PersetujuanController::class, 'index'])->name('persetujuan.index');
    Route::post('/persetujuan/massal', [Pimpinan\PersetujuanController::class, 'massal'])->name('persetujuan.massal');
    Route::get('/persetujuan/{permohonan}', [Pimpinan\PersetujuanController::class, 'show'])->name('persetujuan.show');
    Route::post('/persetujuan/{permohonan}/setujui', [Pimpinan\PersetujuanController::class, 'setujui'])->name('persetujuan.setujui');
    Route::post('/persetujuan/{permohonan}/tolak', [Pimpinan\PersetujuanController::class, 'tolak'])->name('persetujuan.tolak');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
    Route::get('/laporan/pdf', [LaporanController::class, 'pdf'])->name('laporan.pdf');
    Route::get('/laporan/excel', [LaporanController::class, 'excel'])->name('laporan.excel');
    Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');

    Route::get('/arsip', [SuratArsipController::class, 'index'])->name('arsip');
    Route::get('/permohonan/{permohonan}', [Admin\PermohonanController::class, 'show'])->name('permohonan.show');
});
