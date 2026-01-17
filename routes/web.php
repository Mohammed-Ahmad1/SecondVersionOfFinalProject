<?php

use Illuminate\Support\Facades\Route;

// Home route
Route::get('/', function () {
    return view('welcome');
});

// Admin Routes
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');

Route::get('/admin/users', function () {
    return view('admin.users');
})->name('admin.users.index');

Route::get('/admin/books', function () {
    return view('admin.books');
})->name('admin.books.index');

Route::get('/admin/categories', function () {
    return view('admin.categories');
})->name('admin.categories.index');

Route::get('/admin/authors', function () {
    return view('admin.authors');
})->name('admin.authors.index');

Route::get('/admin/orders', function () {
    return view('admin.orders');
})->name('admin.orders.index');

Route::get('/admin/stock', function () {
    return view('admin.stock');
})->name('admin.stock.index');

Route::get('/admin/coupons', function () {
    return view('admin.coupons');
})->name('admin.coupons.index');

Route::get('/admin/reviews', function () {
    return view('admin.reviews');
})->name('admin.reviews.index');

Route::get('/admin/settings', function () {
    return view('admin.settings');
})->name('admin.settings.index');


// Route::get('/test-view', function () {
//     // This will show all available views
//     $views = \File::allFiles(resource_path('views'));
//     $viewNames = [];
//     foreach ($views as $view) {
//         $path = str_replace(resource_path('views') . DIRECTORY_SEPARATOR, '', $view->getPathname());
//         $path = str_replace('.blade.php', '', $path);
//         $path = str_replace(DIRECTORY_SEPARATOR, '.', $path);
//         $viewNames[] = $path;
//     }
//     return response()->json($viewNames);
// });