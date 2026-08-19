<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SpeakerController;
use App\Http\Controllers\Auth\LoginRegisterController;

Route::controller(LoginRegisterController::class)->group(function() {
    Route::get('/login', 'login')->name('login');
    Route::get('/', 'login')->name('login');
    Route::get('/register', 'register')->name('register');
    Route::post('/store', 'store')->name('store');
    Route::post('/authenticate', 'authenticate')->name('authenticate');

});


 Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('pages.dashboard.ecommerce', ['title' => 'E-commerce Dashboard']);
    })->name('dashboard');
    // calender pages
    Route::get('/speakers', [SpeakerController::class, 'index'])->name('speakers');
    Route::get('/speaker/create', [SpeakerController::class, 'create'])->name('speakers.create');
    Route::post('/speaker/store/', [SpeakerController::class, 'store'])->name('speaker.store');


    // Hall pages
     Route::get('/halls', function () {
        return view('pages.halls.halls-list', ['title' => 'Halls List']);
    })->name('halls');
    Route::get('/hall/create', function () {
        return view('pages.halls.halls-create', ['title' => 'Halls Form']);
    })->name('halls.create');
    // Sessions pages
    Route::get('/sessions', [function () {
            return view('pages.sessions.sessions-list', ['title' => 'Sessions']);
        }])->name('sessions');
    Route::get('/session/create', function () {
        return view('pages.sessions.sessions-create', ['title' => 'Sessions']);
    })->name('sessions.create');
    Route::post('/session/store', function () {
        return view('pages.sessions.sessions-create', ['title' => 'Sessions']);
    })->name('sessions.store');

    // Track pages
    Route::get('/tracks', function () {
        return view('pages.tracks.tracks-list', ['title' => 'Tracks']);
    })->name('tracks');
    Route::get('/tracks/create', function () {
        return view('pages.tracks.tracks-list', ['title' => 'Tracks']);
    })->name('tracks.create');

    Route::get('/home', [LoginRegisterController::class, 'home'])->name('home');
    Route::post('/logout', [LoginRegisterController::class, 'logout'])->name('logout');
});


// profile pages
Route::get('/profile', function () {
    return view('pages.profile', ['title' => 'Profile']);
})->name('profile');

// form pages
Route::get('/form-elements', function () {
    return view('pages.form.form-elements', ['title' => 'Form Elements']);
})->name('form-elements');

// tables pages
Route::get('/basic-tables', function () {
    return view('pages.tables.basic-tables', ['title' => 'Basic Tables']);
})->name('basic-tables');

// pages

Route::get('/blank', function () {
    return view('pages.blank', ['title' => 'Blank']);
})->name('blank');

// error pages
Route::get('/error-404', function () {
    return view('pages.errors.error-404', ['title' => 'Error 404']);
})->name('error-404');

// chart pages
Route::get('/line-chart', function () {
    return view('pages.chart.line-chart', ['title' => 'Line Chart']);
})->name('line-chart');

Route::get('/bar-chart', function () {
    return view('pages.chart.bar-chart', ['title' => 'Bar Chart']);
})->name('bar-chart');


// authentication pages
Route::get('/signin', function () {
    return view('pages.auth.signin', ['title' => 'Sign In']);
})->name('signin');

Route::get('/signup', function () {
    return view('pages.auth.signup', ['title' => 'Sign Up']);
})->name('signup');

// ui elements pages
Route::get('/alerts', function () {
    return view('pages.ui-elements.alerts', ['title' => 'Alerts']);
})->name('alerts');

Route::get('/avatars', function () {
    return view('pages.ui-elements.avatars', ['title' => 'Avatars']);
})->name('avatars');

Route::get('/badge', function () {
    return view('pages.ui-elements.badges', ['title' => 'Badges']);
})->name('badges');

Route::get('/buttons', function () {
    return view('pages.ui-elements.buttons', ['title' => 'Buttons']);
})->name('buttons');

Route::get('/image', function () {
    return view('pages.ui-elements.images', ['title' => 'Images']);
})->name('images');

Route::get('/videos', function () {
    return view('pages.ui-elements.videos', ['title' => 'Videos']);
})->name('videos');






















