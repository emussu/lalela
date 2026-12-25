<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SettingsController;

use App\Models\user_group;
use App\Models\permissions;
use App\Models\role_permissions;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\EnterpriseController;
use App\Http\Controllers\SurveyTemplateController;
use App\Http\Controllers\SurveyCampaignController;
use App\Http\Controllers\DataTriggerController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\EnterpriseCommunicationSettingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SurveyResponseController;
use App\Http\Controllers\SurveyFormController;
use App\Http\Controllers\SubscriptionPlanController;
use App\Http\Controllers\EnterpriseSubscriptionController;
use App\Http\Controllers\SubscriptionTransactionController;
use App\Http\Controllers\BillingController;
use Illuminate\Support\Facades\Auth;



Route::get('/', function () {

    $total_campaigns = DB::table('survey_campaigns')->count();
    $total_responses = DB::table('survey_responses')->count();
    $active_campaigns = DB::table('survey_campaigns')
        ->where('status', 'active')
        ->count();

    $stats = [
        'total_campaigns' => $total_campaigns,
        'total_responses' => $total_responses,
        'active_campaigns' => $active_campaigns,
        'response_rate' => $total_campaigns > 0
            ? round(($total_responses / $total_campaigns), 1)
            : 0
    ];

    $recentCampaigns = DB::table('survey_campaigns')
        ->orderBy('created_at', 'desc')
        ->limit(5)
        ->get();

    return view('welcome', compact('stats', 'recentCampaigns'));
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


Route::middleware('auth')->group(function () {
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


     //user groups
    Route::get('/setting', [SettingsController::class, 'userGroup'])->name('settings.usergroup');
    Route::post('/settings.create-usergroup', [SettingsController::class, 'createUserGroups'])->name('create-usergroup');
    Route::delete('/user-group/{id}', [SettingsController::class, 'DeleteUserGroup'])->name('delete-usergroup');
    Route::get('/settings.user-group/{id}', [SettingsController::class, 'editUserGroup'])->name('settings.editUsergroup');
    Route::put('/user-group/{id}/update', [SettingsController::class, 'updateUserGroup'])->name('settings.update');
    //permissions
    Route::get('/settings', [SettingsController::class, 'userRole'])->name('settings.userRole');
    Route::post('/settings.create-userRole', [SettingsController::class, 'createUserRole'])->name('create-userRole');
    Route::delete('/user-role/{id}', [SettingsController::class, 'DeleteUserRole'])->name('delete-userrole');
    Route::get('/settings.user-role/{id}', [SettingsController::class, 'editUserRole'])->name('settings.editUserRole');
    Route::put('/user-role/{id}/update', [SettingsController::class, 'updateUserRole'])->name('settings.updateRole');
    // User Management

    Route::get('/settings.users', [SettingsController::class, 'user'])->name('settings.user');
    Route::get('/settings.userlist', [SettingsController::class, 'userlist'])->name('settings.userlist');
    Route::post('/settings.create-user', [SettingsController::class, 'createUser'])->name('create-user');
    Route::get('/settings.user/{id}', [SettingsController::class, 'editUser'])->name('settings.editUser');
    Route::post('/users/{id}/update', [SettingsController::class, 'updateUser'])->name('setting.update');
    Route::patch('/settings/{id}/deactivate', [SettingsController::class, 'deactivate'])->name('deactivateUser');
    Route::patch('/settings/{id}/activate', [SettingsController::class, 'activate'])->name('activateUser');
    // System settings
    Route::get('/settings.systemSettings', [SettingsController::class, 'systemSettings'])->name('settings.systemSettings');
    Route::get('/settings.Settings', [SettingsController::class, 'Settings'])->name('settings.Settings');
    Route::post('/settings.create-settings', [SettingsController::class, 'createSettings'])->name('create-settings');
    Route::delete('/system-settings/{id}', [SettingsController::class, 'DeleteSettings'])->name('delete-settings');
   
      Route::post('/save-role-permissions', [SettingsController::class, 'store'])->name('saveRolePermissions');

      


Route::resource('enterprises', EnterpriseController::class);




Route::resource('subscription-plans', SubscriptionPlanController::class)
    ->except(['show']);

Route::get(
    '/enterprise-subscriptions',
    [EnterpriseSubscriptionController::class, 'index']
)->name('enterprise_subscriptions.index');



Route::get('/subscription-transactions', 
    [SubscriptionTransactionController::class, 'index']
)->name('enterprise_transactions.index');

Route::get('/billings', [BillingController::class, 'index'])
    ->name('billings.index');


Route::get('/templates', [SurveyTemplateController::class, 'templates.index']);
Route::post('/templates', [SurveyTemplateController::class, 'store']);
Route::get('/templates/{template}/edit', [SurveyTemplateController::class, 'edit']);
Route::put('/templates/{template}', [SurveyTemplateController::class, 'update']);
Route::delete('/templates/{template}', [SurveyTemplateController::class, 'destroy']);

Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
Route::get('/analytics/{id}', [AnalyticsController::class, 'show'])->name('analytics.show');
});
  Route::get('/analytics/csat-nps/{campaign}', [AnalyticsController::class, 'csatNps'])
        ->name('analytics.csat-nps');

Route::middleware('auth')->prefix('templates')->name('templates.')->group(function () {

    Route::get('/', [SurveyTemplateController::class, 'index'])->name('index');
    Route::post('/', [SurveyTemplateController::class, 'store'])->name('store');

    Route::get('/{template}/edit', [SurveyTemplateController::class, 'edit'])->name('edit');
    Route::put('/{template}', [SurveyTemplateController::class, 'update'])->name('update');
    Route::delete('/{template}', [SurveyTemplateController::class, 'destroy'])->name('destroy');

});





Route::middleware('auth')->prefix('campaigns')->name('campaigns.')->group(function () {

    // LIST
    Route::get('/', [SurveyCampaignController::class, 'index'])
        ->name('index');

    // CREATE
    Route::post('/', [SurveyCampaignController::class, 'store'])
        ->name('store');

    // VIEW SINGLE CAMPAIGN
    Route::get('/{id}', [SurveyCampaignController::class, 'show'])
        ->name('show');

    // EDIT FORM
    Route::get('/{id}/edit', [SurveyCampaignController::class, 'edit'])
        ->name('edit');

    // UPDATE
    Route::put('/{id}', [SurveyCampaignController::class, 'update'])
        ->name('update');

    // DELETE
    Route::delete('/{id}', [SurveyCampaignController::class, 'destroy'])
        ->name('destroy');
Route::get('/campaigns/{id}/run', [SurveyCampaignController::class, 'run'])
    ->name('run');
    Route::get('/campaigns/{id}/stop', [SurveyCampaignController::class, 'stop'])
    ->name('stop');
});

Route::middleware('auth')->prefix('triggers')->group(function () {

    Route::get('/', [DataTriggerController::class, 'index'])->name('triggers.index');
    Route::get('/create', [DataTriggerController::class, 'create'])->name('triggers.create');
    Route::post('/', [DataTriggerController::class, 'store'])->name('triggers.store');

    Route::get('/{id}', [DataTriggerController::class, 'show'])->name('triggers.show');
    Route::get('/{id}/edit', [DataTriggerController::class, 'edit'])->name('triggers.edit');
    Route::put('/{id}', [DataTriggerController::class, 'update'])->name('triggers.update');

    Route::get('/toggle/{id}', [DataTriggerController::class, 'toggle'])->name('triggers.toggle');
    Route::delete('/{id}', [DataTriggerController::class, 'destroy'])->name('triggers.destroy');

});

Route::middleware(['auth'])->group(function () {

    Route::get('/config', [EnterpriseCommunicationSettingController::class, 'index'])->name('config.index');

    Route::get('/config/create', [EnterpriseCommunicationSettingController::class, 'create'])->name('config.create');

    Route::post('/config', [EnterpriseCommunicationSettingController::class, 'store'])->name('config.store');

    Route::get('/config/{id}/edit', [EnterpriseCommunicationSettingController::class, 'edit'])->name('config.edit');

    Route::put('/config/{id}', [EnterpriseCommunicationSettingController::class, 'update'])->name('config.update');

    Route::delete('/config/{id}', [EnterpriseCommunicationSettingController::class, 'destroy'])->name('config.destroy');
});

Route::middleware(['auth'])->group(function () {


    Route::get('/billings/plans', [BillingController::class, 'plans'])
        ->name('billings.plans');

    Route::get('/billings/subscribe/{plan}', [BillingController::class, 'subscribe'])
        ->name('billings.subscribe');

    Route::post('/billings/mobile-money', [BillingController::class, 'mobileMoney'])
        ->name('billings.mobile-money');

    Route::post('/billings/card-payment', [BillingController::class, 'cardPayment'])
        ->name('billings.card-payment');

    Route::get('/billings/verify/{reference}', [BillingController::class, 'verify'])
        ->name('billings.verify');

});



Route::get('/survey/respond', [SurveyResponseController::class, 'handle']);
Route::get('/survey/{enterpriseName}/{recipientId}', [SurveyFormController::class, 'show']);
Route::post('/survey/submit/{recipientId}', [SurveyFormController::class, 'submit']);
Route::get('/survey/thank-you', function () {
    return view('survey.thank-you');
});
require __DIR__.'/auth.php';
