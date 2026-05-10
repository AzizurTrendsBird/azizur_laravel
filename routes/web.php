<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/welcome', function () {
//     return view('welcome');
// });

Route::get('/about', function () {
    return view('about');
    
});

Route::get('/contact', function () {
    return view('contact');

});

Route::get('/product', function () {

    $pageTitle = "Product List Page";

    /* Products in the array */

    /* $products = [

        [
            'id' => '1',
            'name' => 'Mobile',
            'image' => 'mobile-1.jpg',
            'short_description' => "Mobile 1 short description."
        ],

        [
            'id' => '2',
            'name' => 'Mobile',
            'image' => 'mobile-2.png',
            'short_description' => "Mobile 2 short description."
        ],

        [
            'id' => '3',
            'name' => 'Mobile',
            'image' => 'mobile-3.jpg',
            'short_description' => "Mobile 3 short description."
        ],

        [
            'id' => '4',
            'name' => 'Mobile',
            'image' => 'mobile-4.png',
            'short_description' => "Mobile 4 short description."
        ],

        [
            'id' => '5',
            'name' => 'Mobile',
            'image' => 'mobile-5.jfif',
            'short_description' => "Mobile 5 short description."
        ],

        [
            'id' => '6',
            'name' => 'Airbud',
            'image' => 'airbud.webp',
            'short_description' => "Airbud short description."
        ],

        [
            'id' => '7',
            'name' => 'Charger',
            'image' => 'charger.webp',
            'short_description' => "Charger short description."
        ],

        [
            'id' => '8',
            'name' => 'Cover',
            'image' => 'cover.jpg',
            'short_description' => "Cover short description."
        ],

        [
            'id' => '9',
            'name' => 'Headphone',
            'image' => 'headphone-1.jpeg',
            'short_description' => "Headphone 1 short description."
        ],

        [
            'id' => '10',
            'name' => 'Headphone',
            'image' => 'headphone.webp',
            'short_description' => "Headphone 2 short description."
        ],
    ]; */

    /* Products as object */

    $products = (object)[

        (object)[
            'id' => '1',
            'name' => 'Mobile',
            'image' => 'mobile-1.jpg',
            'short_description' => "Mobile 1 short description."
        ],

        (object)[
            'id' => '2',
            'name' => 'Mobile',
            'image' => 'mobile-2.png',
            'short_description' => "Mobile 2 short description."
        ],

        (object)[
            'id' => '3',
            'name' => 'Mobile',
            'image' => 'mobile-3.jpg',
            'short_description' => "Mobile 3 short description."
        ],

        (object)[
            'id' => '4',
            'name' => 'Mobile',
            'image' => 'mobile-4.png',
            'short_description' => "Mobile 4 short description."
        ],

        (object)[
            'id' => '5',
            'name' => 'Mobile',
            'image' => 'mobile-5.jfif',
            'short_description' => "Mobile 5 short description."
        ],

        (object)[
            'id' => '6',
            'name' => 'Airbud',
            'image' => 'airbud.webp',
            'short_description' => "Airbud short description."
        ],

        (object)[
            'id' => '7',
            'name' => 'Charger',
            'image' => 'charger.webp',
            'short_description' => "Charger short description."
        ],

        (object)[
            'id' => '8',
            'name' => 'Cover',
            'image' => 'cover.jpg',
            'short_description' => "Cover short description."
        ],

        (object)[
            'id' => '9',
            'name' => 'Headphone',
            'image' => 'headphone-1.jpeg',
            'short_description' => "Headphone 1 short description."
        ],

        (object)[
            'id' => '10',
            'name' => 'Headphone',
            'image' => 'headphone.webp',
            'short_description' => "Headphone 2 short description."
        ],
    ];
    // $products = [];

    return view('product', compact('pageTitle', 'products'));
    
});


/* Product details page route */

Route::get('/product-details/{productId}', function ($productId) {
    echo $productId;

});