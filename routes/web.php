<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

// Auth routes (public)
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register')->middleware('auth:sanctum');

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Settings (Admin only)
    Route::middleware('role:admin')->group(function () {
        Route::get('/settings', function () {
            return view('settings.index');
        })->name('settings.index');
    });

    Route::get('/contacts', function () {
        return view('contacts.index');
    })->name('contacts.index');

    Route::get('/contacts/create', function () {
        return view('contacts.create');
    })->name('contacts.create');

    Route::get('/contacts/{id}', function ($id) {
        return view('contacts.show', ['id' => $id]);
    })->name('contacts.show');

    Route::get('/contacts/{id}/edit', function ($id) {
        return view('contacts.edit', ['id' => $id]);
    })->name('contacts.edit');

    Route::get('/matters', function () {
        return view('matters.index');
    })->name('matters.index');

    Route::get('/matters/create', function () {
        return view('matters.create');
    })->name('matters.create');

    Route::get('/matters/{id}', function ($id) {
        return view('matters.show', ['id' => $id]);
    })->name('matters.show');

    Route::get('/tasks', function () {
        return view('tasks.index');
    })->name('tasks.index');

    Route::get('/tasks/create', function () {
        return view('tasks.create');
    })->name('tasks.create');

    Route::get('/calendar', function () {
        return view('calendar.index');
    })->name('calendar.index');

    Route::get('/activities', function () {
        return view('activities.index');
    })->name('activities.index');

    Route::get('/activities/create', function () {
        return view('activities.create');
    })->name('activities.create');

    Route::get('/bills', function () {
        return view('bills.index');
    })->name('bills.index');

    Route::get('/bills/create', function () {
        return view('bills.create');
    })->name('bills.create');

    Route::get('/bills/{id}', function ($id) {
        return view('bills.show', ['id' => $id]);
    })->name('bills.show');
});
