<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\StandController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\ProfileController;


/*
|--------------------------------------------------------------------------
| RUTA PÚBLICA - HOME
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');


/*
|--------------------------------------------------------------------------
| REGISTRO PÚBLICO (Genera QR)
|--------------------------------------------------------------------------
*/

Route::get('/registro', [ParticipantController::class, 'publicCreate'])
    ->name('registro.form');

Route::post('/registro', [ParticipantController::class, 'publicStore'])
    ->name('registro.store');


/*
|--------------------------------------------------------------------------
| REDIRECCIÓN DESPUÉS DEL LOGIN SEGÚN ROL
|--------------------------------------------------------------------------
*/

Route::get('/redirect-by-role', function () {

    $user = auth()->user();

    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if ($user->role === 'collaborator') {
        return redirect()->route('scanner.view');
    }

    return redirect()->route('survey.view');

})->middleware('auth')->name('redirect.role');


/*
|--------------------------------------------------------------------------
| RUTAS PROTEGIDAS (AUTH)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin')->group(function () {

        Route::get('/admin', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');

        Route::resource('foods', FoodController::class);
        Route::resource('stands', StandController::class);
        Route::resource('participants', ParticipantController::class);

    });

    /*
    |--------------------------------------------------------------------------
    | COLLABORATOR (ESCÁNER QR)
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:collaborator')->group(function () {

        Route::get('/scanner', function () {
            return view('collaborator.scanner');
        })->name('scanner.view');

    });

    /*
    |--------------------------------------------------------------------------
    | VISITOR (ENCUESTA)
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:visitor')->group(function () {

        Route::get('/encuesta', function () {
            return view('visitor.survey');
        })->name('survey.view');

    });

});
