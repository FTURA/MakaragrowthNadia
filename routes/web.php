<?php

use App\Http\Controllers\AcademicProfileController;
use App\Http\Controllers\Admin\MentorController as AdminMentorController;
use App\Http\Controllers\Admin\PortfolioReviewController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\GrowthPlusController;
use App\Http\Controllers\MentorshipController;
use App\Http\Controllers\OpportunityController;
use App\Http\Controllers\PartnerHubController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProfileController;
use App\Models\PortfolioItem;
use Illuminate\Support\Facades\Route;

// =========================================================================
// 1. HALAMAN PUBLIK (Tanpa Login)
// =========================================================================
Route::get('/', function () {
    return view('welcome');
});

// Katalog Peluang & Daftar Mentor (Publik)
Route::get('/peluang', [OpportunityController::class, 'index'])->name('opportunities.index');
Route::get('/peluang/{opportunity}', [OpportunityController::class, 'show'])->name('opportunities.show');
Route::get('/mentor', [MentorshipController::class, 'index'])->name('mentors.index');

// Cek Keaslian Portofolio (Publik)
// Catatan: Pindahkan closure ini ke Controller jika ingin menggunakan `php artisan route:cache`
Route::get('/verifikasi/{code}', function (string $code) {
    $item = PortfolioItem::with('user')
        ->where('verification_code', $code)
        ->where('status', 'verified')
        ->first();

    return view('verification', compact('item', 'code'));
})->name('portfolio.verify');


// =========================================================================
// 2. PENGGUNA TERAUTENTIKASI (Wajib Login)
// =========================================================================
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil Pengguna & Akademik
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    Route::get('/profil/akademik', [AcademicProfileController::class, 'edit'])->name('academic.edit');
    Route::put('/profil/akademik', [AcademicProfileController::class, 'update'])->name('academic.update');

    // Portofolio
    Route::get('/portfolio', [PortfolioController::class, 'index'])->name('portfolio.index');
    Route::get('/portfolio/tambah', [PortfolioController::class, 'create'])->name('portfolio.create');
    Route::post('/portfolio', [PortfolioController::class, 'store'])->name('portfolio.store');
    Route::delete('/portfolio/{item}', [PortfolioController::class, 'destroy'])->name('portfolio.destroy');

    // Lamaran Peluang
    Route::post('/peluang/{opportunity}/lamar', [OpportunityController::class, 'apply'])->name('opportunities.apply');
    Route::get('/lamaran-saya', [OpportunityController::class, 'myApplications'])->name('applications.index');

    // Booking & Sesi Mentorship
    Route::post('/mentor/{mentor}/booking', [MentorshipController::class, 'book'])->name('mentors.book');
    Route::patch('/mentor/sesi/{session}', [MentorshipController::class, 'updateSession'])->name('mentors.sessions.update');

    // Komunitas / Forum
    Route::get('/komunitas', [ForumController::class, 'index'])->name('forum.index');
    Route::post('/komunitas', [ForumController::class, 'store'])->name('forum.store');
    Route::get('/komunitas/{thread}', [ForumController::class, 'show'])->name('forum.show');
    Route::post('/komunitas/{thread}/balas', [ForumController::class, 'reply'])->name('forum.reply');

    // Growth Plus
    Route::get('/growth-plus', [GrowthPlusController::class, 'index'])->name('growth.index');
    Route::post('/growth-plus/upgrade', [GrowthPlusController::class, 'upgrade'])->name('growth.upgrade');
    Route::post('/growth-plus/tukar', [GrowthPlusController::class, 'redeem'])->name('growth.redeem');
});


// =========================================================================
// 3. KHUSUS MENTOR & ADMIN
// =========================================================================
Route::middleware(['auth', 'role:mentor|admin'])->group(function () {
    Route::get('/mentor/profil', [MentorshipController::class, 'editProfile'])->name('mentors.profile.edit');
    Route::put('/mentor/profil', [MentorshipController::class, 'updateProfile'])->name('mentors.profile.update');
});


// =========================================================================
// 4. KHUSUS MITRA (PERUSAHAAN) & ADMIN
// =========================================================================
Route::prefix('mitra')->name('partner.')->middleware(['auth', 'role:perusahaan|admin'])->group(function () {
    Route::get('/talenta', [PartnerHubController::class, 'talents'])->name('talents');
    Route::get('/peluang/buat', [PartnerHubController::class, 'createOpportunity'])->name('opportunities.create');
    Route::post('/peluang', [PartnerHubController::class, 'storeOpportunity'])->name('opportunities.store');
    Route::get('/lamaran', [PartnerHubController::class, 'applications'])->name('applications');
    Route::patch('/lamaran/{application}', [PartnerHubController::class, 'updateApplicationStatus'])->name('applications.update');
});


// =========================================================================
// 5. KHUSUS ADMIN
// =========================================================================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/portfolio', [PortfolioReviewController::class, 'index'])->name('portfolio.index');
    Route::post('/portfolio/{item}/setujui', [PortfolioReviewController::class, 'approve'])->name('portfolio.approve');
    Route::post('/portfolio/{item}/tolak', [PortfolioReviewController::class, 'reject'])->name('portfolio.reject');

    // Tambah & Kelola Mentor Baru (Menghasilkan route admin.mentors.create & admin.mentors.store)
    Route::get('/mentors/create', [AdminMentorController::class, 'create'])->name('mentors.create');
    Route::post('/mentors', [AdminMentorController::class, 'store'])->name('mentors.store');
});

require __DIR__.'/auth.php';