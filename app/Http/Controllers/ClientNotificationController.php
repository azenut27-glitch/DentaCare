<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ClientNotificationController extends Controller
{
    public function markAsRead(Request $request, Notification $notification)
    {
        abort_unless((int) $notification->user_id === (int) $request->user()->id, 403);

        $notification->update(['is_read' => true]);

        return back()->with('success', 'Notification marked as read.');
    }

    public function markAllAsRead(Request $request)
    {
        Notification::where('user_id', $request->user()->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return back()->with('success', 'All notifications marked as read.');
    }

    public function replyToAdmin(Request $request)
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:3000'],
            'appointment_id' => ['nullable', 'integer', 'exists:appointments,id'],
        ]);

        $client = $request->user();
        $admins = User::query()
            ->whereRaw("LOWER(TRIM(COALESCE(role, ''))) = ?", ['admin'])
            ->get();

        $adminEmail = $admins->pluck('email')->filter()->first()
            ?? config('mail.from.address');

        if ($adminEmail) {
            try {
                $emailBody = "Client Reply from: {$client->name} ({$client->email})\n\n{$validated['message']}";
                Mail::raw($emailBody, function ($mail) use ($adminEmail, $client, $validated) {
                    $mail->to($adminEmail)
                         ->replyTo($client->email, $client->name)
                         ->subject("Client Reply - {$client->name}: {$validated['subject']}");
                });
            } catch (\Throwable $e) {
                // Hindi haharangin ang pag-save sa admin inbox kung hindi pa naka-set ang SMTP
            }
        }

        $storagePath = storage_path('app/client_emails.json');
        $messages = file_exists($storagePath)
            ? (json_decode(file_get_contents($storagePath), true) ?: [])
            : [];

        array_unshift($messages, [
            'id' => uniqid('msg_', true),
            'client_id' => $client->id,
            'client_name' => $client->name,
            'client_email' => $client->email,
            'appointment_id' => $validated['appointment_id'] ?? null,
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'is_read' => false,
            'sent_at' => now()->toDateTimeString(),
        ]);

        file_put_contents($storagePath, json_encode($messages, JSON_PRETTY_PRINT));

        return back()->with('success', 'Your reply has been sent to Admin.');
    }
}