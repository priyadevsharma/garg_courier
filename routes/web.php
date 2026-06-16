<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DomesticController;
use App\Http\Controllers\InternationalController;
use App\Http\Controllers\PDFController;
use App\Http\Controllers\FirmController;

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

Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contactUs', [HomeController::class, 'contactUs'])->name('contactUs');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard')->middleware('auth');
Route::get('/addDomesticCourier', [DomesticController::class, 'create'])->name('addDomesticCourier')->middleware('auth');
Route::post('/addDomesticCourier', [DomesticController::class, 'store'])->name('addDomesticCourier')->middleware('auth');
Route::get('/addInternationalCourier', [InternationalController::class, 'create'])->name('addInternationalCourier')->middleware('auth');
Route::post('/addInternationalCourier', [InternationalController::class, 'store'])->name('addInternationalCourier')->middleware('auth');
Route::get('/editDomesticCourier/{id}', [DomesticController::class, 'edit'])->name('editDomesticCourier')->middleware('auth');
Route::get('/listDomesticCourier', [DomesticController::class, 'index'])->name('listDomesticCourier')->middleware('auth');
Route::get('/searchDomesticCourier', [DomesticController::class, 'search'])->name('searchDomesticCourier')->middleware('auth');
Route::get('/listFirms', [FirmController::class, 'index'])->name('listFirms')->middleware('auth');
Route::post('/addfirm', [FirmController::class, 'store'])->name('addFirm')->middleware('auth');
Route::delete('/deleteFirm/{id}', [FirmController::class, 'destroy'])->name('deleteFirm')->middleware('auth');


Route::post('/editDomesticCourier/{id}', [DomesticController::class, 'update'])->name('editDomesticCourier')->middleware('auth');
Route::get('/editInternationalCourier/{id}', [InternationalController::class, 'edit'])->name('editInternationalCourier')->middleware('auth');
Route::get('/listInternationalCourier', [InternationalController::class, 'index'])->name('listInternationalCourier')->middleware('auth');
Route::post('/editInternationalCourier/{id}', [InternationalController::class, 'update'])->name('editInternationalCourier')->middleware('auth');
Route::delete('/deleteDomesticCourier/{id}', [DomesticController::class, 'destroy'])->name('deleteDomesticCourier')->middleware('auth');
Route::delete('/deleteInternationalCourier/{id}', [InternationalController::class, 'destroy'])->name('deleteInternationalCourier')->middleware('auth');
Route::get('/searchInternationalCourier', [InternationalController::class, 'search'])->name('searchInternationalCourier')->middleware('auth');

Route::fallback(function () {
    return view('404');
});

Route::post('/generate-pdf', [PDFController::class, 'generatePDF'])->name('generate-pdf')->middleware('auth');
Route::get('/download-pdf/{path}', [PDFController::class,'downloadPDF'])->name('download-pdf')->middleware('auth');

