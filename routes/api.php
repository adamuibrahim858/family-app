<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\PersonController;
use App\Http\Controllers\Api\HusbandController;
use App\Http\Controllers\Api\WifeController;
use App\Http\Controllers\Api\MarriageController;
use App\Http\Controllers\Api\ChildController;
use App\Http\Controllers\Api\GalleryController;
use App\Http\Controllers\Api\DocumentaryController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\FamilyHistoryController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\DashboardController;

/*
|--------------------------------------------------------------------------
| Public Authentication Endpoints (Rate Limited)
|--------------------------------------------------------------------------
*/
Route::prefix('auth')->middleware('throttle:auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
});

/*
|--------------------------------------------------------------------------
| Authenticated Family Member Routes (Require Active Sanctum Bearer Token)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:sanctum', 'active', 'throttle:api'])->group(function () {
    // Auth Protected
    Route::post('auth/logout', [AuthController::class, 'logout']);
    Route::get('auth/profile', [AuthController::class, 'profile']);
    Route::post('auth/change-password', [AuthController::class, 'changePassword']);

    // Persons Read Routes (PII protected behind authentication)
    Route::get('persons', [PersonController::class, 'index']);
    Route::get('persons/relationship', [PersonController::class, 'relationship']);
    Route::get('persons/{person}', [PersonController::class, 'show']);
    Route::get('persons/{id}/parents', [PersonController::class, 'parents']);
    Route::get('persons/{id}/children', [PersonController::class, 'children']);
    Route::get('persons/{id}/spouses', [PersonController::class, 'spouses']);
    Route::get('persons/{id}/tree', [PersonController::class, 'tree']);

    // Persons Self/Admin Write Operations (enforced in PersonController)
    Route::post('persons', [PersonController::class, 'store']);
    Route::put('persons/{person}', [PersonController::class, 'update']);
    Route::patch('persons/{person}', [PersonController::class, 'update']);

    // Husbands, Wives, Marriages & Children Read Routes
    Route::get('husbands', [HusbandController::class, 'index']);
    Route::get('husbands/{husband}', [HusbandController::class, 'show']);
    Route::get('wives', [WifeController::class, 'index']);
    Route::get('wives/{wife}', [WifeController::class, 'show']);
    Route::get('marriages', [MarriageController::class, 'index']);
    Route::get('marriages/{marriage}', [MarriageController::class, 'show']);
    Route::get('marriages/{id}/children', [MarriageController::class, 'children']);
    Route::get('children', [ChildController::class, 'index']);
    Route::get('children/{child}', [ChildController::class, 'show']);

    // Content Read Routes
    Route::get('galleries', [GalleryController::class, 'index']);
    Route::get('galleries/{gallery}', [GalleryController::class, 'show']);
    Route::get('histories', [FamilyHistoryController::class, 'index']);
    Route::get('histories/{history}', [FamilyHistoryController::class, 'show']);
    Route::get('documentaries', [DocumentaryController::class, 'index']);
    Route::get('documentaries/{documentary}', [DocumentaryController::class, 'show']);
    Route::get('events', [EventController::class, 'index']);
    Route::get('events/{event}', [EventController::class, 'show']);
    Route::get('events/{id}/attendees', [EventController::class, 'attendees']);
    Route::get('events/{id}/participants', [EventController::class, 'participants']);

    // Documentaries Member/Admin Operations (ownership checked in controller)
    Route::post('documentaries', [DocumentaryController::class, 'store']);
    Route::put('documentaries/{documentary}', [DocumentaryController::class, 'update']);
    Route::patch('documentaries/{documentary}', [DocumentaryController::class, 'update']);
    Route::delete('documentaries/{documentary}', [DocumentaryController::class, 'destroy']);

    // Events Member RSVP
    Route::post('events/{id}/rsvp', [EventController::class, 'rsvp']);

    // Notifications & Dashboard
    Route::get('notifications', [NotificationController::class, 'index']);
    Route::post('notifications/{id}/read', [NotificationController::class, 'markAsRead']);
    Route::get('dashboard/statistics', [DashboardController::class, 'statistics']);

    /*
    |----------------------------------------------------------------------
    | Admin Management Routes (Require super_admin or admin role)
    |----------------------------------------------------------------------
    */
    Route::middleware('role:super_admin,admin')->group(function () {
        Route::delete('persons/{person}', [PersonController::class, 'destroy']);

        // Husbands & Wives Write Operations
        Route::post('husbands', [HusbandController::class, 'store']);
        Route::put('husbands/{husband}', [HusbandController::class, 'update']);
        Route::patch('husbands/{husband}', [HusbandController::class, 'update']);
        Route::delete('husbands/{husband}', [HusbandController::class, 'destroy']);

        Route::post('wives', [WifeController::class, 'store']);
        Route::put('wives/{wife}', [WifeController::class, 'update']);
        Route::patch('wives/{wife}', [WifeController::class, 'update']);
        Route::delete('wives/{wife}', [WifeController::class, 'destroy']);

        // Marriages Write Operations
        Route::post('marriages', [MarriageController::class, 'store']);
        Route::put('marriages/{marriage}', [MarriageController::class, 'update']);
        Route::patch('marriages/{marriage}', [MarriageController::class, 'update']);
        Route::delete('marriages/{marriage}', [MarriageController::class, 'destroy']);

        // Children Write Operations
        Route::post('children', [ChildController::class, 'store']);
        Route::put('children/{child}', [ChildController::class, 'update']);
        Route::patch('children/{child}', [ChildController::class, 'update']);
        Route::delete('children/{child}', [ChildController::class, 'destroy']);

        // Galleries & Histories Write Operations
        Route::post('galleries', [GalleryController::class, 'store']);
        Route::put('galleries/{gallery}', [GalleryController::class, 'update']);
        Route::patch('galleries/{gallery}', [GalleryController::class, 'update']);
        Route::delete('galleries/{gallery}', [GalleryController::class, 'destroy']);

        Route::post('histories', [FamilyHistoryController::class, 'store']);
        Route::put('histories/{history}', [FamilyHistoryController::class, 'update']);
        Route::patch('histories/{history}', [FamilyHistoryController::class, 'update']);
        Route::delete('histories/{history}', [FamilyHistoryController::class, 'destroy']);

        // Events Management Operations
        Route::post('events', [EventController::class, 'store']);
        Route::put('events/{event}', [EventController::class, 'update']);
        Route::patch('events/{event}', [EventController::class, 'update']);
        Route::delete('events/{event}', [EventController::class, 'destroy']);
        Route::post('events/{id}/participants', [EventController::class, 'addParticipant']);
        Route::delete('events/{id}/participants/{person_id}', [EventController::class, 'removeParticipant']);
    });
});
