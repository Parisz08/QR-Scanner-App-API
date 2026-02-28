<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\TicketController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

//route group

Route::group(['middleware' => ['auth:sanctum']], function() {
    //Get User
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    //logout
    Route::post('/logout', [AuthController::class, 'logout']);
    //get event index
    Route::get('/event', [EventController::class, 'index']);
    //get event detail
    Route::get('/event/{eventId}', [EventController::class, 'show']);
    
    //Admin Only
    Route::group(['middleware' => ['role:admin']], function() {
        //create event
        Route::post('/event', [EventController::class, 'store']);
        //update event
        Route::post('/event/{eventId}', [EventController::class, 'update']);
         //delete event
        Route::delete('/event/{eventId}', [EventController::class, 'delete']);
         //get ticket list by event
        Route::get('/event/{eventId}/ticket', [TicketController::class, 'indexByEvent']);
        //checkIn
        Route::patch('/checkin', [TicketController::class, 'checkin']);
    });

    //attendee only
        Route::group(['middleware' => ['role:attendee']], function() {
            //reserve ticket
        Route::post('/event/{eventId}/reserve', [TicketController::class, 'store']);
            //My ticket list
        Route::get('/my-tickets', [TicketController::class, 'indexByUser']);
            //cancel ticket
        Route::patch('/ticket/{ticketId}/cancel', [TicketController::class, 'cancel']);
    });
});

Route::group([], function() {
    //Register
    Route::post('/register', [AuthController::class, 'register']);
    //Login
    Route::post('/login', [AuthController::class, 'login']);
});