<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;

class RegistrationController extends Controller
{
    public function confirm(Registration $registration)
    {
        $this->authorize('update', $registration);

        $registration->update(['status' => 'confirmed']);

        return back()->with('success', 'Registration confirmed.');
    }

    public function cancel(Registration $registration)
    {
        $this->authorize('update', $registration);

        $registration->update(['status' => 'cancelled']);

        return back()->with('success', 'Registration cancelled.');
    }
}
