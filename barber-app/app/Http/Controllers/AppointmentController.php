<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return \App\Models\Appointment::with(['barber.user', 'service'])->orderBy('appointment_time', 'desc')->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'barber_id' => 'required|exists:barbers,id',
            'service_id' => 'required|exists:services,id',
            'appointment_time' => 'required|date|after:now',
            'customer_name' => 'required|string',
            'customer_phone' => 'required|string',
            'customer_email' => 'nullable|email',
        ]);

        // Check availability (simple overlapping check)
        // Assuming 30 min slots or service duration? For now, checking exact start time collision.
        // Ideally check: existing_start < new_end AND existing_end > new_start
        // We'll stick to exact time slot for MVP start.
        $exists = \App\Models\Appointment::where('barber_id', $validated['barber_id'])
            ->where('appointment_time', $validated['appointment_time']) // strict slot check
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();

        if ($exists) {
            return response()->json(['message' => 'Time slot unavailable'], 422);
        }

        $appointment = \App\Models\Appointment::create($validated);

        return response()->json($appointment, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return \App\Models\Appointment::with(['barber.user', 'service'])->findOrFail($id);
    }
}
