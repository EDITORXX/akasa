<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\VisitController;
use App\Http\Controllers\BrokerController;
use App\Http\Controllers\BrokerEmployeeController;
// use App\Http\Controllers\CompanyController; // Commented out - companies table doesn't exist
use App\Http\Controllers\ReportController;
use App\Http\Controllers\CacheController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
| These routes are loaded by the RouteServiceProvider and all of them
| will be assigned to the "web" middleware group.
|
*/

// Public routes (no authentication required)
Route::get('/', function () {
    return view('landing');
})->name('landing');

// Quick Access Routes REMOVED - Full authentication required for all dashboard access

// Test page for login links (development only)
Route::get('/test/login-links', function () {
    return view('test.login-links');
})->name('test.login-links');

// API route for fetching employees by broker (public for form)
Route::get('/api/brokers/{brokerId}/employees', function ($brokerId) {
    $employees = \App\Models\BrokerEmployee::where('broker_id', $brokerId)
        ->where('status', 'active')
        ->select('id', 'employee_name')
        ->get();
    
    return response()->json(['employees' => $employees]);
})->name('api.brokers.employees');

// Public Registration Routes
Route::get('/register/customer', [App\Http\Controllers\RegistrationController::class, 'showCustomerForm'])->name('registration.customer');
Route::post('/register/customer', [App\Http\Controllers\RegistrationController::class, 'registerCustomer']);

Route::get('/register/broker', [App\Http\Controllers\RegistrationController::class, 'showBrokerForm'])->name('registration.broker');
Route::post('/register/broker', [App\Http\Controllers\RegistrationController::class, 'registerBroker']);

// Authentication routes - Role-specific logins
Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login']);

Route::get('/manager/login', [AuthController::class, 'showLoginForm'])->name('manager.login');
Route::post('/manager/login', [AuthController::class, 'login']);

Route::get('/broker/login', [AuthController::class, 'showLoginForm'])->name('broker.login');
Route::post('/broker/login', [AuthController::class, 'login']);

Route::get('/crm/login', [AuthController::class, 'showLoginForm'])->name('crm.login');
Route::post('/crm/login', [AuthController::class, 'login']);

// Installer routes (must be before authentication middleware)
Route::middleware('check.install')->group(function () {
    Route::get('/install', [App\Http\Controllers\InstallerController::class, 'index'])->name('installer.index');
    Route::get('/install/step/{step}', [App\Http\Controllers\InstallerController::class, 'step'])->name('installer.step');
    Route::post('/install/validate/{step}', [App\Http\Controllers\InstallerController::class, 'validateStep'])->name('installer.validate');
    Route::post('/install', [App\Http\Controllers\InstallerController::class, 'install'])->name('installer.install');
});

// Centralized login route (for all roles)
Route::get('/login', [AuthController::class, 'showCentralizedLogin'])->name('login');
Route::post('/login', [AuthController::class, 'centralizedLogin']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Cache management routes (available to all authenticated users)
Route::post('/cache/clear', [CacheController::class, 'clear'])->middleware('auth')->name('cache.clear');

// Authenticated routes (require login)
Route::middleware(['auth', 'active'])->group(function () {
    
    // Super Admin Dashboard (Super Admin only)
    Route::prefix('super-admin')->name('super-admin.')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\Admin\SuperAdminDashboardController::class, 'index'])->name('dashboard');
        
        // Database Backup Routes (Super Admin only)
        Route::prefix('database-backup')->name('database-backup.')->group(function () {
            Route::post('/create', [App\Http\Controllers\Admin\SuperAdminDashboardController::class, 'backupDatabase'])->name('create');
            Route::get('/list', [App\Http\Controllers\Admin\SuperAdminDashboardController::class, 'listBackups'])->name('list');
            Route::get('/download/{filename}', [App\Http\Controllers\Admin\SuperAdminDashboardController::class, 'downloadBackup'])->name('download');
            Route::delete('/delete/{filename}', [App\Http\Controllers\Admin\SuperAdminDashboardController::class, 'deleteBackup'])->name('delete');
        });
        
        // Admin Permissions Configuration Routes (Super Admin only)
        Route::prefix('admin-permissions')->name('admin-permissions.')->group(function () {
            Route::get('/', [App\Http\Controllers\Admin\AdminPermissionController::class, 'index'])->name('index');
            Route::put('/{section}', [App\Http\Controllers\Admin\AdminPermissionController::class, 'update'])->name('update');
            Route::post('/initialize', [App\Http\Controllers\Admin\AdminPermissionController::class, 'initialize'])->name('initialize');
        });

        // System Updater Routes (Super Admin only)
        Route::prefix('updater')->name('updater.')->group(function () {
            Route::get('/', [App\Http\Controllers\UpdaterController::class, 'index'])->name('index');
            Route::post('/update', [App\Http\Controllers\UpdaterController::class, 'update'])->name('update');
        });
    });
    
    // Dashboard (all roles) - Always accessible if login enabled
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
    
    // API route for lead details (for modal) - must be before regular leads routes
    Route::get('/api/leads/{id}', [LeadController::class, 'show'])->name('api.leads.show');

    // Lead routes (all roles can access, but with different permissions)
    Route::middleware('module.access:leads')->prefix('leads')->name('leads.')->group(function () {
        Route::get('/', [LeadController::class, 'index'])->name('index');
        Route::get('/create', [LeadController::class, 'create'])->name('create');
        Route::post('/', [LeadController::class, 'store'])->name('store');
        Route::get('/{id}', [LeadController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [LeadController::class, 'edit'])->name('edit');
        Route::put('/{id}', [LeadController::class, 'update'])->name('update');
        Route::delete('/{id}', [LeadController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/status', [LeadController::class, 'updateStatus'])->name('status');
        Route::post('/{id}/force-unlock', [LeadController::class, 'forceUnlock'])->name('force-unlock');
        Route::get('/{id}/check-reassign', [LeadController::class, 'checkReassignPermission'])->name('check-reassign');
    });
    
    // Visit routes
    Route::middleware('module.access:visits')->prefix('visits')->name('visits.')->group(function () {
        Route::get('/', [VisitController::class, 'index'])->name('index');
        Route::get('/create/{customerId}', [VisitController::class, 'create'])->name('create');
        Route::post('/{customerId}', [VisitController::class, 'store'])->name('store');
        Route::put('/{customerId}', [VisitController::class, 'update'])->name('update');
    });
    
    // Broker routes
    Route::middleware('module.access:brokers')->prefix('brokers')->name('brokers.')->group(function () {
        Route::get('/', [BrokerController::class, 'index'])->name('index');
        Route::get('/create', [BrokerController::class, 'create'])->name('create');
        Route::post('/', [BrokerController::class, 'store'])->name('store');
        Route::get('/{id}', [BrokerController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [BrokerController::class, 'edit'])->name('edit');
        Route::put('/{id}', [BrokerController::class, 'update'])->name('update');
        Route::delete('/{id}', [BrokerController::class, 'destroy'])->name('destroy');
        
        // Admin and Super Admin only routes
        Route::middleware('role:admin,super_admin')->group(function () {
            Route::post('/{id}/verify', [BrokerController::class, 'verify'])->name('verify');
            Route::post('/{id}/reject', [BrokerController::class, 'reject'])->name('reject');
            Route::post('/{id}/assign-manager', [BrokerController::class, 'assignManager'])->name('assign-manager');
            Route::post('/{id}/remove-manager', [BrokerController::class, 'removeManager'])->name('remove-manager');
            Route::post('/{id}/status', [BrokerController::class, 'updateStatus'])->name('status');
        });
        
        // Broker Employee routes
        Route::prefix('{brokerId}/employees')->name('employees.')->group(function () {
            Route::get('/', [BrokerEmployeeController::class, 'index'])->name('index');
            Route::get('/create', [BrokerEmployeeController::class, 'create'])->name('create');
            Route::post('/', [BrokerEmployeeController::class, 'store'])->name('store');
            Route::get('/{id}', [BrokerEmployeeController::class, 'show'])->name('show');
            Route::post('/{id}/reset-pin', [BrokerEmployeeController::class, 'resetPin'])->name('reset-pin');
            Route::post('/{id}/activate', [BrokerEmployeeController::class, 'activate'])->name('activate');
            Route::post('/{id}/deactivate', [BrokerEmployeeController::class, 'deactivate'])->name('deactivate');
            Route::delete('/{id}', [BrokerEmployeeController::class, 'destroy'])->name('destroy');
        });
    });
    
    // Company routes (if needed)
    // Companies routes - Commented out as companies table doesn't exist
    // This is a placeholder for future multi-company support
    // Route::prefix('companies')->name('companies.')->group(function () {
    //     Route::get('/', [CompanyController::class, 'index'])->name('index');
    //     Route::get('/create', [CompanyController::class, 'create'])->name('create');
    //     Route::post('/', [CompanyController::class, 'store'])->name('store');
    //     Route::get('/{id}', [CompanyController::class, 'show'])->name('show');
    //     Route::get('/{id}/edit', [CompanyController::class, 'edit'])->name('edit');
    //     Route::put('/{id}', [CompanyController::class, 'update'])->name('update');
    //     Route::delete('/{id}', [CompanyController::class, 'destroy'])->name('destroy');
    // });
    
    // Reports routes
    Route::middleware('module.access:reports')->prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/create', [ReportController::class, 'create'])->name('create');
        Route::post('/', [ReportController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [ReportController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ReportController::class, 'update'])->name('update');
        Route::delete('/{id}', [ReportController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/run', [ReportController::class, 'run'])->name('run');
        Route::get('/{id}/preview', [ReportController::class, 'preview'])->name('preview');
    });
    
    // Profile routes (for all authenticated users)
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/edit', [App\Http\Controllers\ProfileController::class, 'edit'])->name('edit');
        Route::put('/update', [App\Http\Controllers\ProfileController::class, 'update'])->name('update');
    });
    
    // Notification routes
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [App\Http\Controllers\NotificationController::class, 'index'])->name('index');
        Route::post('/{id}/read', [App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('read');
        Route::post('/read-all', [App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('read-all');
        Route::get('/preferences', [App\Http\Controllers\NotificationController::class, 'preferences'])->name('preferences');
        Route::post('/preferences', [App\Http\Controllers\NotificationController::class, 'updatePreferences'])->name('preferences.update');
    });
    
    // Lock-in configuration routes (Admin, Super Admin, and Support with module access)
    Route::middleware(['role:admin,super_admin,support', 'support.access:lockin_settings'])->prefix('lockin')->name('lockin.')->group(function () {
        Route::get('/settings', [App\Http\Controllers\LockInConfigurationController::class, 'index'])->name('settings');
        Route::post('/settings', [App\Http\Controllers\LockInConfigurationController::class, 'update'])->name('settings.update');
        Route::get('/broker/{brokerId}', [App\Http\Controllers\LockInConfigurationController::class, 'showBroker'])->name('broker.show');
        Route::post('/broker/{brokerId}', [App\Http\Controllers\LockInConfigurationController::class, 'updateBroker'])->name('broker.update');
    });

    // Duplicate Notification Settings routes (Admin, Super Admin, and Support with module access)
    Route::middleware(['role:admin,super_admin,support', 'support.access:duplicate_notification_settings'])->prefix('admin/duplicate-notification-settings')->name('admin.duplicate-notification-settings.')->group(function () {
        Route::get('/', [App\Http\Controllers\DuplicateNotificationSettingsController::class, 'index'])->name('index');
        Route::post('/', [App\Http\Controllers\DuplicateNotificationSettingsController::class, 'update'])->name('update');
    });

    // Form Configuration routes (Admin and Super Admin only)
    Route::middleware('role:admin,super_admin')->prefix('admin/forms')->name('admin.forms.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\FormConfigurationController::class, 'index'])->name('index');
        Route::post('/fields', [App\Http\Controllers\Admin\FormConfigurationController::class, 'store'])->name('store');
        Route::get('/fields/{id}', [App\Http\Controllers\Admin\FormConfigurationController::class, 'show'])->name('show');
        Route::put('/fields/{id}', [App\Http\Controllers\Admin\FormConfigurationController::class, 'update'])->name('update');
        Route::delete('/fields/{id}', [App\Http\Controllers\Admin\FormConfigurationController::class, 'destroy'])->name('destroy');
        Route::post('/fields/{id}/toggle-visibility', [App\Http\Controllers\Admin\FormConfigurationController::class, 'toggleVisibility'])->name('toggle-visibility');
        Route::post('/reorder', [App\Http\Controllers\Admin\FormConfigurationController::class, 'reorder'])->name('reorder');
    });

    // Dashboard Widgets routes (Admin, Manager, and Broker)
    Route::middleware('role:admin,manager,broker')->prefix('admin/widgets')->name('admin.widgets.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\DashboardWidgetController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\Admin\DashboardWidgetController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\Admin\DashboardWidgetController::class, 'store'])->name('store');
        Route::get('/layout-designer', [App\Http\Controllers\Admin\DashboardWidgetController::class, 'layoutDesigner'])->name('layout-designer');
        Route::get('/layout-assignments', [App\Http\Controllers\Admin\DashboardWidgetController::class, 'assignments'])->name('assignments');
        Route::post('/assign-to-role', [App\Http\Controllers\Admin\DashboardWidgetController::class, 'assignToRole'])->name('assign-to-role');
        Route::post('/assign-to-user', [App\Http\Controllers\Admin\DashboardWidgetController::class, 'assignToUser'])->name('assign-to-user');
        Route::delete('/remove-assignment', [App\Http\Controllers\Admin\DashboardWidgetController::class, 'removeAssignment'])->name('remove-assignment');
        Route::get('/layout-lock-status', [App\Http\Controllers\Admin\DashboardWidgetController::class, 'getLayoutLockStatus'])->name('layout-lock-status');
        Route::post('/layout-lock-toggle', [App\Http\Controllers\Admin\DashboardWidgetController::class, 'toggleLayoutLock'])->name('layout-lock-toggle');
        Route::post('/update-positions', [App\Http\Controllers\Admin\DashboardWidgetController::class, 'updatePositions'])->name('update-positions');
        Route::post('/save-template', [App\Http\Controllers\Admin\DashboardWidgetController::class, 'saveTemplate'])->name('save-template');
        Route::post('/{id}/update-position', [App\Http\Controllers\Admin\DashboardWidgetController::class, 'updatePosition'])->name('update-position');
        Route::get('/{id}/edit', [App\Http\Controllers\Admin\DashboardWidgetController::class, 'edit'])->name('edit');
        Route::put('/{id}', [App\Http\Controllers\Admin\DashboardWidgetController::class, 'update'])->name('update');
        Route::post('/{id}/toggle', [App\Http\Controllers\Admin\DashboardWidgetController::class, 'toggle'])->name('toggle');
        Route::delete('/{id}', [App\Http\Controllers\Admin\DashboardWidgetController::class, 'destroy'])->name('destroy');
    });

    // User Management routes (Admin, Super Admin, and Support with module access)
    Route::middleware(['role:admin,super_admin,support', 'support.access:user_settings'])->prefix('admin/users')->name('admin.users.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\Admin\UserController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\Admin\UserController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [App\Http\Controllers\Admin\UserController::class, 'edit'])->name('edit');
        Route::put('/{id}', [App\Http\Controllers\Admin\UserController::class, 'update'])->name('update');
        Route::delete('/{id}', [App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('destroy');
    });

    // Color Settings routes (Admin, Super Admin, and Support with module access)
    Route::middleware(['role:admin,super_admin,support', 'support.access:color_settings'])->prefix('admin/color-settings')->name('admin.color-settings.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\ColorSettingController::class, 'index'])->name('index');
        Route::post('/update-bulk', [App\Http\Controllers\Admin\ColorSettingController::class, 'updateBulk'])->name('update-bulk');
        Route::put('/{id}', [App\Http\Controllers\Admin\ColorSettingController::class, 'update'])->name('update');
        Route::post('/reset', [App\Http\Controllers\Admin\ColorSettingController::class, 'reset'])->name('reset');
    });

    // General Settings routes (Admin, Super Admin, and Support with module access)
    Route::middleware(['role:admin,super_admin,support', 'support.access:system_settings'])->prefix('admin/general-settings')->name('admin.general-settings.')->group(function () {
        Route::post('/update', [App\Http\Controllers\Admin\GeneralSettingController::class, 'update'])->name('update');
    });

    // Email Automation routes (Admin only)
    Route::middleware('role:admin,super_admin')->prefix('admin/email-automations')->name('admin.email-automations.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\EmailAutomationController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\Admin\EmailAutomationController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\Admin\EmailAutomationController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [App\Http\Controllers\Admin\EmailAutomationController::class, 'edit'])->name('edit');
        Route::put('/{id}', [App\Http\Controllers\Admin\EmailAutomationController::class, 'update'])->name('update');
        Route::post('/{id}/toggle', [App\Http\Controllers\Admin\EmailAutomationController::class, 'toggle'])->name('toggle');
        Route::post('/{id}/duplicate', [App\Http\Controllers\Admin\EmailAutomationController::class, 'duplicate'])->name('duplicate');
        Route::get('/{id}/preview', [App\Http\Controllers\Admin\EmailAutomationController::class, 'preview'])->name('preview');
        Route::delete('/{id}', [App\Http\Controllers\Admin\EmailAutomationController::class, 'destroy'])->name('destroy');
    });

    // Announcement routes (Admin, Manager, CRM)
    Route::prefix('admin/announcements')->name('admin.announcements.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\AnnouncementController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\Admin\AnnouncementController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\Admin\AnnouncementController::class, 'store'])->name('store');
        Route::get('/{id}', [App\Http\Controllers\Admin\AnnouncementController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [App\Http\Controllers\Admin\AnnouncementController::class, 'edit'])->name('edit');
        Route::put('/{id}', [App\Http\Controllers\Admin\AnnouncementController::class, 'update'])->name('update');
        Route::delete('/{id}', [App\Http\Controllers\Admin\AnnouncementController::class, 'destroy'])->name('destroy');
        
        // Admin-only settings
        Route::middleware('role:admin,super_admin')->group(function () {
            Route::get('/settings', [App\Http\Controllers\Admin\AnnouncementController::class, 'settings'])->name('settings');
            Route::post('/settings', [App\Http\Controllers\Admin\AnnouncementController::class, 'updateSettings'])->name('update-settings');
        });
    });

    // Announcement Popup routes (All authenticated users)
    Route::prefix('api/announcements')->name('announcements.')->group(function () {
        Route::get('/popups', [App\Http\Controllers\AnnouncementPopupController::class, 'getEligiblePopups'])->name('popups');
        Route::post('/{id}/mark-shown', [App\Http\Controllers\AnnouncementPopupController::class, 'markAsShown'])->name('mark-shown');
        Route::post('/{id}/acknowledge', [App\Http\Controllers\AnnouncementPopupController::class, 'acknowledge'])->name('acknowledge');
        Route::post('/{id}/remind-later', [App\Http\Controllers\AnnouncementPopupController::class, 'remindLater'])->name('remind-later');
    });

    // Email Template routes (Admin only)
    Route::middleware('role:admin,super_admin')->prefix('admin/email-templates')->name('admin.email-templates.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\EmailTemplateController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\Admin\EmailTemplateController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\Admin\EmailTemplateController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [App\Http\Controllers\Admin\EmailTemplateController::class, 'edit'])->name('edit');
        Route::put('/{id}', [App\Http\Controllers\Admin\EmailTemplateController::class, 'update'])->name('update');
        Route::get('/{id}/preview', [App\Http\Controllers\Admin\EmailTemplateController::class, 'preview'])->name('preview');
        Route::delete('/{id}', [App\Http\Controllers\Admin\EmailTemplateController::class, 'destroy'])->name('destroy');
    });

    // Activity Logs routes (Admin only)
    Route::middleware('role:admin,super_admin')->prefix('admin/activity-logs')->name('admin.activity-logs.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\ActivityLogController::class, 'index'])->name('index');
        Route::get('/{id}', [App\Http\Controllers\Admin\ActivityLogController::class, 'show'])->name('show');
        Route::get('/statistics', [App\Http\Controllers\Admin\ActivityLogController::class, 'statistics'])->name('statistics');
        Route::post('/export', [App\Http\Controllers\Admin\ActivityLogController::class, 'export'])->name('export');
    });

    // Support Access Management routes (Admin only)
    Route::middleware('role:admin,super_admin')->prefix('admin/support-access')->name('admin.support-access.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\SupportAccessController::class, 'index'])->name('index');
        Route::post('/enable', [App\Http\Controllers\Admin\SupportAccessController::class, 'enable'])->name('enable');
        Route::post('/disable', [App\Http\Controllers\Admin\SupportAccessController::class, 'disable'])->name('disable');
        Route::get('/activity-logs', [App\Http\Controllers\Admin\SupportAccessController::class, 'activityLogs'])->name('activity-logs');
    });

    // Role Access Management routes (Admin and Support)
    Route::middleware(['auth'])->prefix('admin/role-access')->name('admin.role-access.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\RoleAccessController::class, 'index'])->name('index');
        Route::post('/{role}/update', [App\Http\Controllers\Admin\RoleAccessController::class, 'update'])->name('update');
    });

    // Redirect routes to check module access first
    Route::middleware(['auth', 'module.access:settings'])->prefix('admin')->group(function () {
        // Settings routes already have role middleware, module access is additional check
    });

    // Support Dashboard routes (Support users only)
    Route::middleware(['auth', 'support.access'])->prefix('support')->name('support.')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\SupportDashboardController::class, 'index'])->name('dashboard');
        
        // Import/Export routes
        Route::prefix('import-export')->name('import-export.')->group(function () {
            Route::get('/', [App\Http\Controllers\Support\ImportExportController::class, 'index'])->name('index');
            Route::get('/export/forms', [App\Http\Controllers\Support\ImportExportController::class, 'exportForms'])->name('export.forms');
            Route::post('/import/forms', [App\Http\Controllers\Support\ImportExportController::class, 'importForms'])->name('import.forms');
            Route::get('/export/automations', [App\Http\Controllers\Support\ImportExportController::class, 'exportAutomations'])->name('export.automations');
            Route::post('/import/automations', [App\Http\Controllers\Support\ImportExportController::class, 'importAutomations'])->name('import.automations');
            Route::get('/export/widgets', [App\Http\Controllers\Support\ImportExportController::class, 'exportWidgets'])->name('export.widgets');
            Route::post('/import/widgets', [App\Http\Controllers\Support\ImportExportController::class, 'importWidgets'])->name('import.widgets');
        });
        // Settings routes with module check
        Route::middleware('support.access:lockin_settings')->get('/settings/lockin', function() {
            return redirect()->route('lockin.settings');
        })->name('settings.lockin');
        Route::middleware('support.access:duplicate_notification_settings')->get('/settings/duplicate-notification', function() {
            return redirect()->route('admin.duplicate-notification-settings.index');
        })->name('settings.duplicate-notification');
        Route::middleware('support.access:color_settings')->get('/settings/color', function() {
            return redirect()->route('admin.color-settings.index');
        })->name('settings.color');
    });

    // System Update routes (Admin only)
    Route::middleware('role:admin,super_admin')->prefix('admin/update')->name('admin.update.')->group(function () {
        Route::get('/', [App\Http\Controllers\UpdateController::class, 'index'])->name('index');
        Route::get('/preview', [App\Http\Controllers\UpdateController::class, 'preview'])->name('preview');
        Route::post('/preview', [App\Http\Controllers\UpdateController::class, 'analyzePreview'])->name('preview.analyze');
        Route::post('/apply', [App\Http\Controllers\UpdateController::class, 'apply'])->name('apply');
    });

    // Rate Revision routes (Admin/Manager)
    Route::middleware(['auth', 'active', 'role:admin,manager'])->prefix('admin/rate-revision')->name('admin.rate-revision.')->group(function () {
        Route::get('/broker', [App\Http\Controllers\RateRevisionController::class, 'showRateRevisionForm'])->name('broker');
        Route::post('/broker/send', [App\Http\Controllers\RateRevisionController::class, 'sendRateRevisionToBroker'])->name('broker.send');
        Route::get('/customer-alert', [App\Http\Controllers\RateRevisionController::class, 'showCustomerAlertForm'])->name('customer-alert');
        Route::post('/customer-alert/send', [App\Http\Controllers\RateRevisionController::class, 'sendRateRevisionToVisitedCustomers'])->name('customer-alert.send');
    });
});

