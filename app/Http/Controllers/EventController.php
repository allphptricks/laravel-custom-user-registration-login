<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Event;
use Illuminate\Support\Str;
use App\Models\User;

class EventController extends Controller
{
    //
    public function index(){
        if(Auth::check()){
            return view("dashboard.events");
        }

        return redirect()->route('login')
        ->withErrors([
        'email' => 'Please login to access the dashboard.',
        ])->onlyInput('email');
    }

    public function store(Request $request)
    {
        // Validate the incoming request data
        $request->validate([
            'event_name' => 'required|string|max:255',
            'event_description' => 'required|string',
            'event_start_date' => 'required|date',
            'event_end_date' => 'required|date|after_or_equal:event_start_date',
            'registration_end_date' => 'required|date|before_or_equal:event_end_date',
            'image_poster' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // max size 2MB
            'publish' => 'required|boolean',
        ]);

        // Handle file upload
        if ($request->hasFile('image_poster')) {
            $imagePoster = $request->file('image_poster');
            $randomFileName = Str::random(20) . '.' . $imagePoster->getClientOriginalExtension();
            $imagePoster->move(public_path('assets/event_images'), $randomFileName);
        }

        // Create new event
        Event::create([
            'user_id' => auth()->id(), // Assuming the user is logged in
            'ev_name' => $request->input('event_name'),
            'ev_desc' => $request->input('event_description'),
            'ev_start_date' => $request->input('event_start_date'),
            'ev_end_date' => $request->input('registration_end_date'),
            'publish' => $request->input('publish'),
            'image_poster' => 'assets/event_images/' . $randomFileName,
        ]);

        // Redirect or return response
        return redirect()->route('events.index')->with('success', 'Event created successfully!');
    }
}
