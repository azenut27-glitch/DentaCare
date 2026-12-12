<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Dentist;
use App\Models\Service;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    /**
     * Naglo-load ng active services, active dentists, at appointments ng naka-login na user.
     */
    public function index(Request $request)
    {
        $services = Service::where('is_active', true)->orderBy('name')->get();
        $dentists = Dentist::where('is_active', true)->orderBy('name')->get();
        $appointments = Appointment::where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('appointments.index', compact('services', 'dentists', 'appointments'));
    }

    /**
     * Nagse-save ng bagong appointment na naka-`Pending` approval muna kasama ang `payment_method`.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'service' => 'required|string|max:255',
            'dentist' => 'required|string|max:255',
            'appointment_date' => 'required|date',
            'appointment_time' => 'nullable|string|max:100',
            'payment_method' => 'required|string|max:100',
            'notes' => 'nullable|string|max:1000',
        ]);

        Appointment::create([
            'user_id' => $request->user()->id,
            'service' => $validated['service'],
            'dentist' => $validated['dentist'],
            'appointment_date' => $validated['appointment_date'],
            'appointment_time' => $validated['appointment_time'] ?? null,
            'payment_method' => $validated['payment_method'],
            'notes' => $validated['notes'] ?? null,
            'status' => 'Pending',
        ]);

        return back()->with(
            'success',
            'Appointment submitted! Your booking status is now PENDING. Please wait for further notice and approval, thank you.'
        );
    }
}