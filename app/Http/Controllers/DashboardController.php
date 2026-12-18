<?php

namespace App\Http\Controllers;

use App\Models\Computer;
use App\Models\Customer;

class DashboardController extends Controller
{
    public function index()
    {
        $inProgress = Computer::whereNull('completed_at')->count();
        $waiting = Computer::whereNotNull('completed_at')->whereNull('picked_up_at')->count();
        $pickedUp = Computer::whereNotNull('picked_up_at')->count();
        $customers = Customer::count();

        $latest = Computer::with('customer')->latest('received_at')->take(5)->get();

        return view('dashboard', compact('inProgress', 'waiting', 'pickedUp', 'customers', 'latest'));
    }
}
