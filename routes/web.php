<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// TODO: Admin
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\RoleController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\WebsiteController;
use App\Http\Controllers\Backend\NoticeController;
use App\Http\Controllers\Backend\ProfileController;
use App\Http\Controllers\Backend\UserSettingController;
use App\Http\Controllers\Backend\DristubutorController;
use App\Http\Controllers\Backend\ProductController;
use App\Http\Controllers\Backend\OrderManageController;
use App\Http\Controllers\Backend\OrderCreateController;
use App\Http\Controllers\Backend\MyOrderController;
use App\Http\Controllers\Backend\ReportController;
use App\Http\Controllers\Backend\PrescriptionController;
use App\Http\Controllers\Backend\StockHistoryController;
use App\Http\Controllers\Backend\MemberProfileController;
use App\Http\Controllers\Backend\SupportCenterController;
use App\Http\Controllers\Backend\AssignedIssueCenterController;
use App\Http\Controllers\Backend\BranchworkController;
use App\Http\Controllers\Backend\ProductSellController;
use App\Http\Controllers\Backend\LeaveApplicationController;
use App\Http\Controllers\Backend\AttendanceController;
use App\Http\Controllers\Backend\BranchZoneController;
use App\Http\Controllers\Backend\EmployedController;
use App\Http\Controllers\Backend\DesignationController;
use App\Http\Controllers\Backend\EmployeHistoryController;

use GuzzleHttp\Middleware;

Auth::routes();

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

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


    // TODO: Category Routes
    Route::get('category', [CategoryController::class, 'index'])->name('category');
    Route::post('category-store', [CategoryController::class, 'store'])->name('category.store');
    Route::post('category-update-{id}', [CategoryController::class, 'update'])->name('category.update');
    Route::get('category-delete-{id}', [CategoryController::class, 'destroy'])->name('category.delete');

    // TODO: Dristubutor Routes
    Route::get('dristubutor', [DristubutorController::class, 'index'])->name('dristubutor');
    Route::post('dristubutor-store', [DristubutorController::class, 'store'])->name('dristubutor.store');
    Route::post('dristubutor-update-{id}', [DristubutorController::class, 'update'])->name('dristubutor.update');
    Route::get('dristubutor-delete-{id}', [DristubutorController::class, 'destroy'])->name('dristubutor.delete');

    // TODO: Product Routes
    Route::get('product', [ProductController::class, 'index'])->name('product');
    Route::post('product-store', [ProductController::class, 'store'])->name('product.store');
    Route::post('product-update-{id}', [ProductController::class, 'update'])->name('product.update');
    Route::get('product-delete-{id}', [ProductController::class, 'destroy'])->name('product.delete');

    // Order-Confirm
    Route::get('product-list', [OrderCreateController::class, 'list'])->name('product-list');
    Route::post('order-store', [OrderCreateController::class, 'store'])->name('order.store');
    Route::post('order-update-{id}', [OrderCreateController::class, 'update'])->name('order.update');
    Route::get('order-delete-{id}', [OrderCreateController::class, 'destroy'])->name('order.delete');


    // My-Order
    Route::get('my-list', [MyOrderController::class, 'index'])->name('my-list');
    Route::post('my-update-{id}', [MyOrderController::class, 'update'])->name('my.update');
    Route::get('my-delete-{id}', [MyOrderController::class, 'destroy'])->name('my.delete');

    // TODO: Order Routes
    Route::get('order', [OrderManageController::class, 'index'])->name('order');
    Route::get('order-view-{id}', [OrderManageController::class, 'view'])->name('order.view');
    Route::post('order-update-{id}', [OrderManageController::class, 'update'])->name('order.update');
    Route::get('order-delete-{id}', [OrderManageController::class, 'destroy'])->name('order.delete');
    Route::get('get-branches', [OrderManageController::class, 'getBranches'])->name('get.branches');

    // TODO: Report Routes
    Route::get('report-product', [ReportController::class, 'index'])->name('report_product');
    Route::get('order-product', [ReportController::class, 'Order'])->name('order_monthly');
    Route::get('get-branches/{zone_id}', [ReportController::class, 'getBranches'])->name('get_branches');

    // TODO: Edit Stock Routes
    Route::get('monthly-product-report', [StockHistoryController::class, 'index'])->name('report_product_monthly');
    Route::get('stock-history', [StockHistoryController::class, 'reset'])->name('stock.history');

    // TODO: Report Presciption Routes
    Route::get('report-presciption', [ReportController::class, 'Presciption'])->name('report_presciption');
    Route::get('get-pbranches/{id}', [ReportController::class, 'pgetBranches']);

        Route::get('prescription', [ReportController::class, 'prescription'])
        ->name('prescription');


    // TODO: notice Route
    Route::get('notice', [NoticeController::class, 'index'])->name('notice');
    Route::post('notice-store', [NoticeController::class, 'store'])->name('notice.store');
    Route::get('notice-edit-{id}', [NoticeController::class, 'edit'])->name('notice.edit');
    Route::post('notice-update-{id}', [NoticeController::class, 'update'])->name('notice.update');
    Route::get('notice-delete-{id}', [NoticeController::class, 'destroy'])->name('notice.delete');


    // TODO: Member Route
    Route::get('member', [MemberProfileController::class, 'index'])->name('member');
    Route::post('member-store', [MemberProfileController::class, 'store'])->name('member.store');
    Route::get('member-edit-{id}', [MemberProfileController::class, 'edit'])->name('member.edit');
    Route::get('member-view-{id}', [MemberProfileController::class, 'view'])->name('member.view');
    Route::post('member-update-{id}', [MemberProfileController::class, 'update'])->name('member.update');
    Route::get('member-delete-{id}', [MemberProfileController::class, 'destroy'])->name('member.delete');

    // TODO: Presciption Route
    Route::get('presciption', [PrescriptionController::class, 'index'])->name('presciption');
    Route::post('presciption-store', [PrescriptionController::class, 'store'])->name('presciption.store');
    Route::get('presciption-edit-{id}', [PrescriptionController::class, 'edit'])->name('presciption.edit');
    Route::get('presciption-view-{id}', [PrescriptionController::class, 'view'])->name('presciption.view');
    Route::post('presciption-update-{id}', [PrescriptionController::class, 'update'])->name('presciption.update');
    Route::get('presciption-delete-{id}', [PrescriptionController::class, 'destroy'])->name('presciption.delete');

    // TODO: Website Route
    Route::get('website', [WebsiteController::class, 'index'])->name('website');
    Route::post('website-update-{id}', [WebsiteController::class, 'update'])->name('website.update');

    // TODO: User Profile Route
    Route::get('profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('profile-update-{id}', [ProfileController::class, 'update'])->name('profile.update');

    // TODO: User Setting Route
    Route::get('setting', [UserSettingController::class, 'index'])->name('setting');
    Route::post('setting-update-{id}', [UserSettingController::class, 'update'])->name('setting.update');

    // TODO: Support Center Route
    Route::get('support', [SupportCenterController::class, 'index'])->name('support');
    Route::get('support-edit-{id}', [SupportCenterController::class, 'edit'])->name('support.edit');
    Route::get('support-view-{id}', [SupportCenterController::class, 'show'])->name('support.view');
    Route::post('support-store', [SupportCenterController::class, 'store'])->name('support.store');
    Route::post('support-update-{id}', [SupportCenterController::class, 'update'])->name('support.update');
    Route::get('support-delete-{id}', [SupportCenterController::class, 'destroy'])->name('support.delete');

    // TODO: Assigned Support Center Route
    Route::get('asigned-support', [AssignedIssueCenterController::class, 'index'])->name('asigned_support');
    Route::get('asigned-support-edit-{id}', [AssignedIssueCenterController::class, 'edit'])->name('asigned_support.edit');
    Route::get('asigned-support-view-{id}', [AssignedIssueCenterController::class, 'show'])->name('asigned_support.view');
    Route::post('asigned-support-update-{id}', [AssignedIssueCenterController::class, 'update'])->name('asigned_support.update');



    // TODO: Product Sell Branch Wise Route
    Route::get('product-sell-all', [ProductSellController::class, 'view'])->name('product_sell_all');


    // TODO: Product Sell Branch Wise Route
    Route::get('product-sell', [ProductSellController::class, 'index'])->name('product_sell');
    Route::post('product-sell-store', [ProductSellController::class, 'store'])->name('product_sell.store');
    Route::get('product-sell-edit-{id}', [ProductSellController::class, 'edit'])->name('product_sell.edit');
    Route::get('product-sell-view-{id}', [ProductSellController::class, 'show'])->name('product_sell.view');
    Route::post('product-sell-update-{id}', [ProductSellController::class, 'update'])->name('product_sell.update');
    Route::get('product-sell-delete-{id}', [ProductSellController::class, 'destroy'])->name('product_sell.delete');


    // TODO: Branch Wise work Route
    Route::get('branch-work', [BranchworkController::class, 'index'])->name('branch_work');
    Route::post('branch-work-store', [BranchworkController::class, 'store'])->name('branch_work.store');
    Route::get('branch-work-edit-{id}', [BranchworkController::class, 'edit'])->name('branch_work.edit');
    Route::get('branch-work-view-{id}', [BranchworkController::class, 'show'])->name('branch_work.view');
    Route::post('branch-work-update-{id}', [BranchworkController::class, 'update'])->name('branch_work.update');
    Route::get('branch-work-delete-{id}', [BranchworkController::class, 'destroy'])->name('branch_work.delete');
    Route::get('/work/filter', [BranchworkController::class, 'filter'])->name('branch_work.filter');

    Route::get('all-work', [BranchworkController::class, 'all'])->name('all_work');

    // TODO: Assigned Support Center Route
    Route::get('issue-list', [AssignedIssueCenterController::class, 'list_view'])->name('issue_list');
    Route::get('issue-list-details-{id}', [AssignedIssueCenterController::class, 'list_view_details'])->name('list_view_details');


// TODO: leave Route
    Route::get('leave', [LeaveApplicationController::class, 'index'])->name('leave');
    Route::get('leave-list', [LeaveApplicationController::class, 'index_all'])->name('leave_all');
    Route::post('leave-store', [LeaveApplicationController::class, 'store'])->name('leave.store');
    Route::get('leave-edit-{id}', [LeaveApplicationController::class, 'edit'])->name('leave.edit');
    Route::get('leave-view-{id}', [LeaveApplicationController::class, 'show'])->name('leave.view');
    Route::post('leave-update-{id}', [LeaveApplicationController::class, 'update'])->name('leave.update');
    Route::get('leave-delete-{id}', [LeaveApplicationController::class, 'destroy'])->name('leave.delete');


// TODO: Attendance Route
    Route::get('attendance', [AttendanceController::class, 'index'])->name('attendance');
    Route::get('attendance-list', [AttendanceController::class, 'index_all'])->name('attendance_all');
    Route::post('attendance-checkin', [AttendanceController::class, 'Checkin'])->name('attendance.checkin');
    Route::post('attendance-checkout', [AttendanceController::class, 'Checkout'])->name('attendance.checkout');
    Route::get('attendance-edit-{id}', [AttendanceController::class, 'edit'])->name('attendance.edit');
    Route::post('attendance-update-{id}', [AttendanceController::class, 'update'])->name('attendance.update');
    Route::get('attendance-delete-{id}', [AttendanceController::class, 'destroy'])->name('attendance.delete');

// TODO: Zone-Branch Route
    Route::get('zone', [BranchZoneController::class, 'index'])->name('zone');
    Route::post('zone-store', [BranchZoneController::class, 'store'])->name('zone.store');
    Route::get('zone-edit-{id}', [BranchZoneController::class, 'edit'])->name('zone.edit');
    Route::post('zone-update-{id}', [BranchZoneController::class, 'update'])->name('zone.update');
    Route::get('zone-delete-{id}', [BranchZoneController::class, 'destroy'])->name('zone.delete');

    Route::get('attendance-list', [AttendanceController::class, 'index_total'])->name('attendance_list');
    Route::get('attendance-create', [AttendanceController::class, 'create'])->name('attendance.create');
    Route::post('attendance-store', [AttendanceController::class, 'store'])->name('attendance.store');

// TODO: Employe List Route
    Route::get('employe', [EmployedController::class, 'index'])->name('employe');
    Route::post('employe-store', [EmployedController::class, 'store'])->name('employe.store');
    Route::get('employe-edit-{id}', [EmployedController::class, 'edit'])->name('employe.edit');
    Route::get('employe-view-{id}', [EmployedController::class, 'show'])->name('employe.view');
    Route::post('employe-update-{id}', [EmployedController::class, 'update'])->name('employe.update');
    Route::get('employe-delete-{id}', [EmployedController::class, 'destroy'])->name('employe.delete');

// TODO: Designation List Route
    Route::get('designation', [DesignationController::class, 'index'])->name('designation');
    Route::post('designation-store', [DesignationController::class, 'store'])->name('designation.store');
    Route::get('designation-edit-{id}', [DesignationController::class, 'edit'])->name('designation.edit');
    Route::get('designation-view-{id}', [DesignationController::class, 'show'])->name('designation.view');
    Route::post('designation-update-{id}', [DesignationController::class, 'update'])->name('designation.update');
    Route::get('designation-delete-{id}', [DesignationController::class, 'destroy'])->name('designation.delete');

// TODO: Designation List Route
    Route::get('history', [EmployeHistoryController::class, 'index'])->name('history');
    Route::post('history-store', [EmployeHistoryController::class, 'store'])->name('history.store');
    Route::get('history-edit-{id}', [EmployeHistoryController::class, 'edit'])->name('history.edit');
    Route::get('history-view-{id}', [EmployeHistoryController::class, 'show'])->name('history.view');
    Route::post('history-update-{id}', [EmployeHistoryController::class, 'update'])->name('history.update');
    Route::get('history-delete-{id}', [EmployeHistoryController::class, 'destroy'])->name('history.delete');

    Route::get('/get-branch-by-zone', [EmployeHistoryController::class,'getBranchByZone'])->name('get.branch.by.zone');

});
