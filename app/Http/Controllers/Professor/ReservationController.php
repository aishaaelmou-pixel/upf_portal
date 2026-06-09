<?php

namespace App\Http\Controllers\Professor;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomReservation;
use App\Services\RoomConflictChecker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    public function index()
    {
        $rooms = Room::with(['reservations' => fn ($q) => $q->where('date', '>=', now()->toDateString())])->get();
        $myReservations = Auth::user()->professor->reservations()
            ->with('room')
            ->latest('date')
            ->get();

        return view('professor.reservations.index', compact('rooms', 'myReservations'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required'],
            'end_time' => ['required', 'after:start_time'],
            'purpose' => ['required', 'string', 'max:500'],
        ]);

        if (RoomConflictChecker::hasConflict(
            (int) $data['room_id'],
            $data['date'],
            $data['start_time'],
            $data['end_time']
        )) {
            return back()->withInput()->with('error', 'Conflit horaire : la salle est déjà occupée.');
        }

        RoomReservation::create([
            'room_id' => $data['room_id'],
            'professor_id' => Auth::user()->professor->id,
            'date' => $data['date'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'purpose' => $data['purpose'],
        ]);

        return back()->with('success', 'Salle réservée avec succès.');
    }

    public function destroy(RoomReservation $reservation)
    {
        if ($reservation->professor_id !== Auth::user()->professor->id) {
            abort(403);
        }
        $reservation->delete();
        return back()->with('success', 'Réservation annulée.');
    }
}
