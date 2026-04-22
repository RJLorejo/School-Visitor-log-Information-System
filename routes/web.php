<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\VisitController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\VisitorController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use SimpleSoftwareIO\QrCode\Facades\QrCode;


Route::get('/qr-code/{code}', function ($code) {
    return response(QrCode::size(100)->generate($code))
        ->header('Content-Type', 'image/svg+xml');
});
Route::get('/visits/print', [VisitController::class, 'print'])->name('visits.print');
Route::get('/visits/export/pdf', [VisitController::class, 'exportPdf'])->name('visits.export.pdf');

Route::get('/', function () {
    return view('public.landing');
})->name('landing');

Route::get('/stats', [DashboardController::class, 'stats']);

Route::get('/visitor-form', function () {
    return view('public.visitor-form');
})->name('visitor.form');


Route::post('/check-in', [VisitController::class, 'publicStore'])->name('visitor.store');

Route::get('/success/{id}', function ($id) {
    $visit = \App\Models\Visit::with('visitor')->findOrFail($id);
    return view('public.success', compact('visit'));
})->name('visitor.success');



Route::middleware(['guest', 'prevent-back-history'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});


Route::middleware(['auth', 'prevent-back-history'])->group(function () {

    Route::middleware(['isAdmin'])->group(function () {

        Route::resource('users', UserController::class);
    });

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('visitors', VisitorController::class);
    Route::get('/visitors/{id}', [VisitorController::class, 'show'])->name('visitors.show');
    
    Route::resource('visits', VisitController::class);

    Route::post('/visits/{id}/checkout', [VisitController::class, 'checkout'])->name('visits.checkout');

    Route::get('/profile', function () {
        return view('profile.index');
    })->name('profile');

    Route::post('/profile/update', function (Request $request) {
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'nullable|min:6',
        ]);

        $user = auth()->user();
        $user->name = $data['name'];
        $user->email = $data['email'];

        if (!empty($data['password'])) {
            $user->password = bcrypt($data['password']);
        }

        $user->save();

        return back()->with('success', 'Profile updated!');
    })->name('profile.update');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/search-visitor', function (Request $request) {
        return \App\Models\Visitor::where('full_name', 'like', '%' . $request->q . '%')
            ->orWhere('contact_number', 'like', '%' . $request->q . '%')
            ->limit(5)
            ->get();
    });

    Route::get('/documentation', function () {
        return view('about.index');
    })->name('about.index');
});
