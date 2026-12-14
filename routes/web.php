<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\ClinicOperationsController;
use App\Http\Controllers\ClientNotificationController;
use App\Models\Appointment;
use App\Models\Service;
use App\Models\Dentist;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Dito naka-define ang lahat ng URL routes ng DentaCare application.
*/

// Public Welcome Page: Maaaring ma-access kahit hindi pa naka-login
Route::get('/', function () {
    return view('welcome');
});

// Authenticated & Verified Routes: Para lang sa mga naka-login at verified na users
Route::middleware(['auth', 'verified'])->group(function () {

    // Main Dashboard page ng user (active services, dentists, appointments, at clients fallback)
    Route::get('/dashboard', function () {
        $services = Service::where('is_active', true)->orderBy('name')->get();
        $dentists = Dentist::where('is_active', true)->orderBy('name')->get();

        $activeAppointments = Appointment::where('user_id', auth()->id())
            ->whereNull('archived_at')
            ->latest()
            ->get();

        $ongoingAppointments = Appointment::where('user_id', auth()->id())
            ->whereNull('archived_at')
            ->whereRaw('LOWER(TRIM(status)) = ?', ['approved'])
            ->latest()
            ->get();

        $doneAppointments = Appointment::where('user_id', auth()->id())
            ->whereNull('archived_at')
            ->whereRaw('LOWER(TRIM(status)) = ?', ['done'])
            ->latest()
            ->get();

        $archivedAppointments = Appointment::where('user_id', auth()->id())
            ->whereNotNull('archived_at')
            ->latest()
            ->get();

        $clients = User::where('role', '!=', 'admin')->orderBy('name')->get();

        return view('dashboard', compact(
            'services',
            'dentists',
            'activeAppointments',
            'ongoingAppointments',
            'doneAppointments',
            'archivedAppointments',
            'clients'
        ));
    })->name('dashboard');

    // Services page para makita ang active dental services mula sa Admin/DB
    Route::get('/services', function () {
        $services = Service::where('is_active', true)->orderBy('name')->get();

        return view('services', compact('services'));
    })->name('services');

    // Dentists page para makita ang active dentists mula sa Admin/DB
    Route::get('/dentists', function () {
        $dentists = Dentist::where('is_active', true)->orderBy('name')->get();

        return view('dentists', compact('dentists'));
    })->name('dentists');

    // Appointments Routes: Pag-view (index), pag-book (store), at pag-request ng cancellation
    Route::get('/appointments', function () {
        $services = Service::where('is_active', true)->orderBy('name')->get();
        $dentists = Dentist::where('is_active', true)->orderBy('name')->get();

        $appointments = Appointment::where('user_id', auth()->id())
            ->whereNull('archived_at')
            ->latest()
            ->get();

        return view('appointments.index', compact(
            'services',
            'dentists',
            'appointments'
        ));
    })->name('appointments.index');

    Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');

    Route::patch('/appointments/{appointment}/request-cancel', [AppointmentController::class, 'requestCancel'])
        ->name('appointments.request-cancel');

    // Client Notification Bell Routes: Mark single/all as read & reply/email to admin
    Route::patch('/notifications/{notification}/read', [ClientNotificationController::class, 'markAsRead'])
        ->name('notifications.read');

    Route::patch('/notifications/read-all', [ClientNotificationController::class, 'markAllAsRead'])
        ->name('notifications.read-all');

    Route::post('/notifications/reply-admin', [ClientNotificationController::class, 'replyToAdmin'])
        ->name('notifications.reply-admin');

    // About Us page tungkol sa DentaCare clinic
    Route::get('/about', function () {
        return view('about');
    })->name('about');

    // Profile Routes: Pag-edit, pag-update, at pag-delete ng user account profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

// Admin Routes: Tanging naka-login ('auth') at may 'admin' role ('admin' middleware) lang ang makaka-access
// Lahat ng routes dito ay may `/admin` URL prefix at `admin.` route name prefix
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Naglo-load ng Admin Panel at ipinapasa ang active, ongoing, archived appointments, services, dentists, at clients
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    // Nagdadagdag ng bagong dental service sa database (Admin lang)
    Route::post('/services', [AdminController::class, 'storeService'])->name('services.store');

    // Nag-a-update ng existing dental service (Admin lang)
    Route::patch('/services/{service}', [AdminController::class, 'updateService'])->name('services.update');

    // Nag-a-archive / nagde-deactivate ng dental service (Admin lang)
    Route::patch('/services/{service}/archive', [AdminController::class, 'archiveService'])->name('services.archive');

    // Nagre-restore / nag-a-activate ng naka-archive na dental service (Admin lang)
    Route::patch('/services/{service}/restore', [AdminController::class, 'restoreService'])->name('services.restore');

    // Nagre-remove / nagde-delete nang tuluyan ng dental service (Admin lang)
    Route::delete('/services/{service}', [AdminController::class, 'destroyService'])->name('services.destroy');

    // Nagdadagdag ng bagong dentist/doctor sa database (Admin lang)
    Route::post('/dentists', [AdminController::class, 'storeDentist'])->name('dentists.store');

    // Nag-a-update ng existing dentist/doctor (Admin lang)
    Route::patch('/dentists/{dentist}', [AdminController::class, 'updateDentist'])->name('dentists.update');

    // Nag-a-archive / nagde-deactivate ng dentist/doctor (Admin lang)
    Route::patch('/dentists/{dentist}/archive', [AdminController::class, 'archiveDentist'])->name('dentists.archive');

    // Nagre-restore / nag-a-activate ng naka-archive na dentist/doctor (Admin lang)
    Route::patch('/dentists/{dentist}/restore', [AdminController::class, 'restoreDentist'])->name('dentists.restore');

    // Nagre-remove / nagde-delete nang tuluyan ng dentist/doctor (Admin lang)
    Route::delete('/dentists/{dentist}', [AdminController::class, 'destroyDentist'])->name('dentists.destroy');

    // Nag-a-approve ng appointment at nagpapadala ng confirmation email sa client
    Route::patch('/appointments/{appointment}/approve', [AdminController::class, 'approveAppointment'])->name('appointments.approve');

    // Nag-a-approve ng cancellation ng appointment at nagpapadala ng email sa client
    Route::patch('/appointments/{appointment}/approve-cancel', [AdminController::class, 'approveCancellation'])->name('appointments.approve-cancel');

    // Minamarkahan ang appointment bilang Done (Admin lang)
    Route::patch('/appointments/{appointment}/done', [AdminController::class, 'markAsDone'])->name('appointments.done');

    // Inililipat sa Archive ang appointment para hindi tumambak (Admin lang)
    Route::patch('/appointments/{appointment}/archive', [AdminController::class, 'archiveAppointment'])->name('appointments.archive');

    // Ibabalik mula Archive ang appointment kung kailangan (Admin lang)
    Route::patch('/appointments/{appointment}/unarchive', [AdminController::class, 'unarchiveAppointment'])->name('appointments.unarchive');

    // Clinic Operations: Patient Discounts, Follow-Up Sessions, at 1-2 Day Reminders
    Route::post('/discounts', [ClinicOperationsController::class, 'storeDiscount'])->name('discounts.store');
    Route::post('/follow-ups', [ClinicOperationsController::class, 'storeFollowUp'])->name('followups.store');
    Route::patch('/follow-ups/{followUp}/done', [ClinicOperationsController::class, 'markFollowUpDone'])->name('followups.done');
    Route::post('/reminders/run', [ClinicOperationsController::class, 'sendDueReminders'])->name('reminders.run');

    // Nagpapadala ng custom email message mula sa admin papunta sa client
    Route::post('/emails/send', [AdminController::class, 'sendEmail'])->name('emails.send');

    // Inbox ng mga email/mensahe na natanggap mula sa client (walang bagong DB table)
    Route::get('/emails', [AdminController::class, 'receivedEmails'])->name('emails.index');
    Route::patch('/emails/{id}/read', [AdminController::class, 'markReceivedEmailRead'])->name('emails.read');
    Route::delete('/emails/{id}', [AdminController::class, 'deleteReceivedEmail'])->name('emails.destroy');

    // Admin Profile Routes: Nakahiwalay sa client profile view at gumagamit ng `layouts.admin`
    Route::get('/profile', [AdminController::class, 'editProfile'])->name('profile.edit');
    Route::patch('/profile', [AdminController::class, 'updateProfile'])->name('profile.update');
});

// Naglo-load ng authentication routes (login, register, logout, password reset, etc.)
require __DIR__.'/auth.php';