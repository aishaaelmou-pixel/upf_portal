<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Professor;
use App\Models\Room;
use App\Models\RoomReservation;
use App\Services\RoomConflictChecker;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = RoomReservation::with(['room', 'professor.user'])->latest('date')->get();
        $rooms = Room::all();
        $professors = Professor::with('user')->get();

        return view('admin.reservations.index', compact('reservations', 'rooms', 'professors'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'professor_id' => ['required', 'exists:professors,id'],
            'date' => ['required', 'date'],
            'start_time' => ['required'],
            'end_time' => ['required', 'after:start_time'],
            'purpose' => ['required', 'string'],
        ]);

        if (RoomConflictChecker::hasConflict(
            (int) $data['room_id'],
            $data['date'],
            $data['start_time'],
            $data['end_time']
        )) {
            return back()->with('error', 'Conflit horaire détecté.');
        }

        RoomReservation::create($data);

        return back()->with('success', 'Réservation créée.');
    }

    public function destroy(RoomReservation $reservation)
    {
        $reservation->delete();

        return back()->with('success', 'Réservation annulée.');
    }
}
