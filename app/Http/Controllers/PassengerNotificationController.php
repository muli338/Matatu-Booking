<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PassengerNotificationController extends Controller
{
      public function index(Request $request)
    {
        // Read notification data from session
        $notification = $request->session()->get('notification');

        return view('passenger.notifications', compact('notification'));
    }
}
