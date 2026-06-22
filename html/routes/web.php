<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrganizationalUnitController;
use App\Http\Controllers\OfficialController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\ProcurementPackageController;
use App\Http\Controllers\WorkflowController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ApprovalController;

// Redirect root
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Guest Routes - no CSRF needed for login
Route::middleware('web')->group(function () {
    Route::get('/login', function() {
        if (session('user_id')) return redirect()->route('dashboard');
        return view('auth.login');
    })->name('login');
    
    Route::post('/login', function(\Illuminate\Http\Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        $pdo = new PDO('sqlite:' . base_path('database/database.sqlite'));
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND is_active = 1");
        $stmt->execute([$credentials['email']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user && password_verify($credentials['password'], $user['password'])) {
            session(['user_id' => $user['id'], 'user_name' => $user['name'], 'user_email' => $user['email']]);
            return redirect()->route('dashboard');
        }
        return back()->with('error', 'Email atau password salah.');
    })->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);
    
    Route::post('/logout', function() {
        session()->forget(['user_id', 'user_name', 'user_email']);
        return redirect()->route('login');
    })->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);
});

// Protected Routes
Route::middleware(['web', 'pjb.auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard.index');
    })->name('dashboard');

    // Master Data
    Route::prefix('master')->name('master.')->group(function () {
        Route::resource('units', OrganizationalUnitController::class)->except(['show']);
        Route::resource('officials', OfficialController::class)->except(['show']);
        Route::resource('vendors', VendorController::class);
        Route::get('methods', function() {
            $pdo = new PDO('sqlite:' . base_path('database/database.sqlite'));
            $methods = $pdo->query("SELECT * FROM procurement_methods ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
            return view('master.methods.index', compact('methods'));
        })->name('methods.index');
        Route::get('categories', function() {
            $pdo = new PDO('sqlite:' . base_path('database/database.sqlite'));
            $categories = $pdo->query("SELECT * FROM procurement_categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
            return view('master.categories.index', compact('categories'));
        })->name('categories.index');
    });

    // Packages
    Route::resource('packages', ProcurementPackageController::class);
    Route::post('packages/{package}/submit', [ProcurementPackageController::class, 'submit'])->name('packages.submit');
    Route::post('packages/{package}/approve', [ProcurementPackageController::class, 'approve'])->name('packages.approve');
    Route::post('packages/{package}/reject', [ProcurementPackageController::class, 'reject'])->name('packages.reject');
    Route::post('packages/{package}/cancel', [ProcurementPackageController::class, 'cancel'])->name('packages.cancel');

    // Workflow
    Route::get('workflow', [WorkflowController::class, 'index'])->name('workflow.index');
    Route::get('workflow/{package}', [WorkflowController::class, 'show'])->name('workflow.show');
    Route::post('workflow/{package}/start', [WorkflowController::class, 'start'])->name('workflow.start');

    // Documents
    Route::resource('documents', DocumentController::class)->only(['index', 'show']);
    Route::get('documents/generate/{package}', [DocumentController::class, 'generateForm'])->name('documents.generate.form');
    Route::post('documents/generate/{package}', [DocumentController::class, 'generate'])->name('documents.generate');
    Route::get('documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');

    // Approvals
    Route::get('approvals', [ApprovalController::class, 'index'])->name('approvals.index');
});
