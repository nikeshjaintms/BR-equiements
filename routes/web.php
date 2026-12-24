<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::controller(App\Http\Controllers\UserController::class)->group(function () {
    Route::get('/', 'index')->name('home');
    Route::get('/about_us', 'about_us')->name('about_us');
    Route::get('/product/{products:slug}', 'product')->name('product');
    Route::get('/our_clients/{slug?}', 'our_clients')->name('our_clients');
    Route::get('/image_gallery', 'image_gallery')->name('image_gallery');
    Route::get('/blogs', 'blogs')->name('blogs');
    Route::get('/blog/{slug}', 'blog_detail')->name('blog_detail');
    Route::get('/contact_us', 'contact_us')->name('contact_us');
    Route::get('/brochure', 'brochure')->name('brochure');
});

Route::post('send_email', [App\Http\Controllers\MailController::class, 'sendEmail'])->name('send_email');

Route::group(['prefix' => '/admin'], function () {
    Route::controller(App\Http\Controllers\AuthenticationController::class)->group(function () {
        Route::get('/login', 'login')->name('login');
        Route::post('/login', 'authenticate')->name('authenticate');
        Route::get('/logout', 'logout')->name('logout');
    });

    Route::controller(App\Http\Controllers\AdminController::class)->group(function () {
        Route::get('', 'index')->name('admin_home')->middleware('CheckRoles');
        Route::post('/run-command', 'runCommand')->name('admin.run_command')->middleware('CheckRoles');
    });

    Route::post('products/upload-image-chunk', [App\Http\Controllers\ProductsController::class, 'uploadImageChunk'])->name('products.upload_image_chunk');
    Route::resource('products', App\Http\Controllers\ProductsController::class);

    Route::resource('product_details', App\Http\Controllers\ProductDetailsController::class);

    Route::resource('client_categories', App\Http\Controllers\ClientCategoryController::class);

    Route::resource('client_sub_categories', App\Http\Controllers\ClientSubCategoryController::class);

    Route::resource('client_details', App\Http\Controllers\ClientDetailsController::class);

    Route::get('/get-subcategories/{category}', [App\Http\Controllers\ClientDetailsController::class, 'getSubcategories'])->name('get-subcategories');

    Route::resource('gallery_categories', App\Http\Controllers\GalleryCategoryController::class);

    Route::post('galleries/upload-chunk', [App\Http\Controllers\GalleryController::class, 'uploadChunk'])->name('galleries.upload_chunk');
    Route::post('galleries/update-order', [App\Http\Controllers\GalleryController::class, 'updateOrder'])->name('galleries.update_order');
    Route::resource('galleries', App\Http\Controllers\GalleryController::class);

    Route::post('section_galleries/clear', [App\Http\Controllers\SectionGalleryController::class, 'clear'])->name('section_galleries.clear');
    Route::post('section_galleries/update-order', [App\Http\Controllers\SectionGalleryController::class, 'updateOrder'])->name('section_galleries.update_order');
    Route::resource('section_galleries', App\Http\Controllers\SectionGalleryController::class)->except(['show']);
    Route::post('section_galleries/{section_gallery}/set-cover', [App\Http\Controllers\SectionGalleryController::class, 'setCover'])->name('section_galleries.set_cover');
    Route::post('section_galleries/{section_gallery}/toggle-active', [App\Http\Controllers\SectionGalleryController::class, 'toggleActive'])->name('section_galleries.toggle_active');

    Route::resource('blogs', App\Http\Controllers\BlogController::class);

    Route::resource('seo', App\Http\Controllers\SeoController::class);

    Route::resource('inquiries', App\Http\Controllers\InquiryController::class);

    Route::resource('popups', App\Http\Controllers\PopupController::class);

    Route::post('brochures/upload-chunk', [App\Http\Controllers\BrochureController::class, 'uploadChunk'])->name('brochures.upload_chunk');
    Route::resource('brochures', App\Http\Controllers\BrochureController::class)->except(['show']);
    Route::post('brochures/{brochure}/activate', [App\Http\Controllers\BrochureController::class, 'activate'])->name('brochures.activate');

    Route::controller(App\Http\Controllers\MailMergeController::class)->prefix('mail-merge')->name('mail_merge.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/preview', 'preview')->name('preview');
        Route::post('/send', 'send')->name('send');
        Route::delete('/template/{template}', 'deleteTemplate')->name('delete_template');
    });

    // Route::controller(App\Http\Controllers\ProductsController::class)->group(function () {
    //     Route::get('add_product', 'add_product')->name('add_product');
    //     Route::post('addproduct', 'store')->name('addproduct');
    //     Route::get('display_product', 'display_product')->name('display_product');
    //     Route::get('edit_product/{id}', 'edit_product')->name('edit_product');
    //     Route::post('update_product/{id}', 'update')->name('update_product');
    //     Route::delete('delete_product/{id}', 'destroy')->name('delete_product.destroy');
    // });

    // Route::controller(App\Http\Controllers\ProductDetailsController::class)->group(function () {
    //     Route::get('add_product_details', 'add_product_details')->name('add_product_details');
    //     Route::post('addproductdetails', 'store')->name('addproductdetails');
    //     Route::get('display_product_details', 'display_product_details')->name('display_product_details');
    //     Route::get('edit_product_details/{id}', 'edit_product_details')->name('edit_product_details');
    //     Route::post('update_product_details/{id}', 'update')->name('update_product_details');
    //     Route::delete('delete_product_details/{id}', 'destroy')->name('delete_product_details.destroy');
    // });

    // Route::get('my_profile', [ProfileController::class, 'index'])->name('my_profile');
    // Route::post('update/password', [ProfileController::class, 'updatePassword'])->name('update.password');

});