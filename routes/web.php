<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Livewire\Auth\Login as AuthLogin;
use App\Livewire\Dashboard\Index as DashboardIndex;
use App\Livewire\Persons\Index as PersonsIndex;
use App\Livewire\Persons\Form as PersonsForm;
use App\Livewire\Persons\Show as PersonsShow;
use App\Livewire\Husbands\Index as HusbandsIndex;
use App\Livewire\Wives\Index as WivesIndex;
use App\Livewire\Marriages\Index as MarriagesIndex;
use App\Livewire\Children\Index as ChildrenIndex;
use App\Livewire\FamilyTree\Index as FamilyTreeIndex;
use App\Livewire\Histories\Index as HistoriesIndex;
use App\Livewire\Galleries\Index as GalleriesIndex;
use App\Livewire\Documentaries\Index as DocumentariesIndex;
use App\Livewire\Events\Index as EventsIndex;
use App\Livewire\Notifications\Index as NotificationsIndex;
use App\Livewire\Reports\Index as ReportsIndex;
use App\Livewire\Admin\Users as AdminUsers;
use App\Livewire\Admin\Roles as AdminRoles;
use App\Livewire\Admin\Permissions as AdminPermissions;
use App\Livewire\Admin\AuditLogs as AdminAuditLogs;
use App\Livewire\Admin\ActivityLogs as AdminActivityLogs;
use App\Livewire\Admin\Settings as AdminSettings;

// Authentication Guest Routes
Route::get('/login', AuthLogin::class)->name('login');

// Logout Route
Route::post('/logout', function () {
    Auth::logout();
    session()->invalidate();
    session()->regenerateToken();
    return redirect()->route('login');
})->name('logout');

// Root Route Redirect
Route::get('/', function () {
    return redirect()->route('admin.dashboard');
});

// Protected Admin Portal Routes (Requires Authentication)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/', DashboardIndex::class)->name('dashboard');
    Route::get('/dashboard', DashboardIndex::class);

    // Direct Persons Profile Alias
    Route::get('/persons/{person}', PersonsShow::class);

    // Family Module
    Route::prefix('family')->name('family.')->group(function () {
        Route::get('/persons', PersonsIndex::class)->name('persons.index');
        Route::get('/persons/create', PersonsForm::class)->name('persons.create');
        Route::get('/persons/{person}/edit', PersonsForm::class)->name('persons.edit');
        Route::get('/persons/{person}', PersonsShow::class)->name('persons.show');

        Route::get('/husbands', HusbandsIndex::class)->name('husbands.index');
        Route::get('/wives', WivesIndex::class)->name('wives.index');
        Route::get('/marriages', MarriagesIndex::class)->name('marriages.index');
        Route::get('/children', ChildrenIndex::class)->name('children.index');
        Route::get('/tree', FamilyTreeIndex::class)->name('tree.index');
    });

    // Content Module
    Route::prefix('content')->name('content.')->group(function () {
        Route::get('/histories', HistoriesIndex::class)->name('histories.index');
        Route::get('/galleries', GalleriesIndex::class)->name('galleries.index');
        Route::get('/documentaries', DocumentariesIndex::class)->name('documentaries.index');
    });

    // Communication
    Route::prefix('communication')->name('communication.')->group(function () {
        Route::get('/events', EventsIndex::class)->name('events.index');
        Route::get('/notifications', NotificationsIndex::class)->name('notifications.index');
    });

    // Reports
    Route::get('/reports', ReportsIndex::class)->name('reports.index');

    // Administration & System
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/users', AdminUsers::class)->name('users.index');
        Route::get('/roles', AdminRoles::class)->name('roles.index');
        Route::get('/permissions', AdminPermissions::class)->name('permissions.index');
        Route::get('/audit-logs', AdminAuditLogs::class)->name('audit-logs.index');
        Route::get('/activity-logs', AdminActivityLogs::class)->name('activity-logs.index');
        Route::get('/settings', AdminSettings::class)->name('settings.index');
    });
});
