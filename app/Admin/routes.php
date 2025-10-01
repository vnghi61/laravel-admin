<?php

use App\Admin\Controllers\BookingController;
use Encore\Admin\Facades\Admin;
use Illuminate\Routing\Router;

Admin::routes();

Route::group([
    'prefix'        => config('admin.route.prefix'),
    'namespace'     => config('admin.route.namespace'),
    'middleware'    => config('admin.route.middleware'),
    'as'            => config('admin.route.prefix') . '.',
], function (Router $router) {

    // Dashboard
    $router->get('/', 'HomeController@index')->name('home');

    // ===== SERVICE =====
    $router->resource('service-categories', 'ServiceCategoryController');
    $router->resource('services', 'ServiceController');

    // ===== BOOKING =====
    $router->resource('bookings', 'BookingController');
    $router->resource('invoices', 'InvoiceController');

    // ===== PROMOTION =====
    $router->resource('promotions', 'PromotionController');
    $router->resource('promotion-user', 'PromotionUserController');

    // ===== NEWS =====
    $router->resource('news', 'NewsController');
    $router->resource('news-categories', 'NewsCategoryController');
});
