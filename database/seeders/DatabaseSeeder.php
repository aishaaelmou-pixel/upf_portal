<?php

namespace Database\Seeders;

use App\Models\Absence;
use App\Models\AdminRequest;
use App\Models\Announcement;
use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\Comment;
use App\Models\CourseMaterial;
use App\Models\Filiere;
use App\Models\Grade;
use App\Models\Group;
use App\Models\LessonLog;
use App\Models\LiveStream;
use App\Models\Module;
use App\Models\Professor;
use App\Models\Room;
use App\Models\RoomReservation;
use App\Models\Schedule;
use App\Models\Student;
use App\Models\User;
use App\Models\VideoLesson;
use App\Services\GradeCalculator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ─── ADMIN ───────────────────────────────────────────────────────────
        User::firstOrCreate(['email' => 'admin@upf.ma'], [
            'name'              => 'Administration UPF',
            'password'          => Hash::make('password'),
            'role'              => 'admin',
            'phone'             => '0535123456',
            'email_verified_at' => now(),
        ]);

        // ─── ACADEMIC STRUCTURE ───────────────────────────────────────────────
        $this->call(AcademicStructureSeeder::class);

        $allFilieres = Filiere::all();
        $allModules = Module::all();

        // ─── ROOMS ───────────────────────────────────────────────────────────
        $roomsData = [
            ['Amphi A',          200, 'Bâtiment A', 'Projecteur, Son, Climatisation'],
            ['Amphi B',          150, 'Bâtiment A', 'Projecteur, Micro'],
            ['Salle B101',        40, 'Bâtiment B', 'PC, Projecteur, Tableau'],
            ['Salle B102',        40, 'Bâtiment B', 'PC, Projecteur, Tableau'],
            ['Salle C201',        35, 'Bâtiment C', 'Tableau interactif'],
            ['Salle C202',        35, 'Bâtiment C', 'Tableau interactif'],
            ['Labo Informatique', 30, 'Bâtiment D', '30 postes, Internet haut débit'],
            ['Labo Réseaux',      28, 'Bâtiment D', 'Équipement Cisco, Switch'],
            ['Salle TD1',         25, 'Bâtiment E', 'Tableau blanc, Vidéo'],
            ['Salle TD2',         25, 'Bâtiment E', 'Tableau blanc, Vidéo'],
            ['Salle Architecture',40, 'Bâtiment F', 'Tables à dessin, Traceurs'],
            ['Clinique Dentaire', 50, 'Bâtiment G', 'Fauteuils dentaires, Radiologie'],
        ];

        $rooms = collect($roomsData)->map(fn ($r) => Room::firstOrCreate(
            ['name' => $r[0]],
            ['capacity' => $r[1], 'building' => $r[2], 'equipment' => $r[3]]
        ));

        // ─── GROUPS per FILIERE ───────────────────────────────────────────────
        $allGroups = collect();
        foreach ($allFilieres as $filiere) {
            $duration = $filiere->duration_years ?? 5; // Fallback
            for ($level = 1; $level <= $duration; $level++) {
                $groupName = "{$filiere->code}-{$level}A";
                $group = Group::firstOrCreate(
                    ['name' => $groupName, 'filiere_id' => $filiere->id],
                    ['level' => $level]
                );
                $allGroups->push($group);
                
                // Attach modules of this filiere AND this year to the group
                $yearModules = $allModules->where('filiere_id', $filiere->id)->where('year', $level)->pluck('id');
                $group->modules()->syncWithoutDetaching($yearModules);
            }
        }

        // ─── PROFESSORS (30) ──────────────────────────────────────────────────
        $profData = [
            ['Pr. Mohammed Alaoui',      'Informatique, Web'],
            ['Dr. Fatima Bennani',       'Bases de données'],
            ['Dr. Youssef El Idrissi',   'Réseaux, Sécurité'],
            ['Dr. Sara Tazi',            'IA, Machine Learning'],
            ['M. Karim Cherkaoui',       'Gestion de projet'],
            ['Mme. Leila Mansouri',      'Anglais, Communication'],
            ['Dr. Hassan Ouazzani',      'Économie, Finance'],
            ['Pr. Aicha Berrada',        'Droit Civil, Pénal'],
            ['Dr. Omar Ziani',           'Génie Civil, RDM'],
            ['Pr. Nadia Lahlou',         'Anatomie, Physiologie'],
            // Extra professors for coverage
            ['Pr. Adil El Fassi',        'Architecture'],
            ['Dr. Salma Tber',           'Dentisterie'],
            ['Pr. Reda Chraibi',         'Mathématiques'],
            ['Dr. Imane El Amrani',      'Physique'],
            ['Pr. Yassine Bouazza',      'Systèmes Embarqués'],
            ['Dr. Kenza Filali',         'Marketing'],
            ['M. Hicham Bennis',         'Comptabilité'],
            ['Mme. Soukaina Berrada',    'Design Urbain'],
            ['Dr. Mehdi Tazi',           'Chirurgie Buccale'],
            ['Pr. Ilias Berrada',        'Structures'],
        ];

        $professors = [];
        foreach ($profData as $idx => $p) {
            $email = "prof" . ($idx + 1) . "@upf.ma";
            // Hardcode one specific email for demo if needed, else auto
            if ($idx === 0) $email = "mkzadri@upf.ma";

            $user = User::firstOrCreate(['email' => $email], [
                'name'              => $p[0],
                'password'          => Hash::make('password'),
                'role'              => 'professor',
                'phone'             => '0661234' . str_pad((string)($idx), 3, '0', STR_PAD_LEFT),
                'email_verified_at' => now(),
                'is_active'         => true,
            ]);
            $professors[] = Professor::firstOrCreate(['user_id' => $user->id], [
                'speciality' => $p[1],
                'grade'      => 'Professeur',
            ]);
        }

        $professorsByFiliere = collect($professors)
            ->each->load('user')
            ->groupBy(fn (Professor $professor) => $professor->primaryFiliereCode());

        foreach ($allModules as $i => $module) {
            $filiereCode = $module->filiere?->code ?? 'GI';
            $pool = $professorsByFiliere->get($filiereCode, $professorsByFiliere->get('GI', collect($professors)));
            $prof = $pool->values()[$i % max(1, $pool->count())];

            $module->professors()->syncWithoutDetaching([$prof->id]);
        }

        // ─── STUDENTS (4-6 per Group) ─────────────────────────────────────────
        $firstNames = ['Ahmed', 'Youssef', 'Omar', 'Karim', 'Mehdi', 'Amine', 'Fatima', 'Sara', 'Lina', 'Nadia', 'Imane', 'Hajar'];
        $lastNames  = ['Alaoui', 'Bennani', 'Idrissi', 'Tazi', 'Cherkaoui', 'Mansouri', 'Berrada', 'Ouazzani', 'Ziani', 'Lahlou'];

        $students = [];
        $studentCounter = 1;
        foreach ($allGroups as $group) {
            $studentsPerGroup = 4;
            for ($i = 1; $i <= $studentsPerGroup; $i++) {
                $firstName = $firstNames[$studentCounter % count($firstNames)];
                $lastName  = $lastNames[$studentCounter % count($lastNames)];
                $email     = 'etudiant' . $studentCounter . '@upf.ma';

                $user = User::firstOrCreate(['email' => $email], [
                    'name'              => $firstName . ' ' . $lastName,
                    'password'          => Hash::make('password'),
                    'role'              => 'student',
                    'phone'             => '0661' . str_pad((string)(100000 + $studentCounter), 6, '0', STR_PAD_LEFT),
                    'email_verified_at' => now(),
                    'is_active'         => true,
                ]);

                $student = Student::firstOrCreate(['user_id' => $user->id], [
                    'group_id'   => $group->id,
                    'cne'        => 'K' . (100000000 + $studentCounter),
                    'birth_date' => '200' . ($studentCounter % 5) . '-01-01',
                ]);
                $students[] = $student;
                $studentCounter++;
            }
        }

        // ─── SCHEDULES (emplois du temps for EVERY module) ────────────────────
        $days  = [1, 2, 3, 4, 5, 6];
        $slots = [
            ['08:30', '10:30'],
            ['10:45', '12:45'],
            ['14:00', '16:00'],
            ['16:15', '18:15'],
        ];

        foreach ($allGroups as $group) {
            $groupModules = $allModules->where('filiere_id', $group->filiere_id)->where('year', $group->level)->values();
            $slotCounter = 0;
            foreach ($groupModules as $module) {
                // Determine a professor for this module
                $profId = $module->professors()->first()?->id ?? $professors[0]->id;
                
                Schedule::firstOrCreate([
                    'group_id'    => $group->id,
                    'module_id'   => $module->id,
                ], [
                    'day_of_week'  => $days[$slotCounter % count($days)],
                    'professor_id' => $profId,
                    'room_id'      => $rooms[$slotCounter % $rooms->count()]->id,
                    'start_time'   => $slots[floor($slotCounter / count($days)) % 4][0],
                    'end_time'     => $slots[floor($slotCounter / count($days)) % 4][1],
                ]);
                $slotCounter++;
            }
        }

        // ─── GRADES & ABSENCES ────────────────────────────────────────────────
        // To save time, we will only seed grades/absences for the first few students of each group
        foreach (collect($students)->take(50) as $si => $student) {
            $group = $allGroups->firstWhere('id', $student->group_id);
            if (!$group) continue;
            
            $groupModules = $allModules->where('filiere_id', $group->filiere_id)->where('year', $group->level)->values();

            foreach ($groupModules as $mi => $module) {
                $cc1  = round(8 + ($si + $mi) % 8 + (($si * $mi + 1) % 4) * 0.5, 2);
                $cc2  = round(9 + ($si * 2 + $mi) % 7 + ($mi % 3) * 0.25, 2);
                $exam = round(10 + ($si + $mi * 2) % 6 + ($si % 5) * 0.5, 2);

                Grade::firstOrCreate(['student_id' => $student->id, 'module_id' => $module->id], [
                    'cc1'         => $cc1,
                    'cc2'         => $cc2,
                    'exam'        => $exam,
                    'final_grade' => GradeCalculator::final((float)$cc1, (float)$cc2, (float)$exam),
                ]);

                if (($si + $mi) % 5 === 0) {
                    Absence::firstOrCreate([
                        'student_id' => $student->id,
                        'module_id'  => $module->id,
                        'date'       => now()->subDays($si + $mi)->toDateString(),
                    ], ['session_type' => $mi % 2 === 0 ? 'cours' : 'td']);
                }
            }
        }

        // ─── AI ASSISTANT DATA FOR EVERY MODULE ───────────────────────────────
        $courseVideoUrl = fn ($moduleName) => 'https://www.youtube.com/results?search_query=' . rawurlencode('cours complet ' . $moduleName . ' francais universite');
        $practiceVideoUrl = fn ($moduleName) => 'https://www.youtube.com/results?search_query=' . rawurlencode('TD exercices corriges ' . $moduleName . ' francais');
        $lessonLogCounters = [];

        foreach ($allModules as $i => $module) {
            $profId = $module->professors()->first()?->id ?? $professors[0]->id;
            $lessonLogCounters[$profId] = ($lessonLogCounters[$profId] ?? 0) + 1;
            $lessonIndex = $lessonLogCounters[$profId] - 1;
            $lessonDate = now()->subDays($lessonIndex < 4 ? 1 : 5)->toDateString();
            $lessonSlot = $slots[$lessonIndex % count($slots)];
            $lessonObjective = match ($lessonIndex % 4) {
                0 => 'Introduction aux concepts de base et cadrage des objectifs du module.',
                1 => 'Applications dirigees et resolution d exercices progressifs.',
                2 => 'Etude de cas et mise en pratique des notions principales.',
                default => 'Synthese, correction et preparation du travail a rendre.',
            };
            $lessonSummary = $lessonIndex % 3 !== 1
                ? "Resume genere par IA : la seance de {$module->name} a couvert les points essentiels, les exemples traites et les consignes de travail pour la prochaine rencontre."
                : null;

            // Announcements
            Announcement::firstOrCreate([
                'module_id' => $module->id,
                'title'     => 'Bienvenue au module ' . $module->name,
            ], [
                'professor_id' => $profId,
                'content'      => 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.',
            ]);

            // Course Materials
            CourseMaterial::firstOrCreate([
                'module_id' => $module->id,
                'title'     => 'Support de Cours - Chapitre 1',
            ], [
                'professor_id' => $profId,
                'file_path'    => 'materials/sample-cours.pdf',
                'type'         => 'cours',
            ]);
            CourseMaterial::firstOrCreate([
                'module_id' => $module->id,
                'title'     => 'TD 1 - Exercices',
            ], [
                'professor_id' => $profId,
                'file_path'    => 'materials/sample-td.pdf',
                'type'         => 'td',
            ]);

            // Video Lessons: one real course search and one TD/exercises search per module
            VideoLesson::firstOrCreate([
                'module_id'  => $module->id,
                'title'      => 'Cours vidéo - ' . $module->name,
            ], [
                'professor_id' => $profId,
                'description'  => 'Cours complet lié au module ' . $module->name . '.',
                'video_path'   => $courseVideoUrl($module->name),
            ]);

            VideoLesson::firstOrCreate([
                'module_id'  => $module->id,
                'title'      => 'TD vidéo / Exercices - ' . $module->name,
            ], [
                'professor_id' => $profId,
                'description'  => 'Exercices corrigés et applications liés au module ' . $module->name . '.',
                'video_path'   => $practiceVideoUrl($module->name),
            ]);

            // Live Stream (1 per module)
            LiveStream::firstOrCreate([
                'module_id' => $module->id,
                'title'     => 'Session Live : ' . $module->name,
            ], [
                'professor_id' => $profId,
                'description'  => 'Rejoignez-nous en direct pour poser vos questions.',
                'stream_url'   => $courseVideoUrl($module->name),
                'is_live'      => ($i % 10 === 0), // 10% are currently live
                'started_at'   => now()->subHours(1),
            ]);

            // Lesson Logs
            LessonLog::firstOrCreate([
                'professor_id' => $profId,
                'module_id'    => $module->id,
                'date'         => $lessonDate,
            ], [
                'start_time'   => $lessonSlot[0],
                'end_time'     => $lessonSlot[1],
                'objective'    => $lessonObjective,
                'session_type' => 'cours',
                'ai_summary'   => $lessonSummary,
            ]);

            // Attendance Session
            AttendanceSession::firstOrCreate([
                'module_id'    => $module->id,
                'professor_id' => $profId,
                'date'         => $lessonDate,
            ], [
                'start_time' => $lessonSlot[0],
                'end_time'   => $lessonSlot[1],
            ]);
        }

        // ─── COMMENTS ─────────────────────────────────────────────────────────
        // Let's just put a few comments randomly
        foreach (collect($students)->take(20) as $si => $student) {
            $group = $allGroups->firstWhere('id', $student->group_id);
            if (!$group) continue;
            $module = $allModules->where('filiere_id', $group->filiere_id)->where('year', $group->level)->first();
            if ($module) {
                Comment::firstOrCreate([
                    'module_id' => $module->id,
                    'user_id'   => $student->user_id,
                ], [
                    'content' => 'Merci pour ce cours très clair !',
                ]);
            }
        }
    }
}
