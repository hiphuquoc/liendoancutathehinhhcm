<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\CategoryController as CategoryPublic;
use App\Http\Controllers\CategoryMoneyController as CategoryMoneyPublic;
use App\Http\Controllers\VNPayController;
use App\Http\Controllers\RoutingController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ConfirmController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController as OrderPublic;
use App\Http\Controllers\CategoryBlogController as CategoryBlogPublic;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\AjaxController;
use App\Http\Controllers\CookieController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\SettingController as SettingPublic;
use App\Http\Controllers\SearchController;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\SourceController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\ImageController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ThemeController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\CategoryBlogController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\DocumentController;
use App\Http\Controllers\Admin\VideoAcademyController;
use App\Http\Controllers\Admin\TrainerController;
use App\Http\Controllers\Admin\TrainerManagementController;
use App\Http\Controllers\Admin\QrCodeController;
use App\Http\Controllers\Admin\RefereeController;
use App\Http\Controllers\Admin\RefereeManagementController;
use App\Http\Controllers\Admin\ProfileActivityImageController;
use App\Http\Controllers\Admin\RefereeQrCodeController;
use App\Http\Controllers\Admin\AthleteController;
use App\Http\Controllers\Admin\AthleteManagementController;
use App\Http\Controllers\Admin\AthleteQrCodeController;
use App\Http\Controllers\Admin\AthleteEmailController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\AccountController as AdminAccountController;
use App\Http\Controllers\Admin\CacheController;
use App\Http\Controllers\Admin\WallpaperController;
use App\Http\Controllers\Admin\FreeWallpaperController;
use App\Http\Controllers\Admin\SeoFreeWallpaperController;
use App\Http\Controllers\Admin\ProductPriceController;
use App\Http\Controllers\Admin\RedirectController;
use App\Http\Controllers\Admin\PromptController;
use App\Http\Controllers\Admin\ApiAIController;
use App\Http\Controllers\Admin\ChatGptController;
use App\Http\Controllers\Admin\HelperController;
use App\Http\Controllers\Admin\TranslateController;
use App\Http\Controllers\CheckOnpageController;

use App\Http\Controllers\Auth\ProviderController;
use App\Http\Controllers\GoogledriveController;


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
Route::middleware(['auth', 'role:admin,trainer,referee,athlete'])->group(function () {
    /* ===== Account ===== */
    // Account routes giữ nguyên vị trí (ngoài /he-thong) vì là routes cá nhân
    Route::prefix('account')->group(function(){
        Route::get('/profile', [AdminAccountController::class, 'profile'])->name('admin.account.profile');
        Route::post('/updateProfile', [AdminAccountController::class, 'updateProfile'])->name('admin.account.updateProfile');
        Route::get('/changePassword', [AdminAccountController::class, 'changePassword'])->name('admin.account.changePassword');
        Route::post('/updatePassword', [AdminAccountController::class, 'updatePassword'])->name('admin.account.updatePassword');
        Route::get('/trainerProfile', [AdminAccountController::class, 'trainerProfile'])->name('admin.account.trainerProfile');
        Route::post('/updateTrainerProfile', [AdminAccountController::class, 'updateTrainerProfile'])->name('admin.account.updateTrainerProfile');
        Route::get('/refereeProfile', [AdminAccountController::class, 'refereeProfile'])->name('admin.account.refereeProfile');
        Route::post('/updateRefereeProfile', [AdminAccountController::class, 'updateRefereeProfile'])->name('admin.account.updateRefereeProfile');
        Route::get('/athleteProfile', [AdminAccountController::class, 'athleteProfile'])->name('admin.account.athleteProfile');
        Route::post('/updateAthleteProfile', [AdminAccountController::class, 'updateAthleteProfile'])->name('admin.account.updateAthleteProfile');
    });
    
    // Redirect từ URL cũ sang URL mới (backward compatibility)
    Route::get('/trainer', function() {
        return redirect()->route('admin.trainer.list');
    });
    Route::get('/referee', function() {
        return redirect()->route('admin.referee.list');
    });
    Route::get('/athlete', function() {
        return redirect()->route('admin.athlete.list');
    });
});

Route::middleware(['auth', 'role:admin,trainer,referee,athlete'])->group(function () {
    Route::prefix('he-thong')->group(function(){
        /* ===== Trainer ===== */
        Route::prefix('trainer')->group(function(){
            // List: /he-thong/trainer
            Route::get('/', [TrainerController::class, 'list'])->name('admin.trainer.list');
            // View/Form: /he-thong/trainer/view?id={id}&language={lang}&type={create|edit|copy}
            Route::get('/view', [TrainerController::class, 'view'])->name('admin.trainer.view');
            // Create/Update: POST /he-thong/trainer/createAndUpdate
            Route::post('/createAndUpdate', [TrainerController::class, 'createAndUpdate'])->name('admin.trainer.createAndUpdate');
            // Delete: GET /he-thong/trainer/delete?id={id}
            Route::match(['get', 'post'], '/delete', [TrainerController::class, 'delete'])->name('admin.trainer.delete');
            // Additional actions
        });
        /* ===== Trainer Management (Upload Excel) ===== */
        Route::prefix('trainer-management')->group(function(){
            Route::get('/', [TrainerManagementController::class, 'index'])->name('admin.trainerManagement.index');
            Route::post('/uploadExcel', [TrainerManagementController::class, 'uploadExcel'])->name('admin.trainerManagement.uploadExcel');
        });
        /* ===== Trainer QR Code ===== */
        Route::prefix('trainer-qrcode')->group(function(){
            Route::get('/', [QrCodeController::class, 'index'])->name('admin.trainerQrcode.index');
            Route::get('/download', [QrCodeController::class, 'download'])->name('admin.trainerQrcode.download');
            Route::post('/downloadAll', [QrCodeController::class, 'downloadAll'])->name('admin.trainerQrcode.downloadAll');
            Route::post('/downloadAll/process', [QrCodeController::class, 'processZip'])->name('admin.trainerQrcode.downloadAll.process');
            Route::get('/downloadAll/file/{token}', [QrCodeController::class, 'downloadZip'])
                ->where('token', '[a-f0-9]{32}')
                ->name('admin.trainerQrcode.downloadAll.file');
            Route::get('/downloadExcel', [QrCodeController::class, 'downloadExcel'])->name('admin.trainerQrcode.downloadExcel');
            Route::post('/deleteSelected', [QrCodeController::class, 'deleteSelected'])->name('admin.trainerQrcode.deleteSelected');
        });
        /* ===== Trainer Email ===== */
        Route::prefix('trainer-email')->group(function(){
            Route::get('/', [\App\Http\Controllers\Admin\TrainerEmailController::class, 'index'])->name('admin.trainerEmail.index');
            Route::post('/send', [\App\Http\Controllers\Admin\TrainerEmailController::class, 'sendEmails'])->name('admin.trainerEmail.sendEmails');
            Route::post('/send-test', [\App\Http\Controllers\Admin\TrainerEmailController::class, 'sendTestEmail'])->name('admin.trainerEmail.sendTest');
        });
        /* ===== Athlete (VĐV) ===== */
        Route::prefix('athlete')->group(function(){
            Route::get('/', [AthleteController::class, 'list'])->name('admin.athlete.list');
            Route::get('/view', [AthleteController::class, 'view'])->name('admin.athlete.view');
            Route::post('/createAndUpdate', [AthleteController::class, 'createAndUpdate'])->name('admin.athlete.createAndUpdate');
            Route::match(['get', 'post'], '/delete', [AthleteController::class, 'delete'])->name('admin.athlete.delete');
        });
        Route::prefix('athlete-management')->group(function(){
            Route::get('/', [AthleteManagementController::class, 'index'])->name('admin.athleteManagement.index');
            Route::post('/uploadExcel', [AthleteManagementController::class, 'uploadExcel'])->name('admin.athleteManagement.uploadExcel');
        });
        Route::prefix('athlete-qrcode')->group(function(){
            Route::get('/', [AthleteQrCodeController::class, 'index'])->name('admin.athleteQrcode.index');
            Route::get('/download', [AthleteQrCodeController::class, 'download'])->name('admin.athleteQrcode.download');
            Route::post('/downloadAll', [AthleteQrCodeController::class, 'downloadAll'])->name('admin.athleteQrcode.downloadAll');
            Route::post('/downloadAll/process', [AthleteQrCodeController::class, 'processZip'])->name('admin.athleteQrcode.downloadAll.process');
            Route::get('/downloadAll/file/{token}', [AthleteQrCodeController::class, 'downloadZip'])
                ->where('token', '[a-f0-9]{32}')
                ->name('admin.athleteQrcode.downloadAll.file');
            Route::get('/downloadExcel', [AthleteQrCodeController::class, 'downloadExcel'])->name('admin.athleteQrcode.downloadExcel');
            Route::post('/deleteSelected', [AthleteQrCodeController::class, 'deleteSelected'])->name('admin.athleteQrcode.deleteSelected');
        });
        Route::prefix('athlete-email')->group(function(){
            Route::get('/', [AthleteEmailController::class, 'index'])->name('admin.athleteEmail.index');
            Route::post('/send', [AthleteEmailController::class, 'sendEmails'])->name('admin.athleteEmail.sendEmails');
            Route::post('/send-test', [AthleteEmailController::class, 'sendTestEmail'])->name('admin.athleteEmail.sendTest');
        });
        /* ===== Referee Management (Upload Excel) ===== */
        Route::prefix('referee-management')->group(function(){
            Route::get('/', [RefereeManagementController::class, 'index'])->name('admin.refereeManagement.index');
            Route::post('/uploadExcel', [RefereeManagementController::class, 'uploadExcel'])->name('admin.refereeManagement.uploadExcel');
        });
        /* ===== Referee QR Code ===== */
        Route::prefix('referee-qrcode')->group(function(){
            Route::get('/', [RefereeQrCodeController::class, 'index'])->name('admin.refereeQrcode.index');
            Route::get('/download', [RefereeQrCodeController::class, 'download'])->name('admin.refereeQrcode.download');
            Route::post('/downloadAll', [RefereeQrCodeController::class, 'downloadAll'])->name('admin.refereeQrcode.downloadAll');
            Route::post('/downloadAll/process', [RefereeQrCodeController::class, 'processZip'])->name('admin.refereeQrcode.downloadAll.process');
            Route::get('/downloadAll/file/{token}', [RefereeQrCodeController::class, 'downloadZip'])
                ->where('token', '[a-f0-9]{32}')
                ->name('admin.refereeQrcode.downloadAll.file');
            Route::post('/deleteSelected', [RefereeQrCodeController::class, 'deleteSelected'])->name('admin.refereeQrcode.deleteSelected');
        });
        /* ===== Referee ===== */
        Route::prefix('referee')->group(function(){
            // List: /he-thong/referee
            Route::get('/', [RefereeController::class, 'list'])->name('admin.referee.list');
            // View/Form: /he-thong/referee/view?id={id}&language={lang}&type={create|edit|copy}
            Route::get('/view', [RefereeController::class, 'view'])->name('admin.referee.view');
            // Create/Update: POST /he-thong/referee/createAndUpdate
            Route::post('/createAndUpdate', [RefereeController::class, 'createAndUpdate'])->name('admin.referee.createAndUpdate');
            // Delete: GET /he-thong/referee/delete?id={id}
            Route::match(['get', 'post'], '/delete', [RefereeController::class, 'delete'])->name('admin.referee.delete');
            // Additional actions
            Route::get('/createUser', [RefereeController::class, 'createUser'])->name('admin.referee.createUser');
        });
        /* ===== Hình ảnh hoạt động (HLV / TT) – API AJAX ==== */
        Route::prefix('profile-activity-image')->group(function () {
            Route::post('/upload', [ProfileActivityImageController::class, 'upload'])->name('admin.profileActivityImage.upload');
            Route::post('/delete', [ProfileActivityImageController::class, 'delete'])->name('admin.profileActivityImage.delete');
            Route::post('/reorder', [ProfileActivityImageController::class, 'reorder'])->name('admin.profileActivityImage.reorder');
        });
        /* ===== AI ===== */
        Route::get('/chatGpt', [ChatGptController::class, 'chatGpt'])->name('main.chatGpt');
        /* ===== REDIRECT ===== */
        Route::prefix('redirect')->group(function(){
            Route::get('/list', [RedirectController::class, 'list'])->name('admin.redirect.list');
            Route::get('/create', [RedirectController::class, 'create'])->name('admin.redirect.create');
            Route::get('/delete', [RedirectController::class, 'delete'])->name('admin.redirect.delete');
        });
        /* wallpaper */
        Route::prefix('wallpaper')->group(function(){
            Route::get('/list', [WallpaperController::class, 'list'])->name('admin.wallpaper.list');
            Route::post('/loadOneRow', [WallpaperController::class, 'loadOneRow'])->name('admin.wallpaper.loadOneRow');
            Route::post('/loadModalUploadAndEdit', [WallpaperController::class, 'loadModalUploadAndEdit'])->name('admin.wallpaper.loadModalUploadAndEdit');
            Route::post('/uploadWallpaperWithSource', [WallpaperController::class, 'uploadWallpaperWithSource'])->name('admin.wallpaper.uploadWallpaperWithSource');
            Route::post('/changeWallpaperWithSource', [WallpaperController::class, 'changeWallpaperWithSource'])->name('admin.wallpaper.changeWallpaperWithSource');
            Route::post('/deleteWallpaperAndSource', [WallpaperController::class, 'deleteWallpaperAndSource'])->name('admin.wallpaper.deleteWallpaperAndSource');
            Route::post('/loadFormUploadSourceAndWallpaper', [WallpaperController::class, 'loadFormUploadSourceAndWallpaper'])->name('admin.wallpaper.loadFormUploadSourceAndWallpaper');
            Route::post('/searchWallpapers', [WallpaperController::class, 'searchWallpapers'])->name('admin.wallpaper.searchWallpapers');
        });
        /* free wallpaper */
        Route::prefix('freeWallpaper')->group(function(){
            Route::get('/list', [FreeWallpaperController::class, 'list'])->name('admin.freeWallpaper.list');
            Route::post('/loadOneRow', [FreeWallpaperController::class, 'loadOneRow'])->name('admin.freeWallpaper.loadOneRow');
            Route::post('/loadModalUploadAndEdit', [FreeWallpaperController::class, 'loadModalUploadAndEdit'])->name('admin.freeWallpaper.loadModalUploadAndEdit');
            Route::post('/uploadWallpaper', [FreeWallpaperController::class, 'uploadWallpaper'])->name('admin.freeWallpaper.uploadWallpaper');
            Route::post('/updateWallpaper', [FreeWallpaperController::class, 'updateWallpaper'])->name('admin.freeWallpaper.updateWallpaper');
            Route::post('/deleteWallpaper', [FreeWallpaperController::class, 'deleteWallpaper'])->name('admin.freeWallpaper.deleteWallpaper');
            Route::post('/addFormUpload', [FreeWallpaperController::class, 'addFormUpload'])->name('admin.freeWallpaper.addFormUpload');
        });
        /* seo free wallpaper */
        Route::prefix('seoFreeWallpaper')->group(function(){
            Route::get('/list', [SeoFreeWallpaperController::class, 'list'])->name('admin.seoFreeWallpaper.list');
            Route::get('/view', [SeoFreeWallpaperController::class, 'view'])->name('admin.seoFreeWallpaper.view');
            Route::post('/createAndUpdate', [SeoFreeWallpaperController::class, 'createAndUpdate'])->name('admin.seoFreeWallpaper.createAndUpdate');
        });
        /* prompt */
        Route::prefix('prompt')->group(function(){
            Route::get('/list', [PromptController::class, 'list'])->name('admin.prompt.list');
            Route::get('/view', [PromptController::class, 'view'])->name('admin.prompt.view');
            Route::post('/createAndUpdate', [PromptController::class, 'createAndUpdate'])->name('admin.prompt.createAndUpdate');
            Route::get('/loadColumnTable', [PromptController::class, 'loadColumnTable'])->name('admin.prompt.loadColumnTable');
            Route::get('/delete', [PromptController::class, 'delete'])->name('admin.prompt.delete');
        });
        /* api ai */
        Route::prefix('apiai')->group(function(){
            Route::get('/list', [ApiAIController::class, 'list'])->name('admin.apiai.list');
            Route::get('/view', [ApiAIController::class, 'view'])->name('admin.apiai.view');
            Route::get('/changeApiActive', [ApiAIController::class, 'changeApiActive'])->name('admin.apiai.changeApiActive');
        });
        /* product */
        Route::prefix('product')->group(function(){
            Route::get('/list', [ProductController::class, 'list'])->name('admin.product.list');
            Route::get('/view', [ProductController::class, 'view'])->name('admin.product.view');
            Route::post('/createAndUpdate', [ProductController::class, 'createAndUpdate'])->name('admin.product.createAndUpdate');
            // Route::post('/create', [ProductController::class, 'create'])->name('admin.product.create');
            // Route::post('/update', [ProductController::class, 'update'])->name('admin.product.update');
            Route::post('/searchProductCopied', [ProductController::class, 'searchProductCopied'])->name('admin.product.searchProductCopied');
            Route::post('/updateProductCopied', [ProductController::class, 'updateProductCopied'])->name('admin.product.updateProductCopied');
            Route::get('/delete', [ProductController::class, 'delete'])->name('admin.product.delete');
        });
        /* product price */
        Route::prefix('productPrice')->group(function(){
            Route::post('/loadWallpaperByProductPrice', [ProductPriceController::class, 'loadWallpaperByProductPrice'])->name('admin.productPrice.loadWallpaperByProductPrice');
            Route::post('/addWallpaperToProductPrice', [ProductPriceController::class, 'addWallpaperToProductPrice'])->name('admin.productPrice.addWallpaperToProductPrice');
            Route::post('/deleteWallpaperToProductPrice', [ProductPriceController::class, 'deleteWallpaperToProductPrice'])->name('admin.productPrice.deleteWallpaperToProductPrice');
        });
        /* ===== Category ===== */
        Route::prefix('category')->group(function(){
            // List: /he-thong/category (chuẩn) hoặc /he-thong/category/list (tương thích)
            Route::get('/', [CategoryController::class, 'list'])->name('admin.category.list');
            Route::get('/list', [CategoryController::class, 'list']); // Alias for backward compatibility
            // View/Form: /he-thong/category/view?id={id}&language={lang}&type={create|edit|copy}
            Route::get('/view', [CategoryController::class, 'view'])->name('admin.category.view');
            // Create/Update: POST /he-thong/category/createAndUpdate
            Route::post('/createAndUpdate', [CategoryController::class, 'createAndUpdate'])->name('admin.category.createAndUpdate');
            // Delete: GET /he-thong/category/delete?id={id}
            Route::get('/delete', [CategoryController::class, 'delete'])->name('admin.category.delete');
            // Additional actions
            Route::get('/removeThumnailsOfCategory', [CategoryController::class, 'removeThumnailsOfCategory'])->name('admin.category.removeThumnailsOfCategory');
            Route::post('/loadFreeWallpaperOfCategory', [CategoryController::class, 'loadFreeWallpaperOfCategory'])->name('admin.category.loadFreeWallpaperOfCategory');
            Route::post('/seachFreeWallpaperOfCategory', [CategoryController::class, 'seachFreeWallpaperOfCategory'])->name('admin.category.seachFreeWallpaperOfCategory');
            Route::post('/chooseFreeWallpaperForCategory', [CategoryController::class, 'chooseFreeWallpaperForCategory'])->name('admin.category.chooseFreeWallpaperForCategory');
        });
        /* ===== Tag ===== */
        Route::prefix('tag')->group(function(){
            // List: /he-thong/tag (chuẩn) hoặc /he-thong/tag/list (tương thích)
            Route::get('/', [TagController::class, 'list'])->name('admin.tag.list');
            Route::get('/list', [TagController::class, 'list']); // Alias for backward compatibility
            // View/Form: /he-thong/tag/view?id={id}&language={lang}&type={create|edit|copy}
            Route::get('/view', [TagController::class, 'view'])->name('admin.tag.view');
            // Create/Update: POST /he-thong/tag/createAndUpdate
            Route::post('/createAndUpdate', [TagController::class, 'createAndUpdate'])->name('admin.tag.createAndUpdate');
            // Delete: GET /he-thong/tag/delete?id={id}
            Route::get('/delete', [TagController::class, 'delete'])->name('admin.tag.delete');
        });
        /* ===== Page ===== */
        Route::prefix('page')->group(function(){
            // List: /he-thong/page (chuẩn) hoặc /he-thong/page/list (tương thích)
            Route::get('/', [PageController::class, 'list'])->name('admin.page.list');
            Route::get('/list', [PageController::class, 'list']); // Alias for backward compatibility
            // View/Form: /he-thong/page/view?id={id}&language={lang}&type={create|edit|copy}
            Route::get('/view', [PageController::class, 'view'])->name('admin.page.view');
            // Create/Update: POST /he-thong/page/createAndUpdate
            Route::post('/createAndUpdate', [PageController::class, 'createAndUpdate'])->name('admin.page.createAndUpdate');
            // Delete: GET /he-thong/page/delete?id={id}
            Route::get('/delete', [PageController::class, 'delete'])->name('admin.page.delete');
        });
        /* ===== Category Blog ===== */
        Route::prefix('categoryBlog')->group(function(){
            // List: /he-thong/categoryBlog
            Route::get('/', [CategoryBlogController::class, 'list'])->name('admin.categoryBlog.list');
            // View/Form: /he-thong/categoryBlog/view?id={id}&language={lang}&type={create|edit|copy}
            Route::get('/view', [CategoryBlogController::class, 'view'])->name('admin.categoryBlog.view');
            // Create/Update: POST /he-thong/categoryBlog/createAndUpdate
            Route::post('/createAndUpdate', [CategoryBlogController::class, 'createAndUpdate'])->name('admin.categoryBlog.createAndUpdate');
            // Delete: GET /he-thong/categoryBlog/delete?id={id}
            Route::get('/delete', [CategoryBlogController::class, 'delete'])->name('admin.categoryBlog.delete');
        });
        /* ===== Blog ===== */
        Route::prefix('blog')->group(function(){
            // List: /he-thong/blog
            Route::get('/', [BlogController::class, 'list'])->name('admin.blog.list');
            // View/Form: /he-thong/blog/view?id={id}&language={lang}&type={create|edit|copy}
            Route::get('/view', [BlogController::class, 'view'])->name('admin.blog.view');
            // Create/Update: POST /he-thong/blog/createAndUpdate
            Route::post('/createAndUpdate', [BlogController::class, 'createAndUpdate'])->name('admin.blog.createAndUpdate');
            // Delete: GET /he-thong/blog/delete?id={id}
            Route::get('/delete', [BlogController::class, 'delete'])->name('admin.blog.delete');
            // AJAX Actions
            Route::get('/loadProduct', [BlogController::class, 'loadProduct'])->name('admin.blog.loadProduct');
            Route::get('/chooseProduct', [BlogController::class, 'chooseProduct'])->name('admin.blog.chooseProduct');
            Route::get('/loadThemeProductChoosed', [BlogController::class, 'loadThemeProductChoosed'])->name('admin.blog.loadThemeProductChoosed');
            Route::get('/removeOneProductChoosed', [BlogController::class, 'removeOneProductChoosed'])->name('admin.blog.removeOneProductChoosed');
            Route::get('/clearProductChoosed', [BlogController::class, 'clearProductChoosed'])->name('admin.blog.clearProductChoosed');
            Route::get('/getListProductChoose', [BlogController::class, 'getListProductChoose'])->name('admin.blog.getListProductChoose');
            Route::get('/callAIWritePerProduct', [BlogController::class, 'callAIWritePerProduct'])->name('admin.blog.callAIWritePerProduct');
        });
        /* ===== Document ===== */
        Route::prefix('document')->group(function(){
            // List: /he-thong/document
            Route::get('/', [DocumentController::class, 'list'])->name('admin.document.list');
            // View/Form: /he-thong/document/view?id={id}&language={lang}&type={create|edit|copy}
            Route::get('/view', [DocumentController::class, 'view'])->name('admin.document.view');
            // Create/Update: POST /he-thong/document/createAndUpdate
            Route::post('/createAndUpdate', [DocumentController::class, 'createAndUpdate'])->name('admin.document.createAndUpdate');
            // Delete: GET /he-thong/document/delete?id={id}
            Route::get('/delete', [DocumentController::class, 'delete'])->name('admin.document.delete');
        });
        /* ===== Video Academy ===== */
        Route::prefix('video-academy')->group(function(){
            // Index: /he-thong/video-academy (xem video - tất cả roles)
            Route::get('/', [VideoAcademyController::class, 'index'])->name('admin.videoAcademy.index');
            
            // Admin CRUD routes (chỉ admin) - Phải đặt trước route {id} để tránh conflict
            Route::middleware('role:admin')->group(function(){
                // List management: /he-thong/video-academy/list
                Route::get('/list', [VideoAcademyController::class, 'list'])->name('admin.videoAcademy.list');
                // View/Form: /he-thong/video-academy/view?id={id}&type={create|edit|copy}
                Route::get('/view', [VideoAcademyController::class, 'view'])->name('admin.videoAcademy.view');
                // Create/Update: POST /he-thong/video-academy/createAndUpdate
                Route::post('/createAndUpdate', [VideoAcademyController::class, 'createAndUpdate'])->name('admin.videoAcademy.createAndUpdate');
                // Delete: GET /he-thong/video-academy/delete?id={id}
                Route::get('/delete', [VideoAcademyController::class, 'delete'])->name('admin.videoAcademy.delete');
            });
            
            // Show: /he-thong/video-academy/{id} (xem chi tiết - tất cả roles) - Phải đặt sau các route cụ thể
            Route::get('/{id}', [VideoAcademyController::class, 'show'])->name('admin.videoAcademy.show');
        });
        /* ===== Order ===== */
        Route::prefix('order')->group(function(){
            Route::get('/', [OrderController::class, 'list'])->name('admin.order.list');
            Route::get('/view', [OrderController::class, 'view'])->name('admin.order.view');
            Route::get('/viewExport', [OrderController::class, 'viewExport'])->name('admin.order.viewExport');
            // Route::post('/create', [OrderController::class, 'create'])->name('admin.order.create');
            /* Delete AJAX */
            // Route::get('/delete', [BlogController::class, 'delete'])->name('admin.blog.delete');
        });
        /* setting */
        Route::prefix('setting')->group(function(){
            Route::get('/view', [SettingController::class, 'view'])->name('admin.setting.view');
            Route::get('/slider', [SettingController::class, 'slider'])->name('admin.setting.slider');
        });
        /* theme */
        Route::prefix('theme')->group(function(){
            Route::get('/view', [ThemeController::class, 'view'])->name('admin.theme.view');
            Route::post('/create', [ThemeController::class, 'create'])->name('admin.theme.create');
            Route::post('/update', [ThemeController::class, 'update'])->name('admin.theme.update');
            Route::get('/list', [ThemeController::class, 'list'])->name('admin.theme.list');
            Route::get('/{id}/setColor', [ThemeController::class, 'setColor'])->name('admin.theme.setColor');
        });
        /* slider */
        Route::prefix('slider')->group(function(){
            Route::get('/', [SliderController::class, 'list'])->name('admin.slider.list');
            Route::get('/view', [SliderController::class, 'view'])->name('admin.slider.view');
            Route::post('/createAndUpdate', [SliderController::class, 'createAndUpdate'])->name('admin.slider.createAndUpdate');
            Route::get('/delete', [SliderController::class, 'delete'])->name('admin.slider.delete');
            Route::post('/remove', [SliderController::class, 'remove'])->name('admin.slider.remove');
        });
        /* gallery */
        Route::prefix('gallery')->group(function(){
            Route::post('/remove', [GalleryController::class, 'remove'])->name('admin.gallery.remove');
        });
        /* gallery */
        Route::prefix('source')->group(function(){
            Route::post('/remove', [SourceController::class, 'remove'])->name('admin.source.remove');
        });
        /* ===== Image Management ===== */
        Route::prefix('image')->group(function(){
            // List: /he-thong/image
            Route::get('/', [ImageController::class, 'list'])->name('admin.image.list');
            // Upload: POST /he-thong/image/uploadImages
            Route::post('/uploadImages', [ImageController::class, 'uploadImages'])->name('admin.image.uploadImages');
            // AJAX Actions
            Route::get('/loadImage', [ImageController::class, 'loadImage'])->name('admin.image.loadImage');
            Route::get('/loadModal', [ImageController::class, 'loadModal'])->name('admin.image.loadModal');
            Route::post('/changeImage', [ImageController::class, 'changeImage'])->name('admin.image.changeImage');
            Route::post('/removeImage', [ImageController::class, 'removeImage'])->name('admin.image.removeImage');
        });
        /* ===== CACHE ===== */
        Route::prefix('cache')->group(function(){
            Route::get('/clearCacheHtml', [CacheController::class, 'clear'])->name('admin.cache.clearCache');
        });
        /* ===== CACHE ===== */
        Route::prefix('helper')->group(function(){
            Route::get('/convertStrToSlug', [HelperController::class, 'convertStrToSlug'])->name('admin.helper.convertStrToSlug');
            Route::post('/deleteLanguage', [HelperController::class, 'deleteLanguage'])->name('admin.helper.deleteLanguage');
        });
        /* ===== TRANSLATE ===== */
        Route::prefix('translate')->group(function(){
            Route::get('/viewcreateJobTranslateContent', [TranslateController::class, 'viewcreateJobTranslateContent'])->name('admin.translate.viewcreateJobTranslateContent');
            Route::get('/viewCreateJobTranslateAndCreatePage', [TranslateController::class, 'viewCreateJobTranslateAndCreatePage'])->name('admin.translate.viewCreateJobTranslateAndCreatePage');
            Route::get('/list', [TranslateController::class, 'list'])->name('admin.translate.list');
            Route::get('/delete', [TranslateController::class, 'delete'])->name('admin.translate.delete');
            Route::get('/redirectEdit', [TranslateController::class, 'redirectEdit'])->name('admin.translate.redirectEdit');
            Route::post('/reRequestTranslate', [TranslateController::class, 'reRequestTranslate'])->name('admin.translate.reRequestTranslate');
            Route::post('/createJobTranslateContentAjax', [TranslateController::class, 'createJobTranslateContentAjax'])->name('admin.translate.createJobTranslateContentAjax');
            Route::post('/createMultiJobTranslateContent', [TranslateController::class, 'createMultiJobTranslateContent'])->name('admin.translate.createMultiJobTranslateContent');
            Route::post('/createJobTranslateAndCreatePageAjax', [TranslateController::class, 'createJobTranslateAndCreatePageAjax'])->name('admin.translate.createJobTranslateAndCreatePageAjax');
        });
    });
});
/* check onpage website */
Route::get('/buildListPostByUrl', [CheckOnpageController::class, 'buildListPostByUrl'])->name('main.checkOnpage.buildListPostByUrl');
Route::get('/crawler', [CheckOnpageController::class, 'crawler'])->name('main.checkOnpage.crawler');
/* login với google */
Route::get('/setCsrfFirstTime', [CookieController::class, 'setCsrfFirstTime'])->name('main.setCsrfFirstTime');
Route::post('/auth/google/callback', [ProviderController::class, 'googleCallback'])->name('main.google.callback');
/* login với facebook */
Route::get('/auth/facebook/redirect', [ProviderController::class, 'facebookRedirect'])->name('main.facebook.redirect');
Route::get('/auth/facebook/callback', [ProviderController::class, 'facebookCallback'])->name('main.facebook.callback');
/* tải hình ảnh khi hoàn tất thanh toán */
Route::get('/downloadSource', [GoogledriveController::class, 'downloadSource'])->name('main.downloadSource');
/* Url IPN (bên thứ 3) => để VNPay gọi qua check (1 lần nữa) xem đơn hàng xác nhận chưa => trong trường hợp mạng khách hàng có vấn đề */
Route::post('/vnpay/url_ipn', [VNPayController::class, 'handleIPN'])->name('main.vnpay.ipn');
/* nháp */
Route::get('/test123', [HomeController::class, 'test'])->name('main.test');
Route::get('/chatgpt', [HomeController::class, 'chatGPT'])->name('main.chatGPT');
/* lỗi */
Route::get('/error', [\App\Http\Controllers\ErrorController::class, 'handle'])->name('error.handle');
Route::get('/addToCart', [CartController::class, 'addToCart'])->name('main.addToCart');
Route::get('/updateCart', [CartController::class, 'updateCart'])->name('main.updateCart');
Route::get('/removeProductCart', [CartController::class, 'removeProductCart'])->name('main.removeProductCart');
Route::get('/viewSortCart', [CartController::class, 'viewSortCart'])->name('main.viewSortCart');
Route::get('/loadTotalCart', [CartController::class, 'loadTotalCart'])->name('main.loadTotalCart');
Route::get('/paymentNow', [CheckoutController::class, 'paymentNow'])->name('main.paymentNow');
Route::post('/paymentCart', [CheckoutController::class, 'paymentCart'])->name('main.paymentCart');
Route::get('/handlePaymentMomo', [ConfirmController::class, 'handlePaymentMomo'])->name('main.handlePaymentMomo');
Route::get('/handlePaymentZalopay', [ConfirmController::class, 'handlePaymentZalopay'])->name('main.handlePaymentZalopay');
Route::get('/handlePaymentVNPay', [ConfirmController::class, 'handlePaymentVNPay'])->name('main.handlePaymentVNPay');
Route::get('/handlePaymentPaypal', [ConfirmController::class, 'handlePaymentPaypal'])->name('main.handlePaymentPaypal');
Route::get('/handlePaymentTwoCheckout', [ConfirmController::class, 'handlePaymentTwoCheckout'])->name('main.handlePaymentTwoCheckout');
/* order */
Route::post('/order', [OrderPublic::class, 'create'])->name('main.order');
Route::get('/viewConfirm', [OrderPublic::class, 'viewConfirm'])->name('main.viewConfirm');
/* category blog */
Route::get('/showSortBoxInCategoryTag', [CategoryBlogPublic::class, 'showSortBoxInCategoryTag'])->name('main.showSortBoxInCategoryTag');
/* sitemap */
Route::get('sitemap.xml', fn () => SitemapController::serve('sitemap.xml'))->name('sitemap.main');
Route::get('share-card.jpg', [\App\Http\Controllers\ShareCardController::class, 'show'])->name('share-card');
Route::get('sitemap/{type}.xml', fn ($type) => SitemapController::serve("sitemap/{$type}.xml"))->where('type', '[a-zA-Z0-9_-]+')->name('sitemap.child');
Route::get('sitemap/{language}/{type}.xml', fn ($language, $type) => SitemapController::legacy(request(), $language, $type))->where('language', '[a-z]{2}')->where('type', '[a-zA-Z0-9_-]+')->name('sitemap.childForLanguage');
/* AJAX */
Route::get('/buildTocContentMain', [AjaxController::class, 'buildTocContentMain'])->name('main.buildTocContentMain');
Route::get('/loadLoading', [AjaxController::class, 'loadLoading'])->name('ajax.loadLoading');
Route::get('/loadDistrictByIdProvince', [AjaxController::class, 'loadDistrictByIdProvince'])->name('ajax.loadDistrictByIdProvince');
Route::get('/registryEmail', [AjaxController::class, 'registryEmail'])->name('ajax.registryEmail');
Route::get('/requestContact', [AjaxController::class, 'requestContact'])->name('ajax.requestContact');
// Route::get('/registrySeller', [AjaxController::class, 'registrySeller'])->name('ajax.registrySeller');
Route::get('/setMessageModal', [AjaxController::class, 'setMessageModal'])->name('ajax.setMessageModal');
Route::get('/checkLoginAndSetShow', [AjaxController::class, 'checkLoginAndSetShow'])->name('ajax.checkLoginAndSetShow');
Route::get('/loadImageFromGoogleCloud', [AjaxController::class, 'loadImageFromGoogleCloud'])->name('ajax.loadImageFromGoogleCloud');
Route::get('/loadImageSource', [AjaxController::class, 'loadImageSource'])->name('ajax.loadImageSource');
Route::get('/downloadImageSource', [AjaxController::class, 'downloadImageSource'])->name('ajax.downloadImageSource');
Route::get('/setViewBy', [AjaxController::class, 'setViewBy'])->name('ajax.setViewBy');
Route::get('/showSortBoxFreeWallpaper', [AjaxController::class, 'showSortBoxFreeWallpaper'])->name('ajax.showSortBoxFreeWallpaper');
Route::get('/showSortBoxWallpaper', [AjaxController::class, 'showSortBoxWallpaper'])->name('ajax.showSortBoxWallpaper');
Route::get('/showSortBoxFreeWallpaperInTag', [AjaxController::class, 'showSortBoxFreeWallpaperInTag'])->name('ajax.showSortBoxFreeWallpaperInTag');
Route::get('/setSortBy', [AjaxController::class, 'setSortBy'])->name('ajax.setSortBy');
Route::get('/downloadImgFreeWallpaper', [AjaxController::class, 'downloadImgFreeWallpaper'])->name('ajax.downloadImgFreeWallpaper');
Route::get('/setFeelingFreeWallpaper', [AjaxController::class, 'setFeelingFreeWallpaper'])->name('ajax.setFeelingFreeWallpaper');
Route::get('/loadOneFreeWallpaper', [AjaxController::class, 'loadOneFreeWallpaper'])->name('ajax.loadOneFreeWallpaper');
Route::get('/loadMoreWallpaper', [CategoryMoneyPublic::class, 'loadMoreWallpaper'])->name('main.category.loadMoreWallpaper');
Route::get('/loadmoreFreeWallpapers', [CategoryPublic::class, 'loadmoreFreeWallpapers'])->name('main.category.loadmoreFreeWallpapers');
Route::get('/loadInfoCategory', [CategoryPublic::class, 'loadInfoCategory'])->name('main.category.loadInfoCategory');
Route::get('/toogleHeartFeelingFreeWallpaper', [AjaxController::class, 'toogleHeartFeelingFreeWallpaper'])->name('ajax.toogleHeartFeelingFreeWallpaper');
Route::get('/loadLinkDownloadGuide', [AjaxController::class, 'loadLinkDownloadGuide'])->name('ajax.loadLinkDownloadGuide');
Route::get('/loadProductPrice', [AjaxController::class, 'loadProductPrice'])->name('ajax.loadProductPrice');
/* Search */
Route::get('/searchAjax', [SearchController::class, 'searchAjax'])->name('search.searchAjax');
/* login */
Route::get('/he-thong', [LoginController::class, 'loginForm'])->name('admin.loginForm');
Route::post('/loginAdmin', [LoginController::class, 'loginAdmin'])->name('admin.loginAdmin');
Route::post('/loginCustomer', [LoginController::class, 'loginCustomer'])->name('admin.loginCustomer');
Route::post('/registerCustomer', [LoginController::class, 'registerCustomer'])->name('admin.registerCustomer');
Route::post('/forgotPassword', [LoginController::class, 'forgotPassword'])->name('admin.forgotPassword');
Route::get('/reset-password', [LoginController::class, 'showResetPasswordForm'])->name('password.reset');
Route::post('/resetPassword', [LoginController::class, 'resetPassword'])->name('admin.resetPassword');
Route::get('/logout', [LoginController::class, 'logout'])->name('admin.logout');
Route::get('/createUser', [LoginController::class, 'create'])->name('admin.createUser');
/* setting */
Route::get('/settingCollapsedMenu', [SettingPublic::class, 'settingCollapsedMenu'])->name('main.settingCollapsedMenu');
Route::get('/getStatusCollapse', [SettingPublic::class, 'getStatusCollapse'])->name('main.getStatusCollapse');
Route::get('/settingGPSVisitor', [SettingPublic::class, 'settingGPSVisitor'])->name('main.settingGPSVisitor');
Route::get('/settingIpVisitor', [SettingPublic::class, 'settingIpVisitor'])->name('main.settingIpVisitor');
Route::get('/settingTimezoneVisitor', [SettingPublic::class, 'settingTimezoneVisitor'])->name('main.settingTimezoneVisitor');
/* my account */
Route::middleware('auth')->group(function (){
    Route::prefix('tai-khoan')->group(function(){
        Route::get('/tai-xuong-cua-toi', [AccountController::class, 'orders'])->name('main.account.orders');
    });
});
/* trang chủ */
$validLanguages = ['']; // Ngôn ngữ mặc định
foreach (config('language') as $key => $value) {
    $validLanguages[] = $key;
}
Route::get('/{language?}', [HomeController::class, 'home'])
    ->where('language', implode('|', $validLanguages))
    ->name('main.home');
/* trang giới thiệu */
Route::get('/gioi-thieu', [HomeController::class, 'aboutus'])->name('main.aboutus');
Route::get('/khoa-hoc', [HomeController::class, 'course'])->name('main.course');
Route::get('/lich-hoc', [HomeController::class, 'timetable'])->name('main.timetable');
Route::get('/doi-tac-nha-tai-tro', [HomeController::class, 'sponsor'])->name('main.sponsor');
Route::get('/huan-luyen-vien', [HomeController::class, 'teacher'])->name('main.teacher');
Route::get('/trong-tai', [HomeController::class, 'referee'])->name('main.referee');
Route::get('/van-dong-vien', [HomeController::class, 'athlete'])->name('main.athlete');
Route::get('/lien-he', [HomeController::class, 'contact'])->name('main.contact');
/* trang giỏ hàng */
$validCarts     = config('main_'.env('APP_NAME').'.url_cart_page');
Route::get('/{slugCart}', [CartController::class, 'index'])
    ->where('slugCart', implode('|', $validCarts))
    ->name('main.cart');
/* trang xác nhận */
$validSlugs = config('main_'.env('APP_NAME').'.url_confirm_page');
Route::get('/{slug}', [ConfirmController::class, 'confirm'])
    ->where('slug', implode('|', $validSlugs))
    ->name('main.confirm');
/* ROUTING */
Route::middleware(['checkRedirect'])->group(function () {
    Route::get("/{slug}/{slug2?}/{slug3?}/{slug4?}/{slug5?}/{slug6?}/{slug7?}/{slug8?}/{slug9?}/{slug10?}", [RoutingController::class, 'routing'])->name('routing');
});