<?php

use Illuminate\Support\Facades\Route; //allow to create routes
use Illuminate\Http\Request; //request method

Route::get('/', function () {
    return view('home');
});

//Add parameter using routes
Route::get("/contact/{firstname}/{lastname}", function ($firstname, $lastname) {
    return $firstname . " " . $lastname;
});

//Named routes
Route::get("/test", function () {
    return "This is a test";
})->name("testpage");

//Grouped routes
Route::get('/contact', function () {
    return view('contact');
});

Route::prefix('contact')->group(function () {
    Route::get('/company', function () {
        return view('company');
    });

    Route::get('/organization', function () {
        return view('organization');
    });
});


//POST route example
Route::post("/formsubmitted", function (Request $request) {

    //input validation
    $request->validate([
        'fullname' => 'required|min:3|max:30',
        //validation condition: non-empty, min 3 chars, max 30 chars 
        'email' => 'required|min:3|max:30|email'
        //validation condition: non-empty, min 3 chars, max 30 chars, email-form
    ]);

    $fullname = $request->input("fullname");
    $email = $request->input("email");
    // $fullname = $_POST["fullname"];
    return "Your fullname is $fullname, your email is $email";
})->name("formsubmitted");
