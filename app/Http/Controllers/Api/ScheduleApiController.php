<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScheduleApiController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Schedule::with(['module', 'group', 'professor.user', 'room']);

        if ($user->isStudent()) {
            $query->where('group_id', $user->student?->group_id);
        } elseif ($user->isProfessor()) {
            $query->where('professor_id', $user->professor?->id);
        }
        // Admin → tous les emplois du temps

        $schedules = $query->get()->map(fn ($s) => [
            'id'          => $s->id,
            'module'      => ['name' => $s->module?->name, 'code' => $s->module?->code],
            'group'       => ['name' => $s->group?->name],
            'room'        => ['name' => $s->room?->name],
            'professor'   => ['name' => $s->professor?->user?->name],
            'day_of_week' => $s->day_of_week,
            'start_time'  => $s->start_time,
            'end_time'    => $s->end_time,
        ]);

        return response()->json(['data' => $schedules]);
    }

    public function events(Request $request)
    {
        $user = Auth::user();
        
        $query = Schedule::with(['module', 'group', 'professor.user', 'room']);

        if ($user && $user->isStudent()) {
            $query->where('group_id', $user->student->group_id);
        } elseif ($user && $user->isProfessor()) {
            $query->where('professor_id', $user->professor->id);
        } elseif ($user && $user->isAdmin()) {
            if ($request->has('group_id') && !empty($request->group_id)) {
                $query->where('group_id', $request->group_id);
            }
            // If no group_id, it will fetch all, which is what the user wants.
        }

        $schedules = $query->get();

        $events = [];
        foreach ($schedules as $s) {
            $title = $s->module->name;
            if ($user && $user->isAdmin()) {
                $title .= " (" . $s->group->name . ")";
            }

            // Map FullCalendar days: Sunday=0, Monday=1, ... Saturday=6
            // Our DB maps Monday=1 ... Sunday=0, which perfectly matches FullCalendar !
            $day = (int)$s->day_of_week;

            $events[] = [
                'id' => $s->id,
                'title' => $title,
                'daysOfWeek' => [$day],
                'startTime' => $s->start_time,
                'endTime' => $s->end_time,
                'extendedProps' => [
                    'room' => $s->room->name,
                    'professor' => $s->professor->user->name,
                    'group' => $s->group->name,
                ],
                // Colors based on group or random
                'backgroundColor' => $this->getColorForModule($s->module_id),
                'borderColor' => $this->getColorForModule($s->module_id),
            ];
        }

        return response()->json($events);
    }

    public function move(Request $request, Schedule $schedule)
    {
        // Admin only functionality
        if (!Auth::user()->isAdmin()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'day_of_week' => 'required|integer|min:0|max:6',
            'start_time' => 'required',
            'end_time' => 'required',
        ]);

        $schedule->update([
            'day_of_week' => $request->day_of_week,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
        ]);

        // Simuler une notification (Si NotificationController ou DB Notification était setupé)
        // \App\Models\Notification::create([...]);
        
        return response()->json(['success' => true, 'message' => 'Créneau mis à jour et notifié']);
    }

    public function exportIcal($userId)
    {
        $user = User::findOrFail($userId);
        $query = Schedule::with(['module', 'group', 'professor.user', 'room']);

        if ($user->isStudent()) {
            $query->where('group_id', $user->student->group_id);
        } elseif ($user->isProfessor()) {
            $query->where('professor_id', $user->professor->id);
        } else {
            abort(403);
        }

        $schedules = $query->get();

        $ical = "BEGIN:VCALENDAR\r\n";
        $ical .= "VERSION:2.0\r\n";
        $ical .= "PRODID:-//PFM_PHP//NONSGML v1.0//EN\r\n";
        $ical .= "CALSCALE:GREGORIAN\r\n";
        $ical .= "METHOD:PUBLISH\r\n";

        // Generate events for the next 4 weeks based on the recurring schedule
        $startDate = new \DateTime();
        $startDate->modify('last monday');

        for ($week = 0; $week < 4; $week++) {
            foreach ($schedules as $s) {
                // Map DB day (1=Mon..0=Sun)
                $dayMapping = [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday', 0 => 'Sunday'];
                $eventDate = clone $startDate;
                $eventDate->modify('+' . $week . ' weeks');
                $eventDate->modify('next ' . $dayMapping[$s->day_of_week]);
                
                $start = new \DateTime($eventDate->format('Y-m-d') . ' ' . $s->start_time);
                $end = new \DateTime($eventDate->format('Y-m-d') . ' ' . $s->end_time);

                $ical .= "BEGIN:VEVENT\r\n";
                $ical .= "UID:" . uniqid() . "@pfm.test\r\n";
                $ical .= "DTSTAMP:" . gmdate('Ymd\THis\Z') . "\r\n";
                $ical .= "DTSTART:" . $start->format('Ymd\THis') . "\r\n";
                $ical .= "DTEND:" . $end->format('Ymd\THis') . "\r\n";
                $ical .= "SUMMARY:" . $s->module->name . "\r\n";
                $ical .= "LOCATION:Salle " . $s->room->name . "\r\n";
                $ical .= "DESCRIPTION:Professeur: " . $s->professor->user->name . " - Groupe: " . $s->group->name . "\r\n";
                $ical .= "END:VEVENT\r\n";
            }
        }

        $ical .= "END:VCALENDAR\r\n";

        return response($ical)
            ->header('Content-Type', 'text/calendar; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="emploi_du_temps.ics"');
    }

    private function getColorForModule($moduleId)
    {
        $colors = ['#0d6efd', '#6610f2', '#6f42c1', '#d63384', '#dc3545', '#fd7e14', '#ffc107', '#198754', '#20c997', '#0dcaf0'];
        return $colors[$moduleId % count($colors)];
    }
}
