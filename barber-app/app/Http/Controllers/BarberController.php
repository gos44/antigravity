<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BarberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return \App\Models\Barber::with('user')->where('status', 'active')->get();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return \App\Models\Barber::with([
            'user',
            'appointments' => function ($query) {
                $query->where('appointment_time', '>=', now());
            }
        ])->findOrFail($id);
    }
}
