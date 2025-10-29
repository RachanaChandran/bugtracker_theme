<?php

use App\Http\Controllers\Account\SettingsController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ParameterMasterController;
use App\Http\Controllers\Auth\SocialiteLoginController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LanguageMasterController;
use App\Http\Controllers\Documentation\LayoutBuilderController;
use App\Http\Controllers\Documentation\ReferencesController;
use App\Http\Controllers\Logs\AuditLogsController;
use App\Http\Controllers\Logs\SystemLogsController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\Identity\CustomerController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\RolesController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\PushNotificationController;
use App\Http\Controllers\SendNotificationController;
use App\Http\Controllers\SubCategoryController;
use App\Http\Controllers\UsersController;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return redirect('index');
// });

$menu = theme()->getMenu();
array_walk($menu, function ($val) {
    if (isset($val['path'])) {
        $route = Route::get($val['path'], [PagesController::class, 'index']);

        // Exclude documentation from auth middleware
        if (!Str::contains($val['path'], 'documentation')) {
            $route->middleware('auth');
        }

        // Custom page demo for 500 server error
        if (Str::contains($val['path'], 'error-500')) {
            Route::get($val['path'], function () {
                abort(500, 'Something went wrong! Please try again later.');
            });
        }
    }
});

// Documentations pages
Route::prefix('documentation')->group(function () {
    Route::get('getting-started/references', [ReferencesController::class, 'index']);
    Route::get('getting-started/changelog', [PagesController::class, 'index']);
    Route::resource('layout-builder', LayoutBuilderController::class)->only(['store']);
});

Route::middleware('auth')->group(function () {
    // Account pages

    Route::prefix('account')->group(function () {
        Route::get('settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::put('settings', [SettingsController::class, 'update'])->name('settings.update');
        Route::put('settings/email', [SettingsController::class, 'changeEmail'])->name('settings.changeEmail');
        Route::put('settings/password', [SettingsController::class, 'changePassword'])->name('settings.changePassword');
    });
    // //profile pages
    Route::prefix('identity')->group(function () {
        Route::get('profile', [CustomerController::class, 'index'])->name('profile.index');
        Route::get('profile/trash', [CustomerController::class, 'trash'])->name('profile.trash');
        Route::get('profile/create', [CustomerController::class, 'create'])->name('profile.create');
        Route::post('profile/store', [CustomerController::class, 'store'])->name('profile.store');
        Route::get('profile/edit/{id}', [CustomerController::class, 'edit'])->name('profile.edit');
        Route::put('profile/update/{id}', [CustomerController::class, 'update'])->name('profile.update'); // Change to PUT
        Route::delete('profile/destroy/{id}', [CustomerController::class, 'destroy'])->name('profile.destroy');
        Route::delete('/profile/forceDelete/{id}', [CustomerController::class, 'forceDelete'])->name('profile.forceDelete');
        Route::patch('profile/restore/{id}', [CustomerController::class, 'restore'])->name('profile.restore');
        Route::get('profile/export', [CustomerController::class, 'exportData'])->name('profile.export');
    });
    // //roles
    Route::get('roles', [RolesController::class, 'index'])->name('roles.index');

    Route::get('create_role', [RolesController::class, 'create'])->name('create_role');
    Route::post('add_role', [RolesController::class, 'store'])->name('add_role');
    Route::get('edit_role/{id}', [RolesController::class, 'edit'])->name('edit_role');
    Route::post('update_role/{id}', [RolesController::class, 'update'])->name('update_role');
    Route::delete('role/destroy/{id}', [RolesController::class, 'destroy'])->name('role.destroy');
    Route::get('role/view/{id}', [RolesController::class, 'view'])->name('role.view');

    // //users
    Route::resource('users', UsersController::class)->only(['index', 'destroy']);
    Route::get('create_user', [UsersController::class, 'create'])->name('create_user');
    Route::post('add_user', [UsersController::class, 'store'])->name('add_user');
    Route::get('edit_user/{id}', [UsersController::class, 'edit'])->name('edit_user');
    Route::post('update_user/{id}', [UsersController::class, 'update'])->name('update_user');
    Route::delete('user/destroy/{id}', [UsersController::class, 'destroy'])->name('user.destroy');
    Route::get('user/view/{id}', [UsersController::class, 'view'])->name('user.view');

    ////setting 
    Route::prefix('setting')->group(function () {
        // social_media
        Route::get('social_media', [SettingController::class, 'index'])->name('social_media.index');
        Route::get('social_media/create', [SettingController::class, 'create'])->name('social_media.create');
        Route::post('social_media/store', [SettingController::class, 'store'])->name('social_media.store');
        Route::get('social_media/edit/{id}', [SettingController::class, 'edit'])->name('social_media.edit');
        Route::post('social_media/update', [SettingController::class, 'update'])->name('social_media.update');
        Route::delete('social_media/destroy/{id}', [SettingController::class, 'destroy'])->name('social_media.destroy');
        // Push Notification
        Route::get('push_notification', [PushNotificationController::class, 'index'])->name('push_notification.index');
        Route::post('push_notification/store', [PushNotificationController::class, 'store'])->name('push_notification.store');
        // Send Notification
        Route::get('send_notification', [SendNotificationController::class, 'index'])->name('send_notification.index');
        Route::get('send_notification/create', [SendNotificationController::class, 'create'])->name('send_notification.create');
        Route::post('send_notification/store', [SendNotificationController::class, 'store'])->name('send_notification.store');
        Route::delete('send_notification/destroy/{id}', [SendNotificationController::class, 'destroy'])->name('send_notification.destroy');

    });


    //Parameter Master
    Route::resource('parameters', ParameterMasterController::class)->only(['index']);

    Route::get('parameter', [ParameterMasterController::class, 'index'])->name('parameter.index');
    Route::get('create_parameter', [ParameterMasterController::class, 'create'])->name('create_parameter');
    Route::post('add_parameter', [ParameterMasterController::class, 'store'])->name('add_parameter');
    Route::get('edit_parameter/{id}', [ParameterMasterController::class, 'edit'])->name('edit_parameter');
    Route::put('update_parameter/{id}', [ParameterMasterController::class, 'update'])->name('update_parameter');
    Route::get('paramter/view/{id}', [ParameterMasterController::class, 'view'])->name('parameter.view');

    //Category
    Route::resource('categories', CategoryController::class);

    Route::get('category', [CategoryController::class, 'index'])->name('category.index');
    Route::get('create_category', [CategoryController::class, 'create'])->name('create_category');
    Route::post('add_category', [CategoryController::class, 'store'])->name('add_category');
    Route::get('edit_category/{id}', [CategoryController::class, 'edit'])->name('edit_category');
    Route::put('update_category/{id}', [CategoryController::class, 'update'])->name('update_category');
    Route::delete('category/destroy/{id}', [CategoryController::class, 'destroy'])->name('category.destroy');

    Route::resource('sub_categories', SubCategoryController::class);
    
    //News Post
    Route::resource('newses', NewsController::class)->only(['index']);
    

    Route::get('news', [NewsController::class, 'index'])->name('news.index');
    Route::get('create_news', [NewsController::class, 'create'])->name('create_news');
    Route::post('add_news', [NewsController::class, 'store'])->name('add_news');
    Route::get('edit_news/{id}', [NewsController::class, 'edit'])->name('edit_news');
    Route::put('update_news/{id}', [NewsController::class, 'update'])->name('update_news');
    Route::delete('news/destroy/{id}', [NewsController::class, 'destroy'])->name('news.destroy');

    // Logs pages
    Route::prefix('log')->name('log.')->group(function () {
        Route::resource('system', SystemLogsController::class)->only(['index', 'destroy']);
        Route::resource('audit', AuditLogsController::class)->only(['index', 'destroy']);
    });

Route::get('/dashboard', [AdminController::class, 'index'])->name('index');
// Route::post('/login', [AdminController::class, 'login'])->name('login.post');
Route::get('add/issue', [AdminController::class, 'add'])->name('add.issue');
Route::get('/issues', [AdminController::class, 'dashboard'])->name('issues');
Route::get('/dashboard/getdata', [AdminController::class, 'getData'])->name('dashboard.getdata');
Route::post('/create', [AdminController::class, 'create'])->name('create');
Route::get('/view/{id}', [AdminController::class, 'view'])->name('view');
Route::get('/edit/{id}', [AdminController::class, 'edit'])->name('edit');
Route::post('/update/{id}', [AdminController::class, 'update'])->name('update');

Route::get('/users/details', [AdminController::class, 'getUser'])->name('users.get');
Route::delete('/users/delete/{id}', [AdminController::class, 'deleteUsers'])->name('users.delete');
Route::get('user/add', [AdminController::class, 'addUser'])->name('user.add');
Route::post('user/store', [AdminController::class, 'storeUser'])->name('user.store');


Route::get('/statuslog',[AdminController::class,'statusLog'])->name('statuslog');

Route::get('/comment/{id}',[AdminController::class,'comment'])->name('comment');
Route::post('/comment/add/{id}',[AdminController::class,'addComment'])->name('comment.add');
Route::post('/comment/update',[AdminController::class,'updateComment'])->name('comment.update');

Route::get('/statuslog/getdata',[AdminController::class,'statusGetData'])->name('logs.getdata');
Route::delete('/delete/{id}',[AdminController::class,'delete']);
Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
    

});


Route::resource('users', UsersController::class);

/**
 * Socialite login using Google service
 * https://laravel.com/docs/8.x/socialite
 */
Route::get('/auth/redirect/{provider}', [SocialiteLoginController::class, 'redirect']);

require __DIR__ . '/auth.php';

//profile
// Route::get('/', [AdminController::class, 'index'])->name('login');
