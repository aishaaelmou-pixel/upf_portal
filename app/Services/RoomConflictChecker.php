<?php

namespace App\Services;

use App\Models\Room;
use App\Models\RoomReservation;
use App\Models\Schedule;
use Carbon\Carbon;

class RoomConflictChecker
{
    public static function hasConflict(
        int $roomId,
        string $date,
        string $startTime,
        string $endTime,
        ?int $excludeReservationId = null
    ): bool {
        $start = Carbon::parse("$date $startTime");
        $end = Carbon::parse("$date $endTime");

        $reservations = RoomReservation::where('room_id', $roomId)
            ->where('date', $date)
            ->when($excludeReservationId, fn ($q) => $q->where('id', '!=', $excludeReservationId))
            ->get();

        foreach ($reservations as $reservation) {
            $rStart = Carbon::parse($reservation->date->format('Y-m-d').' '.$reservation->start_time);
            $rEnd = Carbon::parse($reservation->date->format('Y-m-d').' '.$reservation->end_time);
            if ($start < $rEnd && $end > $rStart) {
                return true;
            }
        }

        $dayOfWeek = Carbon::parse($date)->dayOfWeek;
        $schedules = Schedule::where('room_id', $roomId)->where('day_of_week', $dayOfWeek)->get();

        foreach ($schedules as $schedule) {
            $sStart = Carbon::parse($date.' '.$schedule->start_time);
            $sEnd = Carbon::parse($date.' '.$schedule->end_time);
            if ($start < $sEnd && $end > $sStart) {
                return true;
            }
        }

        return false;
    }

    /**
     * Suggests available rooms of similar capacity/features for a specific timeslot.
     */
    public static function suggestAlternatives(string $date, string $startTime, string $endTime, ?int $minCapacity = null)
    {
        $rooms = Room::when($minCapacity, fn($q) => $q->where('capacity', '>=', $minCapacity))->get();
        $availableRooms = collect();

        foreach ($rooms as $room) {
            if (!self::hasConflict($room->id, $date, $startTime, $endTime)) {
                $availableRooms->push($room);
            }
            if ($availableRooms->count() >= 3) break; // Suggest max 3 alternatives
        }

        return $availableRooms;
    }
}
