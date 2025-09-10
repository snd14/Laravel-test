<?php
use Illuminate\Support\Facades\Route;
use App\http\Controllers\HomeController;
use App\http\Controllers\ContactController;
use App\http\Controllers\AproposController;
use App\http\Controllers\UserController;
use App\http\Controllers\EtudiantController;
use App\http\Controllers\EmployerController;

use App\http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
    Route::get('/', [AuthController::class,'login'])->name('login');
    Route::get('/login', [AuthController::class,'handlelogin'])->name('handlelogin');
        Route::middleware('auth')->group(function(){

            Route::get('/show', [HomeController::class,'show']);
            Route::get('/listUsers', [UserController::class,'index']);
            Route::get('/dashboard', [HomeController::class,'index']);
            //Route::get('/employerlist', [EmployerController::class,'listEmployer'])->name('employer.list');


            Route::get('/apropos', [AproposController::class,'apropos']);
            Route::get('/listEtudiant', [EtudiantController::class,'listEtudiant']);
            Route::get('/ajouteretudiant', [EtudiantController::class,'formajouterEtudiant']);
            Route::get('/etudiant/ajouter', [EtudiantController::class,'ajouterEtudiant']);
            Route::get('/modifieretudiant/{id}', [EtudiantController::class,'formmodifierEtudiant']);
            Route::get('/etudiant/modifier', [EtudiantController::class,'modifierEtudiant']);
            Route::get('/supprimeretudiant/{id}', [EtudiantController::class,'supprimerEtudiant']);
            Route::get('/listEmployer', [EmployerController::class,'listEmployer']);
            Route::get('/contact/{id}', [ContactController::class,'contact'])->name('sss');
             Route::prefix('/employer')->group(function(){
                Route::get('/list', [EmployerController::class,'listEmployer'])->name('employer.list');
                Route::get('/create', [EmployerController::class,'create'])->name('employer.create');
                Route::get('/modif', [EmployerController::class,'modifier'])->name('employer.modif');
             });
});


