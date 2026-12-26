<?php

use App\Events\MessageSent;
use App\Http\Controllers\FcmController;
use App\Http\Controllers\StripeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserWebController;
use App\Models\Admin;
use App\Models\Product;
use App\Models\User;
use App\Notifications\InvoiceCreated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name("welcome");

Route::get('/users', [UserController::class, 'index'])
    ->name('users.index')->middleware('auth');

Route::get('/users/create', [UserController::class, 'create'])
    ->name('users.create');

Route::post('/users', [UserController::class, 'store'])
    ->name('users.store');



Route::get('/users/edit/{user}', [UserController::class, 'edit'])
    ->name('users.edit');

Route::put('/users/{user}', [UserController::class, 'update'])
    ->name('users.update');

Route::delete('users/{user}', [UserController::class, 'destroy'])
    ->name('users.destroy');


Route::get('home', [UserController::class, 'home'])
    ->middleware(['auth'])->name('home');

Route::get('locale/{lang}', function ($lang) {
    session(['locale' => $lang]);
    return redirect()->back();
})->name('locale');

Route::get('login', function () {
    auth('admin')->attempt([
        'email' => "admin1@gmail.com",
        'password' => 12345
    ]);

    $admin = auth('admin')->user();

    auth('admin')->login($admin);
})->middleware('auth:admin');

Route::get('login/a', function () {
    $user = User::find(5);
    Auth::login($user);
});


Route::put('articles/{article}', [])->middleware('permission:edit articles');
Route::delete('articles/{article}', [])->middleware('permission:delete articles');
Route::post('articles/{article}/publish', []);
Route::post('articles/{article}/un-publish', [])->middleware('permission:unpublish articles');


Route::get('test', function () {
    $user = User::find(23);
    return view('test', compact('user'));
});

Route::group(['middleware' => 'auth'], function () {
    Route::post('articles/{article}/publish', []);
    Route::post('articles/{article}/un-publish', []);

    Route::get('test', function () {
        $user = User::find(23);
        return view('test', compact('user'));
    });
});

Route::get('send-whatsapp', function () {
    $instanceId = 'instance160821';
    $token = 'de1scxp1knylce6f';
    $response =
        Http::get("https://api.ultramsg.com/instance160821/messages/chat?token=de1scxp1knylce6f&to=+963939614142&body=Hello");


    dd($response);
    return $response->json();
});


Route::post('/fcm/register-token', [FcmController::class, 'storeToken'])->middleware('auth');

Route::get('send', [FcmController::class, 'send']);


Route::post('register', [UserWebController::class, 'register'])->name('register');
Route::get('register', [UserWebController::class, 'registerView'])->name('register.view');
Route::get('logout', [UserWebController::class, 'logout'])->name('logout');

Route::post('send-message', function (Request $request) {
    $message = $request->message;

    // MessageSent::dispatch($message);

    event(new MessageSent($message));
});

Route::get('chat', function () {
    return view('chat');
});


Route::post("pay", [StripeController::class, 'checkout'])->name('wallet.pay')->middleware('auth');


Route::get('payment', function () {
    return view('payment');
});
Route::get('products', function () {
    $products = Product::all();
    return view('products.index', compact('products'));
});
