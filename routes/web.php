
<?php

use Illuminate\Support\Facades\Route;
use App\Http\controllers\pageController;
use App\Http\controllers\homeController;
use App\Http\controllers\formController;
use App\Http\Controllers\ContactController;

// use App\Http\controllers\homeController;
// use App\Http\Controllers\PageController;

// use App\Http\Controllers\PageController;

Route::get('/user/{name}', [PageController::class, 'user']);


Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function () {
    return 'Hello Laravel!';
});

Route::get('/html', function () {
    return '<h1>This is HTML from Laravel</h1>';
});

Route::get('/test', function () {
    return view('test');
});

Route::get('/jft',function(){
    return '<h1> This is just for test <h1>';
});

// Route::get('/jft', function () {
//     return '<h1>This is jft from Laravel</h1>';
// });
Route::get('/jft2',function(){
    return View('jft2');
});

Route::get('/user/{name}',function($name){
return "Hello $name";
});
Route::get('/post/{id}/{title}',function($id,$title){
    return "Post ID:  $id <br> Title : $title";
});

// This is from Controller

// Route::get('/hello_controller',[pageController::class,'hello']);/
Route::get('/hello-controller', [PageController::class, 'hello']);

Route::get('/page',[pageController::class,'page']);

route::get('/home/{name}',[homeController::class, 'home']);

Route::get('/users/{id}',[pageController::class,'show'])->name('users.show');


// Bad Route Notation

Route::get('/admin/dashboard',function(){});
Route::get('/admin/user',function(){});
Route::get('/admin/setting',function(){});

// Good Route Notation

Route::prefix('admin')->group(function(){
    Route::get('dashboard',function(){});   //admin/dashboard
    Route::get('user',function(){});        //admin/user
    Route::get('setting',function(){});     //admin/setting
});

// Route::prefix('admin')   //Add admin Before All Route Inside!phpphp


Route::prefix('blog')->group(function () {
    Route::get('/', function () {
        return 'Blog Home';
    });

    Route::get('/post', function () {
        return 'All Posts';
    });
});

Route::get('/form',function(){
    return view('form');
});
Route::post('/submit',[formController::class,'submit']);

Route::get('/', function () {
    return view('home', ['username' => 'Shafiq']);

});


Route::get('/contact', function () {
    return view('contact');
});

Route::post('/contact', [ContactController::class, 'submit']);
return redirect('/contact')->with('success', 'Message Sent');

