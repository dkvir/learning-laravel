<?php

use Illuminate\Support\Facades\Route;
use App\Models\Idea;

Route::get('/', function () {
    // $ideas = Idea::query()
    //     ->when(request('state'), function ($query, $state) {
    //         $query->where('state', $state);
    //     })
    //     ->get();

    $ideas = Idea::all();


    return view('ideas', [
        'ideas' => $ideas
    ]);
});

Route::post('/ideas', function () {
    Idea::create([
        'description'=> request('idea'),
        'state' => 'pending'
    ]);

    return redirect('/');
});

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/about', function () {
//     return view('about');
// });

// Route::get('/contact', function () {
//     return view('contact');
// });
