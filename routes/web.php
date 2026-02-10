<?php

use Illuminate\Support\Facades\Route;
use TCG\Voyager\Facades\Voyager;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\TeamController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [IndexController::class, 'home'])->name('/')->middleware('auth.staff');
Route::get('/chi-tiet/{id}', [IndexController::class, 'getJobDetail'])->name('job.details');
Route::get('/sua/{id}', [IndexController::class, 'jobEdit']);
Route::get('/bao-cao/{id}', [IndexController::class, 'getReport'])->name('job.report');
Route::get('/nhan-vien', [IndexController::class, 'staff'])->name('staff');
Route::get('/nhom', [IndexController::class, 'team'])->name('team');
Route::get('/loc/{value}', [IndexController::class, 'filter'])->name('filter');



Route::group(['prefix' => 'admin'], function () {
    Voyager::routes();
});


Route::resource('/job', JobController::class);

// sửa thông tin job
Route::post('/job/update-job',[JobController::class,'updateJob'])->name('update-job');
// hoàn thành job
Route::post('/job/complete-job', [JobController::class,'completeJob'])->name('job.complete')->middleware('auth');

// lấy thông tin nhân viên thực hiện job
Route::get('/staff/implement-job/{id?}',[StaffController::class,'getStaffImplementJob'])->name('staff.implement-job');

//lấy thông tin team thực hiện job
Route::get('/team/implement-job/{id?}',[TeamController::class,'getTeamImplementJob'])->name('team.implement-job');

// hiển thị form đăng nhập
Route::get('/login',function() {
    return view('login');
})->name('login');

Route::post('/login',function(Request $request){
    $credentials = $request->validate([
        'name' => ['required'],
        'password' => ['required'],
    ]);
    if (Auth::guard('staff')->attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->intended('/');
    }

    return back()->withErrors([
        'message' => 'The provided credentials do not match our records.',
    ]);
})->name('login.post');

Route::get('/logout',function(){
    Auth::guard('staff')->logout();
    return redirect('/login');
})->name('logout');



