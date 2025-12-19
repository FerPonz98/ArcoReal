<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Documents\DocumentController;
use App\Http\Controllers\Consulta\ConsultaController;
use App\Http\Controllers\Reports\ReportController;
use App\Http\Controllers\Users\UserController;
use App\Http\Controllers\Auditoria\AuditController;
use App\Http\Controllers\Settings\SettingsController;
use App\Http\Controllers\Feedback\FeedbackController;
use App\Http\Controllers\HelpController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController:: class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/admin', [DashboardController::class, 'admin'])->name('dashboard.admin');
    Route::get('/mi-panel', [DashboardController::class, 'user'])->name('dashboard.user');

    Route::prefix('documentos')->name('documentos.')->group(function () {
        Route::get('/', [DocumentController::class, 'index'])->name('index');
        Route::get('/crear', [DocumentController::class, 'create'])->name('create');
        Route::post('/', [DocumentController::class, 'store'])->name('store');
        Route::get('/{documento}/editar', [DocumentController::class, 'edit'])->name('edit');
        Route::put('/{documento}', [DocumentController:: class, 'update'])->name('update');
        Route::delete('/{documento}', [DocumentController::class, 'destroy'])->name('destroy');
        Route::get('/{documento}/download', [DocumentController::class, 'download'])->name('download');
        Route::get('/{documento}/preview', [DocumentController::class, 'preview'])->name('preview');
    });

    Route::prefix('consulta')->name('consulta.')->group(function () {
        Route::get('/', [ConsultaController::class, 'index'])->name('index');
        Route::get('/conversations', [ConsultaController::class, 'conversations'])->name('conversations. index');
        Route::post('/conversations', [ConsultaController:: class, 'storeConversation'])->name('conversations.store');
        Route::delete('/conversations/{conversation}', [ConsultaController::class, 'destroyConversation'])->name('conversations.destroy');
        Route::get('/messages', [ConsultaController::class, 'messages'])->name('messages');
        Route::post('/send', [ConsultaController::class, 'send'])->name('send');
        Route::post('/stream', [ConsultaController::class, 'stream'])->name('stream');
        Route::post('/webhook', [ConsultaController::class, 'webhook'])->name('webhook');
    });

    Route::prefix('reportes')->name('reportes.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/usuarios', [ReportController::class, 'usuarios'])->name('usuarios');
        Route::get('/documentos', [ReportController::class, 'documentos'])->name('documentos');
        Route::get('/auditoria', [ReportController:: class, 'auditoria'])->name('auditoria');
        Route::get('/conversaciones', [ReportController::class, 'conversaciones'])->name('conversaciones');
    });

    Route::prefix('usuarios')->name('usuarios.')->group(function () {
        Route::get('/perfil', [UserController::class, 'profile'])->name('profile');
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/crear', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::get('/{user}/editar', [UserController::class, 'edit'])->name('edit');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserController:: class, 'destroy'])->name('destroy');
        Route::get('/check-ci', [UserController::class, 'checkCi'])->name('check-ci');
    });

    Route::prefix('auditoria')->name('auditoria.')->group(function () {
        Route::get('/', [AuditController::class, 'index'])->name('index');
        Route::get('/{audit}', [AuditController:: class, 'show'])->name('show');
        Route::post('/{audit}/mark-handled', [AuditController::class, 'markHandled'])->name('markHandled');
    });

    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [SettingsController::class, 'index'])->name('index');
        Route::post('/', [SettingsController::class, 'update'])->name('update');
    });

    Route::prefix('feedback')->name('feedback.')->group(function () {

        Route::get('/new', [FeedbackController::class, 'create'])->name('create');

        Route::post('/store', [FeedbackController:: class, 'store'])->name('store');

        Route::get('/dashboard', [FeedbackController::class, 'dashboard'])->name('dashboard');
    });

    Route::get('/ayuda', [HelpController::class, 'index'])->name('help');
});

Route::post('/consulta/webhook/public', [ConsultaController:: class, 'webhook'])->name('consulta.webhook.public');