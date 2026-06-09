<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomReservation;
use App\Models\Schedule;
use App\Services\RoomConflictChecker;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReservationApiController extends Controller
{
    /**
     * Retourne toutes les réservations et cours pour le FullCalendar
     */
    public function events(Request $request)
    {
        $roomId = $request->query('room_id');
        $events = [];

        // 1. Fetch one-time room reservations
        $reservationsQuery = RoomReservation::with(['room', 'professor.user']);
        if ($roomId) {
            $reservationsQuery->where('room_id', $roomId);
        }
        $reservations = $reservationsQuery->get();

        foreach ($reservations as $res) {
            $events[] = [
                'id' => 'res_'.$res->id,
                'title' => 'Réservé: '.$res->professor->user->name,
                'start' => $res->date->format('Y-m-d').'T'.$res->start_time,
                'end' => $res->date->format('Y-m-d').'T'.$res->end_time,
                'backgroundColor' => '#dc3545', // Red
                'borderColor' => '#dc3545',
                'extendedProps' => [
                    'room' => $res->room->name,
                    'purpose' => $res->purpose,
                    'type' => 'reservation'
                ]
            ];
        }

        // 2. Fetch recurring schedules
        $schedulesQuery = Schedule::with(['room', 'module', 'professor.user', 'group']);
        if ($roomId) {
            $schedulesQuery->where('room_id', $roomId);
        }
        $schedules = $schedulesQuery->get();

        foreach ($schedules as $s) {
            $events[] = [
                'id' => 'sch_'.$s->id,
                'title' => 'Cours: '.$s->module->name,
                'daysOfWeek' => [(int)$s->day_of_week],
                'startTime' => $s->start_time,
                'endTime' => $s->end_time,
                'backgroundColor' => '#0d6efd', // Blue
                'borderColor' => '#0d6efd',
                'extendedProps' => [
                    'room' => $s->room->name,
                    'professor' => $s->professor->user->name,
                    'group' => $s->group->name,
                    'type' => 'schedule'
                ]
            ];
        }

        return response()->json($events);
    }

    /**
     * Smart Booking Search
     */
    public function smartSearch(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'capacity' => 'nullable|integer',
            'equipment' => 'nullable|string' // eg "Projecteur"
        ]);

        $roomsQuery = Room::query();
        if ($request->filled('capacity')) {
            $roomsQuery->where('capacity', '>=', $request->capacity);
        }
        if ($request->filled('equipment')) {
            $roomsQuery->where('equipment', 'like', '%'.$request->equipment.'%');
        }

        $rooms = $roomsQuery->get();
        $availableRooms = collect();

        foreach ($rooms as $room) {
            if (!RoomConflictChecker::hasConflict($room->id, $request->date, $request->start_time, $request->end_time)) {
                $availableRooms->push($room);
            }
        }

        return response()->json([
            'success' => true,
            'count' => $availableRooms->count(),
            'rooms' => $availableRooms
        ]);
    }

    /**
     * Map Status
     */
    public function mapStatus(Request $request)
    {
        // Pour la carte interactive, retourne l'état des salles à l'instant T
        $now = Carbon::now();
        $date = $now->format('Y-m-d');
        $time = $now->format('H:i:s');
        $dayOfWeek = $now->dayOfWeek;

        $rooms = Room::all();
        $status = [];

        foreach ($rooms as $room) {
            // Check if occupied right now
            $isOccupied = RoomConflictChecker::hasConflict($room->id, $date, $time, clone($now)->addMinutes(1)->format('H:i:s'));
            $status[$room->id] = [
                'name' => $room->name,
                'capacity' => $room->capacity,
                'occupied' => $isOccupied,
                'color' => $isOccupied ? '#dc3545' : '#198754' // Red if occupied, Green if free
            ];
        }

        return response()->json($status);
    }
}
