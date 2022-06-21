<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// TODO: Admin
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\RoleController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\Backend\DivisionController;
use App\Http\Controllers\Backend\DistrictController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\ImageGalleryController;
use App\Http\Controllers\Backend\VideoGalleryController;
use App\Http\Controllers\Backend\PostController;
use App\Http\Controllers\Backend\WebsiteController;
use App\Http\Controllers\Backend\SliderController;
use App\Http\Controllers\Backend\ProfileController;
use App\Http\Controllers\Backend\UserSettingController;
use App\Http\Controllers\Backend\AboutController;
use App\Http\Controllers\Backend\DoctorController;
use App\Http\Controllers\Backend\ServiceCategoryController;
use App\Http\Controllers\Backend\ServiceControllerInfo;
use App\Http\Controllers\Backend\ProductControllerInfo;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\Backend\ServicePostController;
use App\Http\Controllers\Backend\MissionController;
use App\Http\Controllers\Backend\ContactController;
use App\Http\Controllers\FrontDoctorController;
use App\Http\Controllers\Backend\ClientReviewController;
use App\Http\Controllers\Backend\ClientImageController;
use App\Http\Controllers\Backend\BlogController;
use App\Http\Controllers\Backend\ClientController;
use App\Http\Controllers\Backend\ClientDepositController;
use App\Http\Controllers\Backend\ClientExpenseController;
use App\Http\Controllers\Backend\ClientReportController;
use App\Http\Controllers\Backend\EmployeeController;
use App\Http\Controllers\Backend\EmployeeSalaryController;
use App\Http\Controllers\Backend\ExpenseCategoryController;
use App\Http\Controllers\Backend\ExpenseController;
use App\Http\Controllers\Backend\PartnerController;
use App\Http\Controllers\Backend\TeamController;
use App\Http\Controllers\Backend\VideosGalleryController;
use App\Http\Controllers\Backend\CompantProfileController;
use App\Http\Controllers\Backend\CareerController;

use GuzzleHttp\Middleware;

Auth::routes();

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/contact', [App\Http\Controllers\ContactController::class, 'index'])->name('contact');
Route::post('/feadback', [App\Http\Controllers\FeadbackController::class, 'store'])->name('feadback');

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/category-project/{slug}', [App\Http\Controllers\HomeController::class, 'category'])->name('category-project');

Route::get('/about-us', [App\Http\Controllers\HomeController::class, 'about'])->name('about_us');
Route::get('/service', [App\Http\Controllers\HomeController::class, 'service'])->name('service');
Route::get('/team', [App\Http\Controllers\HomeController::class, 'team'])->name('team');
Route::get('/career', [App\Http\Controllers\HomeController::class, 'career'])->name('career');





Route::get('/blog-details/{slug}', [App\Http\Controllers\HomeController::class, 'blog_details'])->name('blog-details');
Route::get('/profile-details/{slug}', [App\Http\Controllers\HomeController::class, 'profile_details'])->name('profile-details');
Route::get('/project-details/{slug}', [App\Http\Controllers\HomeController::class, 'project_details'])->name('project-details');





Route::get('/mission-vission', [App\Http\Controllers\Backend\MissionController::class, 'view'])->name('mission');



Route::get('/contact', [App\Http\Controllers\Backend\ContactController::class, 'show'])->name('contact');
Route::get('/about', [App\Http\Controllers\FrontDoctorController::class, 'show'])->name('about');
Route::get('/service-details/{slug}', [App\Http\Controllers\AboutController::class, 'service_details'])->name('service-details');
Route::get('/health-information', [App\Http\Controllers\InformationController::class, 'show'])->name('information');
Route::get('/gallery', [App\Http\Controllers\GalleryController::class, 'show'])->name('gallery');
Route::get('/doctor-profile', [App\Http\Controllers\OneDoctorController::class, 'show'])->name('doctor-profile');


Route::get('/post-details/{slug}', [App\Http\Controllers\PostDetailsController::class, 'show'])->name('post.details');



Route::get('/feadback', [App\Http\Controllers\FeadbackController::class, 'show'])->name('admin.feadback');
Route::get('/delete-feedback-{id}', [App\Http\Controllers\FeadbackController::class, 'destroy'])->name('admin.feadback.delete');

// TODO: Admin routes
// Route::group(['prefix' => 'super-admin','as' => 'admin.', 'middleware'=>['auth','superadmin']], function () {
//     Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
// });


Route::get('service-page', [App\Http\Controllers\ServiceController::class, 'service'])->name('service-page');
Route::get('service-detail-page/{slug}', [App\Http\Controllers\ServiceController::class, 'servicedetail'])->name('service-detail-page');


// TODO: Admin routes
Route::group(['prefix' => 'admin','as' => 'admin.', 'middleware'=>['auth', 'admin']], function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // TODO: Role Routes
    Route::get('role', [RoleController::class, 'index'])->name('role');
    Route::post('role-store', [RoleController::class, 'store'])->name('role.store');
    Route::post('role-update-{id}', [RoleController::class, 'update'])->name('role.update');

    // TODO:User Routes
    Route::get('user', [UserController::class, 'index'])->name('user');
    Route::post('user-store', [UserController::class, 'store'])->name('user.store');
    Route::get('user-edit-{id}', [UserController::class, 'edit'])->name('user.edit');
    Route::post('user-update-{id}', [UserController::class, 'update'])->name('user.update');
    Route::get('user-delete-{id}', [UserController::class, 'destroy'])->name('user.delete');

    // TODO: Blog Routes
    Route::get('/post-blog', [BlogController::class, 'index'])->name('blog');
    Route::get('/create-blog', [BlogController::class, 'create'])->name('blog.create');
    Route::post('blog-store', [BlogController::class, 'store'])->name('blog.store');
    Route::get('blog-edit-{id}', [BlogController::class, 'edit'])->name('blog.edit');
    Route::post('blog-update-{id}', [BlogController::class, 'update'])->name('blog.update');
    Route::get('blog-delete-{id}', [BlogController::class, 'destroy'])->name('blog.delete');
    Route::post('blog-activity', [BlogController::class, 'blog_activity'])->name('blog.activity');

    // TODO: Mission & Vission Routes
    Route::get('mission', [MissionController::class, 'index'])->name('mision');
    Route::get('edit-mission-{id}', [MissionController::class, 'edit'])->name('edit_mission');
    Route::post('category-store', [MissionController::class, 'store'])->name('mission');
    Route::post('mission-update-{id}', [MissionController::class, 'update'])->name('mission.update');

    // TODO: Client Routes
    Route::get('client-list', [ClientController::class, 'index'])->name('client');
    Route::post('new-client-store', [ClientController::class, 'store'])->name('new-client.store');
    Route::post('client-update-{id}', [ClientController::class, 'update'])->name('new-client.update');
    Route::get('client-delete-{id}', [ClientController::class, 'destroy'])->name('new-client.delete');

    // TODO: Client Deposit Routes
    Route::get('client-deposit', [ClientDepositController::class, 'index'])->name('client-deposit');
    Route::post('client-deposit-store', [ClientDepositController::class, 'store'])->name('client-deposit.store');
    Route::post('client-deposit-update-{id}', [ClientDepositController::class, 'update'])->name('client-deposit.update');
    Route::post('get-client-deposit', [ClientDepositController::class, 'get_client_deposit'])->name('get-client-deposit');
    Route::get('client-deposit-delete-{id}', [ClientDepositController::class, 'destroy'])->name('client-deposit.delete');

    // TODO: Client Expense Routes
    Route::get('client-expense', [ClientExpenseController::class, 'index'])->name('client-expense');
    Route::get('client-create', [ClientExpenseController::class, 'create'])->name('client-create');
    Route::post('client-expense-store', [ClientExpenseController::class, 'store'])->name('client-expense.store');
    Route::post('client-expense-update-{id}', [ClientExpenseController::class, 'update'])->name('client-expense.update');
    Route::get('client-expense-delete-{id}', [ClientExpenseController::class, 'destroy'])->name('client-expense.delete');
    Route::post('add_item_info', [ClientExpenseController::class, 'add_item_info'])->name('add_item_info');

    // TODO: Client Report Routes
    Route::get('client-report', [ClientReportController::class, 'index'])->name('client-report');
    Route::get('client-report-details/{id}', [ClientReportController::class, 'show'])->name('client-report.show');
    Route::get('client-expense-report/{id}/{client_id}', [ClientReportController::class, 'client_expense_report'])->name('client-expense-report');

    // TODO: ClientsReview Routes
    Route::get('client-review', [ClientReviewController::class, 'index'])->name('clientreview');
    Route::post('client-store', [ClientReviewController::class, 'store'])->name('clientreview.store');
    Route::post('review-update-{id}', [ClientReviewController::class, 'update'])->name('clientview.update');
    Route::get('review-delete-{id}', [ClientReviewController::class, 'destroy'])->name('client.delete');

    // TODO: Partner Routes
    Route::get('partner', [PartnerController::class, 'index'])->name('partner');
    Route::post('partner-store', [PartnerController::class, 'store'])->name('partner.store');
    Route::get('partner-delete-{id}', [PartnerController::class, 'destroy'])->name('partner.delete');

    // TODO: ClientsReview Routes
    Route::get('client-review', [ClientReviewController::class, 'index'])->name('clientreview');
    Route::post('client-store', [ClientReviewController::class, 'store'])->name('clientreview.store');
    Route::post('review-update-{id}', [ClientReviewController::class, 'update'])->name('clientview.update');
    Route::get('review-delete-{id}', [ClientReviewController::class, 'destroy'])->name('client.delete');

    // TODO: ClientsImage Routes

    Route::get('client-review-image', [ClientImageController::class, 'index'])->name('clientimage');
    Route::post('client-store-image', [ClientImageController::class, 'store'])->name('client.store');
    Route::post('client-update-image-{id}', [ClientImageController::class, 'update'])->name('client.update');
    Route::get('review-delete-{id}', [ClientImageController::class, 'destroy'])->name('client.delete');

    // TODO: Team Routes
    Route::get('team', [TeamController::class, 'index'])->name('team');
    Route::get('/team-blog', [TeamController::class, 'create'])->name('team.create');
    Route::post('team-store', [TeamController::class, 'store'])->name('team.store');
    Route::get('team-edit-{id}', [TeamController::class, 'edit'])->name('team.edit');
    Route::post('team-update-{id}', [TeamController::class, 'update'])->name('team.update');
    Route::get('team-delete-{id}', [TeamController::class, 'destroy'])->name('team.delete');

    // TODO: Videos Routes
    Route::get('videos-gallery-list', [VideosGalleryController::class, 'index'])->name('videos-gallery');
    Route::post('videos-gallery-store', [VideosGalleryController::class, 'store'])->name('videos-gallery.store');
    Route::get('videos-gallery-delete-{id}', [VideosGalleryController::class, 'destroy'])->name('videos-gallery.delete');

    // TODO: Profile Company Routes
    Route::get('company-profile-list', [CompantProfileController::class, 'index'])->name('company-profile');
    Route::get('/create-company-profile', [CompantProfileController::class, 'create'])->name('company-profile.create');
    Route::post('company-profile-store', [CompantProfileController::class, 'store'])->name('company-profile.store');
    Route::get('company-profile-edit-{id}', [CompantProfileController::class, 'edit'])->name('company-profile.edit');
    Route::post('company-profile-update-{id}', [CompantProfileController::class, 'update'])->name('company-profile.update');
    Route::get('company-profile-delete-{id}', [CompantProfileController::class, 'destroy'])->name('company-profile.delete');

    
    // TODO: Career Routes
    Route::get('career-list', [CareerController::class, 'index'])->name('career');
    Route::get('/create-career', [CareerController::class, 'create'])->name('career.create');
    Route::post('career-store', [CareerController::class, 'store'])->name('career.store');
    Route::get('career-edit-{id}', [CareerController::class, 'edit'])->name('career.edit');
    Route::post('career-update-{id}', [CareerController::class, 'update'])->name('career.update');
    Route::get('career-delete-{id}', [CareerController::class, 'destroy'])->name('career.delete');






    // TODO: Employee Salary Routes
    Route::get('employee-salary', [EmployeeSalaryController::class, 'index'])->name('employee-salary');
    Route::get('employee-salary-report', [EmployeeSalaryController::class, 'salary_report'])->name('employee-salary-report');
    Route::post('employee-salary-store', [EmployeeSalaryController::class, 'store'])->name('employee-salary.store');
    Route::post('employee-salary-update-{id}', [EmployeeSalaryController::class, 'update'])->name('employee-salary.update');
    Route::get('employee-salary-delete-{id}', [EmployeeSalaryController::class, 'destroy'])->name('employee-salary.delete');

    // TODO: Expense Category Routes
    Route::get('expense-category', [ExpenseCategoryController::class, 'index'])->name('expense-category');
    Route::post('expense-category-store', [ExpenseCategoryController::class, 'store'])->name('expense-category.store');
    Route::post('expense-category-update-{id}', [ExpenseCategoryController::class, 'update'])->name('expense-category.update');
    Route::get('expense-category-delete-{id}', [ExpenseCategoryController::class, 'destroy'])->name('expense-category.delete');

    // TODO: Expense Category Routes
    Route::get('expense', [ExpenseController::class, 'index'])->name('expense');
    Route::get('expense-report', [ExpenseController::class, 'expense_report'])->name('expense-report');
    Route::post('expense-store', [ExpenseController::class, 'store'])->name('expense.store');
    Route::post('expense-update-{id}', [ExpenseController::class, 'update'])->name('expense.update');
    Route::get('expense-delete-{id}', [ExpenseController::class, 'destroy'])->name('expense.delete');

    //Service Route

    Route::get('service', [ServiceController::class, 'index'])->name('service-post');
    Route::get('service-create', [ServiceController::class, 'create'])->name('service.create');
    Route::get('service-store', [ServiceController::class, 'store'])->name('service.store');
    Route::get('service-edit-{id}', [ServiceController::class, 'edit'])->name('service.edit');
    Route::get('service-update-{id}', [ServiceController::class, 'update'])->name('service.update');
    Route::get('service-delete-{id}', [ServiceController::class, 'destroy'])->name('service.delete');


    //Service Route Info

    Route::get('service-info', [ServiceControllerInfo::class, 'index'])->name('service-info');
    Route::get('edit-info-service-{id}', [ServiceControllerInfo::class, 'edit'])->name('edit-info-service');
    Route::post('serviceinfo-update-{id}', [ServiceControllerInfo::class, 'update'])->name('serviceinfo.update');


    //Product Route Info

    Route::get('product-info', [ProductControllerInfo::class, 'index'])->name('product-info');
    Route::get('edit-info-{id}', [ProductControllerInfo::class, 'edit'])->name('edit-info');
    Route::post('productinfo-update-{id}', [ProductControllerInfo::class, 'update'])->name('productinfo.update');


    // TODO: District Routes
    Route::get('district', [DistrictController::class, 'index'])->name('district');
    Route::post('district-store', [DistrictController::class, 'store'])->name('district.store');
    Route::post('district-update-{id}', [DistrictController::class, 'update'])->name('district.update');

    Route::post('get-district-front', [DistrictController::class, 'get_district_front'])->name('get.district.front');
    Route::post('get-district', [DistrictController::class, 'get_district'])->name('get.district');

    // TODO: Category Routes
    Route::get('category', [CategoryController::class, 'index'])->name('category');
    Route::post('category-store', [CategoryController::class, 'store'])->name('category.store');
    Route::post('category-update-{id}', [CategoryController::class, 'update'])->name('category.update');

    // TODO: Post Routes
    Route::get('post', [PostController::class, 'index'])->name('post');
    Route::get('post-create', [PostController::class, 'create'])->name('post.create');
    Route::post('post-store', [PostController::class, 'store'])->name('post.store');
    Route::get('post-edit-{id}', [PostController::class, 'edit'])->name('post.edit');
    Route::post('post-update-{id}', [PostController::class, 'update'])->name('post.update');
    Route::get('post-delete-{id}', [PostController::class, 'destroy'])->name('post.delete');
    Route::post('post-activity', [PostController::class, 'post_activity'])->name('post.activity');

    // TODO: About Routes
    Route::get('about', [AboutController::class, 'index'])->name('about');
    Route::get('edit-about-{id}', [AboutController::class, 'edit'])->name('edit_about');
    // Route::post('category-store', [AboutController::class, 'store'])->name('category.store');
    Route::post('about-update-{id}', [AboutController::class, 'update'])->name('about.update');

    // TODO:  Doctors
    Route::get('doctor', [DoctorController::class, 'index'])->name('doctor');
    Route::get('edit-doctor-{id}', [DoctorController::class, 'edit'])->name('edit_doctor');
    // Route::post('category-store', [AboutController::class, 'store'])->name('category.store');
    Route::post('doctor-update-{id}', [DoctorController::class, 'update'])->name('doctor.update');

    // TODO: Service Category Routes
    // Route::get('service-category', [ServiceCategoryController::class, 'index'])->name('service-category');
    Route::post('service-category-store', [ServiceCategoryController::class, 'store'])->name('service-category.store');
    Route::post('service-category-update-{id}', [ServiceCategoryController::class, 'update'])->name('service-category.update');



    // TODO: Service Post
    Route::get('service-post', [ServiceController::class, 'index'])->name('service-post');
    Route::get('service-create', [ServiceController::class, 'create'])->name('service.create');
    Route::post('service-store', [ServiceController::class, 'store'])->name('service.store');
    Route::get('service-edit-{id}', [ServiceController::class, 'edit'])->name('service.edit');
    Route::post('service-update-{id}', [ServiceController::class, 'update'])->name('service.update');
    Route::get('service-delete-{id}', [ServiceController::class, 'destroy'])->name('service.delete');
    Route::post('service-activity', [ServiceController::class, 'service_activity'])->name('service.activity');

    // TODO:  Service
    Route::get('service', [ServiceController::class, 'create'])->name('service');
    // Route::get('edit-doctor-{id}', [ServiceController::class, 'edit'])->name('edit_doctor');
    // Route::post('category-store', [ServiceController::class, 'store'])->name('category.store');
    // Route::post('doctor-update-{id}', [ServiceController::class, 'update'])->name('doctor.update');

    // TODO: Image Gallery Routes
    Route::get('image-gallery', [ImageGalleryController::class, 'index'])->name('image.gallery');
    Route::post('image-gallery-store', [ImageGalleryController::class, 'store'])->name('image.gallery.store');
    Route::post('image-gallery-update-{id}', [ImageGalleryController::class, 'update'])->name('image.gallery.update');
    Route::get('image-gallery-delete-{id}', [ImageGalleryController::class, 'destroy'])->name('image.gallery.delete');

    // TODO: Video Gallery Routes
    Route::get('video-gallery', [VideoGalleryController::class, 'index'])->name('video.gallery');
    Route::post('video-gallery-store', [VideoGalleryController::class, 'store'])->name('video.gallery.store');
    Route::post('video-gallery-update-{id}', [VideoGalleryController::class, 'update'])->name('video.gallery.update');
    Route::get('video-gallery-delete-{id}', [VideoGalleryController::class, 'destroy'])->name('video.gallery.delete');


    // TODO: Slider Route
    Route::get('slider', [SliderController::class, 'index'])->name('slider');
    Route::post('slider-store', [SliderController::class, 'store'])->name('slider.store');
    Route::get('slider-delete-{id}', [SliderController::class, 'destroy'])->name('slider.delete');

    // TODO: Website Route
    Route::get('website', [WebsiteController::class, 'index'])->name('website');
    Route::post('website-update-{id}', [WebsiteController::class, 'update'])->name('website.update');

    // TODO: User Profile Route
    Route::get('profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('profile-update-{id}', [ProfileController::class, 'update'])->name('profile.update');

    // TODO: User Setthing Route
    Route::get('setting', [UserSettingController::class, 'index'])->name('setting');
    Route::post('setting-update-{id}', [UserSettingController::class, 'update'])->name('setting.update');

});
