<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VillaReservation;

class DashboardController extends Controller 
{
    public function index() 
    {
        $newReservationsCount = VillaReservation::where('notif', 0)->count();

        return view('Admin.index', compact('newReservationsCount'));
    }
}