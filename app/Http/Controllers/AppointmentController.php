<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAppointmentRequest;
use App\Models\Appointment;
use App\Models\Customer;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with('customer')
            ->where('is_canceled', false)
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->get();

        return view('appointments.index', compact('appointments'));
    }

    public function create()
    {
        return view('appointments.create');
    }

    public function store(StoreAppointmentRequest $request)
    {
        $customer = Customer::firstOrCreate(
            ['name' => $request->customer_name],
            ['phone' => $request->phone ?? null, 'email' => $request->email ?? null]
        );

        Appointment::create([
            'customer_id' => $customer->id,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time,
            'notes' => $request->notes,
        ]);

        return redirect()->route('appointments.index')
                         ->with('success', 'Đặt lịch thành công!');
    }

    public function cancel(Appointment $appointment)
    {
        $appointment->update(['is_canceled' => true]);

        return redirect()->route('appointments.index')
                         ->with('success', 'Đã hủy lịch thành công!');
    }
}