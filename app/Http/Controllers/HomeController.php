<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function view()
    {
            if (Auth::check()) {
                // Get the current authenticated user
                $user = Auth::user();
                if ($user->role === 'USER') {
                    return redirect('/');
                } 
            }

        $userCount = User::count();
        $bookingCount = Booking::count();
        $roomCount = Room::count();
        return view('dashboard', compact('userCount', 'bookingCount', 'roomCount'));
    }

    public function destroy(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
        ]);

        $room = Room::findOrFail($request->input('room_id'));

        $room->delete();

        return redirect()->back()->with('status', 'Room deleted successfully.');
    }

    public function bookings()
    {
            if (Auth::check()) {
                // Get the current authenticated user
                $user = Auth::user();
                if ($user->role === 'USER') {
                    return redirect('/');
                } 
            }
            
        $bookingCount = Booking::count();
        $bookings = Booking::all();
        return view('bookings', compact('bookingCount', 'bookings'));
    }
    public function rooms()
    {
            if (Auth::check()) {
                // Get the current authenticated user
                $user = Auth::user();
                if ($user->role === 'USER') {
                    return redirect('/');
                } 
            }
            
        $roomsCount = Room::count();
        $rooms = Room::all();
        return view('admin-rooms', compact('roomsCount', 'rooms'));
    }   

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'bed' => 'nullable|string|max:255',
            'details' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $room = new Room();
        $room->name = $request->input('name');
        $room->price = $request->input('price');
        $room->bed = $request->input('bed');
        $room->details = $request->input('details');

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('rooms', 'public');
            $room->image = $imagePath;
        }

        $room->save();

        return redirect()->back()->with('success', 'Room added successfully.');
    }

    public function userrooms()
    {
        // Define the maximum number of characters you want to allow for the room details
        $maxCharacters = 50;
    
        // Get all rooms and apply character limit for each room's details
        $rooms = Room::all()->map(function ($room) use ($maxCharacters) {
            // Trim room details to the specified character limit
            if (strlen($room->details) > $maxCharacters) {
                $room->details = substr($room->details, 0, $maxCharacters) . '...'; // Append '...' to indicate truncation
            }
    
            return $room;
        });
    
        // Count the number of rooms
        $roomsCount = $rooms->count();
    
        // Pass the modified rooms and roomsCount to the view
        return view('rooms', compact('roomsCount', 'rooms'));
    }
    


}
