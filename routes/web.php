<?php

use App\Http\Controllers\Admin\EmployeeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\SuperAdmin\AdminController;
use App\Http\Controllers\Admin\TaskController;
use App\Http\Controllers\Employee\TaskController as EmployeeTaskController;




/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Default Dashboard (optional)
|--------------------------------------------------------------------------
*/
// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/dashboard', function () {

    if (!auth()->check()) {
        return redirect()->route('login');
    }

    $role = auth()->user()->role;

    if ($role === 'super_admin') {
        return redirect()->route('super_admin.dashboard');
    }

    if ($role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if ($role === 'employee') {
        return redirect()->route('employee.dashboard');
    }

    abort(403);

})->middleware('auth')->name('dashboard');

/*
|--------------------------------------------------------------------------
| Profile Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Role Based Dashboards
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:super_admin'])->prefix('super_admin')->name('super_admin.')->group(function () {
    Route::get('dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::get('create', [AdminController::class, 'create'])->name('create');
    Route::post('store', [AdminController::class, 'store'])->name('store');
    Route::get('edit/{id}', [AdminController::class, 'edit'])->name('edit');
    Route::put('update/{id}', [AdminController::class, 'update'])->name('update');
    Route::delete('delete/{id}', [AdminController::class, 'destroy'])->name('delete');
    Route::get('totalAdmins', [AdminController::class, 'totalAdmins'])->name('totalAdmins');
});


Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [EmployeeController::class, 'dashboard'])->name('dashboard');

// employyeee
    Route::get('employees', [EmployeeController::class, 'index'])->name('employees.list');
    Route::get('employees/create', [EmployeeController::class, 'create'])->name('employees.create');
    Route::post('employees/store', [EmployeeController::class, 'store'])->name('employees.store');
    Route::get('employees/edit/{id}', [EmployeeController::class, 'edit'])->name('employees.edit');
    Route::put('employees/update/{id}', [EmployeeController::class, 'update'])->name('employees.update');
    Route::delete('employees/delete/{id}', [EmployeeController::class, 'destroy'])->name('employees.delete');
    // tasks
    Route::get('tasks', [TaskController::class, 'index'])->name('tasks.list');
    Route::get('tasks/create', [TaskController::class, 'create'])->name('tasks.create');
    Route::post('tasks/store', [TaskController::class, 'store'])->name('tasks.store');
    Route::get('tasks/edit/{id}', [TaskController::class, 'edit'])->name('tasks.edit');
    Route::put('tasks/update/{id}', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('tasks/delete/{id}', [TaskController::class, 'destroy'])->name('tasks.delete');
     // Assign task
  Route::get('tasks/assign/{task?}', [TaskController::class, 'assignForm'])->name('tasks.assign');
    Route::post('tasks/assign/{task}', [TaskController::class, 'assignStore'])->name('tasks.assign.store');

});


Route::middleware(['auth','role:employee'])->prefix('employee')->name('employee.')->group(function () {

    Route::get('/dashboard', [EmployeeTaskController::class,'dashboard'])
        ->name('dashboard');

    Route::get('/tasks', [EmployeeTaskController::class,'index'])
        ->name('tasks.list');

    Route::get('/tasks/{id}/edit', [EmployeeTaskController::class,'edit'])
        ->name('tasks.edit');

    Route::put('/tasks/{id}', [EmployeeTaskController::class,'update'])
        ->name('tasks.update');
});

/*
|--------------------------------------------------------------------------
| Auth Routes (Breeze)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';
