<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FollowUpSession;
use App\Models\PatientDiscount;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;

class ClinicOperationsController extends Controller
{
    public function storeDiscount(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['nullable', 'integer'],
            'appointment_id' => ['nullable', 'integer'],
            'patient_name' => ['required', 'string', 'max:255'],
            'patient_email' => ['nullable', 'email', 'max:255'],
            'base_amount' => ['required', 'numeric', 'min:0'],
            'discount_type' => ['required', 'in:percent,fixed'],
            'discount_value' => ['required', 'numeric', 'min:0'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $base = (float) $validated['base_amount'];
        $val = (float) $validated['discount_value'];

        $discountAmount = $validated['discount_type'] === 'percent'
            ? round($base * (min(100, $val) / 100), 2)
            : round(min($base, $val), 2);

        $finalAmount = round(max(0, $base - $discountAmount), 2);

        PatientDiscount::create([
            'user_id' => $validated['user_id'] ?? null,
            'appointment_id' => $validated['appointment_id'] ?? null,
            'patient_name' => $validated['patient_name'],
            'patient_email' => $validated['patient_email'] ?? null,
            'base_amount' => round($base, 2),
            'discount_type' => $validated['discount_type'],
            'discount_value' => round($val, 2),
            'discount_amount' => $discountAmount,
            'final_amount' => $finalAmount,
            'reason' => $validated['reason'] ?? 'Clinic Discount',
        ]);

        return redirect()
            ->to(route('admin.dashboard', ['tab' => 'patient-discounts']))
            ->with('success', 'Patient discount saved. Final amount: ₱' . number_format($finalAmount, 2));
    }

    public function storeFollowUp(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['nullable', 'integer'],
            'appointment_id' => ['nullable', 'integer'],
            'patient_name' => ['required', 'string', 'max:255'],
            'patient_email' => ['nullable', 'email', 'max:255'],
            'service_name' => ['required', 'string', 'max:255'],
            'follow_up_type' => ['required', 'string', 'max:255'],
            'next_session_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        FollowUpSession::create([
            'user_id' => $validated['user_id'] ?? null,
            'appointment_id' => $validated['appointment_id'] ?? null,
            'patient_name' => $validated['patient_name'],
            'patient_email' => $validated['patient_email'] ?? null,
            'service_name' => $validated['service_name'],
            'follow_up_type' => $validated['follow_up_type'],
            'next_session_date' => $validated['next_session_date'],
            'status' => 'Scheduled',
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->to(route('admin.dashboard', ['tab' => 'followup-sessions']))
            ->with('success', 'Follow-up session scheduled for ' . Carbon::parse($validated['next_session_date'])->format('M d, Y') . '.');
    }

    public function markFollowUpDone(FollowUpSession $followUp)
    {
        $followUp->update(['status' => 'Completed']);

        return redirect()
            ->to(route('admin.dashboard', ['tab' => 'followup-sessions']))
            ->with('success', 'Follow-up session marked as completed.');
    }

    public function sendDueReminders()
    {
        $sentCount = $this->processUpcomingReminders([1, 2]);

        return redirect()
            ->to(route('admin.dashboard', ['tab' => 'reminders-only']))
            ->with('success', "Processed 1–2 day reminders. Sent/logged: {$sentCount} reminder(s).");
    }

    public function processUpcomingReminders(array $windows = [1, 2]): int
    {
        if (!Schema::hasTable('appointments')) {
            return 0;
        }

        $today = Carbon::today();
        $sentTotal = 0;

        foreach ($windows as $daysBefore) {
            $targetDate = $today->copy()->addDays((int) $daysBefore)->toDateString();

            $appointments = DB::table('appointments')
                ->whereDate('appointment_date', $targetDate)
                ->get();

            foreach ($appointments as $appt) {
                $status = strtolower(trim((string) ($appt->status ?? '')));
                if (in_array($status, ['cancelled', 'canceled', 'archived', 'done', 'completed'], true)) {
                    continue;
                }

                $alreadyLogged = DB::table('appointment_reminder_logs')
                    ->where('appointment_id', $appt->id)
                    ->where('days_before', (int) $daysBefore)
                    ->whereDate('reminder_date', $today->toDateString())
                    ->exists();

                if ($alreadyLogged) {
                    continue;
                }

                $patientEmail = $appt->client_email ?? $appt->email ?? null;
                $patientName = $appt->client_name ?? $appt->name ?? 'Patient';

                if (!$patientEmail && !empty($appt->user_id)) {
                    $user = User::find($appt->user_id);
                    $patientEmail = $user?->email;
                    $patientName = $user?->name ?? $patientName;
                }

                $service = $appt->service ?? 'Dental Appointment';
                $time = $appt->appointment_time ?? 'Scheduled Time';
                $dateLabel = Carbon::parse($appt->appointment_date)->format('M d, Y');

                if ($patientEmail) {
                    try {
                        Mail::raw(
                            "Hi {$patientName},\n\nReminder from DentaCare: your appointment for {$service} is in {$daysBefore} " .
                            ($daysBefore === 1 ? 'day' : 'days') . " on {$dateLabel} ({$time}).",
                            function ($message) use ($patientEmail, $daysBefore, $service) {
                                $message->to($patientEmail)
                                    ->subject("DentaCare Reminder ({$daysBefore}d before): {$service}");
                            }
                        );
                    } catch (\Throwable $e) {
                        // Keep reminder log even if mail transport is not configured yet in local dev
                    }
                }

                DB::table('appointment_reminder_logs')->insert([
                    'appointment_id' => $appt->id,
                    'days_before' => (int) $daysBefore,
                    'reminder_date' => $today->toDateString(),
                    'recipient_email' => $patientEmail,
                    'channel' => 'email+log',
                    'sent_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $sentTotal++;
            }
        }

        return $sentTotal;
    }
}