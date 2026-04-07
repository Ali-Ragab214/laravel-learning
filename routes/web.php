<?php

use App\Http\Controllers\Controller;
use App\Http\Controllers\day1Controller;
use App\Http\Controllers\PersonController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
// Route::get('/', function () {
//     return view('welcome');
// });

Route::resource('/products',day1Controller::class);
Route::resource('/persons',PersonController::class);
Route::resource('/orders',OrderController::class);


// مش هينفع نعمل لوجين وريحستر نستخدملهم resource
Route::get('/register',[AuthController::class, 'showRegister'])->name('showRegister');
Route::post('/register',[AuthController::class, 'register'])->name('register');//->middleware('can:admin'); //register request must be authenticated to access the register method because we want to prevent unauthenticated users from registering and we want to allow only authenticated users to register new users and this is a common practice in many applications to prevent spam registrations and to allow only authorized users to create new accounts.
//register request must be authenticated to access the register method because we want to prevent unauthenticated users from registering and we want to allow only authenticated users to register new users and this is a common practice in many applications to prevent spam registrations and to allow only authorized users to create new accounts.
//we use middleware to protect the register route and we can use auth middleware to protect the route and it will check if the user is authenticated or not and if the user is not authenticated it will redirect the user to the login page and if the user is authenticated it will allow the user to access the register page and register new users.
//'auth' middleware will check if the user is authenticated or not and if the user is not authenticated it will redirect the user to the login page and if the user is authenticated it will allow the user to access the register page and register new users.

Route::get('/login',[AuthController::class, 'showLogin'])->name('showLogin');
//'guest' middleware will check if the user is not authenticated and if the user is authenticated it will redirect the user to the home page and if the user is not authenticated it will allow the user to access the login page and login to the application.
Route::post('/login',[AuthController::class, 'login'])->name('login');
Route::post('/logout',[AuthController::class, 'logout'])->name('logout');


// Route::middleware('auth')->group(function () {
//     Route::resource('/persons',PersonController::class);
//     Route::resource('/orders',OrderController::class);
//     //anything u need to apply 'auth' middleware on
// });

//there are two ways in laravel to make Authorization :
//1- Using Middleware
//2- Using Gates and Policies
//Policies : are classes that organize authorization logic around a particular model or resource. For example, you might have a PostPolicy that contains methods to determine if a user can view, create, update, or delete a post. Each method in the policy corresponds to a specific action and contains the logic to determine if the user has permission to perform that action on the given model instance.
//gates: are a more general way to define authorization logic that is not necessarily tied to a specific model. Gates are defined using closures and can be used to determine if a user has permission to perform a specific action, regardless of the model or resource involved. For example, you might define a gate called 'edit-settings' that checks if the user has the necessary role or permission to edit application settings, without being tied to any specific model.
//gates بعض اللوجيك لو عديته يبقا انت اوثورايزد
//polices:  لما نعوز نعمل علاقات كتيره بين الموديلز وبعضها






