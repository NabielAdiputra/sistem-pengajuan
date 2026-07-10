<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubmissionController;
use App\Models\Submission;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});


Route::get('/dashboard', function () {
    $role = strtolower(trim(Auth::user()->role));

    if ($role === 'staff') {
       
        $submissions = Submission::where('user_id', Auth::id())
            ->latest()
            ->get();
            
    } elseif ($role === 'finance' || str_contains($role, 'finance')) {
       
        $submissions = Submission::where(function($query) {
            $query->whereIn(DB::raw('LOWER(TRIM(status))'), [
                'waiting finance', 
                'waiting_finance', 
                'waiting finance approval',
                'waiting_finance_approval',
                'pending finance',
                'pending_finance',
                'approved manager',
                'approved_manager',
                'approved', 
                'selesai',
                'paid'
            ])
            ->orWhere(DB::raw('LOWER(status)'), 'like', '%finance%');
        })
        ->latest()
        ->get();
        
    } else {
        
        $submissions = Submission::with('user')
            ->whereIn(DB::raw('LOWER(TRIM(status))'), [
                'waiting spv approval', 'waiting_spv_approval', 'waiting spv',
                'waiting manager approval', 'waiting_manager_approval', 'waiting manager',
                'waiting director approval', 'waiting_director_approval', 'waiting director',
                'pending', 'approved', 'paid', 'rejected'
            ])
            ->orWhere(DB::raw('LOWER(status)'), 'like', '%approval%')
            ->orWhere(DB::raw('LOWER(status)'), 'like', '%waiting%')
            ->latest()
            ->get();
    }

    return view('dashboard', compact('submissions'));
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/submissions/create', [SubmissionController::class, 'create'])->name('submissions.create');
    Route::post('/submissions', [SubmissionController::class, 'store'])->name('submissions.store');
    Route::post('/submissions/{id}/approve', [SubmissionController::class, 'approve'])->name('submissions.approve');
    Route::post('/submissions/{id}/reject', [SubmissionController::class, 'reject'])->name('submissions.reject');
});

require __DIR__.'/auth.php';