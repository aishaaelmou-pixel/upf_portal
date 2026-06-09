<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Filiere;
use App\Models\Year;
use App\Models\Semester;
use App\Models\Module;

class AcademicStructureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset tables to avoid duplicate entries
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        \App\Models\Module::truncate();
        \App\Models\Semester::truncate();
        \App\Models\Year::truncate();
        \App\Models\Filiere::truncate();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();
                $filieres = [
            ['name' => 'Génie Informatique', 'code' => 'GI', 'description' => 'Informatics engineering', 'duration_years' => 5],
            ['name' => 'Systèmes Embarqués', 'code' => 'SE', 'description' => 'Embedded systems', 'duration_years' => 5],
            ['name' => 'Business', 'code' => 'BUS', 'description' => 'Business studies', 'duration_years' => 5],
            ['name' => 'Architecture', 'code' => 'AR', 'description' => 'Architecture studies', 'duration_years' => 6],
            ['name' => 'Dentaire', 'code' => 'DA', 'description' => 'Dental studies', 'duration_years' => 6],
            ['name' => 'Génie Civil', 'code' => 'GC', 'description' => 'Civil engineering', 'duration_years' => 5],
        ];

        // Detailed module mapping per filiere, year and semester (1 = S1, 2 = S2)
        $modulesMapping = [
            // Génie Informatique – 5 ans
            'GI' => [
                // Year 1
                1 => [
                    1 => ['Algorithmique 1', 'Programmation C', 'Mathématiques 1', 'Architecture des ordinateurs', 'Anglais technique', 'Communication'],
                    2 => ['Algorithmique 2', 'Structures de données', 'Mathématiques 2', 'Systèmes d\'exploitation', 'Base de données', 'Python'],
                ],
                // Year 2
                2 => [
                    1 => ['Java', 'UML', 'Réseaux informatiques', 'Développement Web', 'Linux', 'Probabilités'],
                    2 => ['Génie logiciel', 'PHP/Laravel', 'Administration réseau', 'Sécurité informatique', 'Mobile Development', 'SQL Avancé'],
                ],
                // Year 3
                3 => [
                    1 => ['Intelligence artificielle', 'Cloud Computing', 'Full Stack', 'Data Mining', 'API REST', 'UI/UX'],
                    2 => ['Machine Learning', 'Big Data', 'Docker & DevOps', 'Cybersécurité', 'Projet informatique', 'IoT'],
                ],
                // Year 4
                4 => [
                    1 => ['Deep Learning', 'Blockchain', 'Systèmes distribués', 'Microservices', 'Data Science', 'Gestion de projet'],
                    2 => ['Architecture logicielle', 'CI/CD', 'Kubernetes', 'Business Intelligence', 'Entrepreneuriat', 'Projet avancé'],
                ],
                // Year 5
                5 => [
                    1 => ['Stage professionnel', 'PFE', 'Innovation digitale', 'Audit informatique', 'Technologies émergentes'],
                    2 => ['Mémoire', 'Soutenance', 'Projet final IA', 'Management IT', 'Veille technologique'],
                ],
            ],
            // Systèmes Embarqués – 5 ans
            'SE' => [
                1 => [
                    1 => ['Algorithmique', 'Programmation C', 'Mathématiques', 'Physique', 'Électronique'],
                    2 => ['C avancé', 'Systèmes numériques', 'Microprocesseurs', 'Signaux', 'Linux'],
                ],
                2 => [
                    1 => ['Microcontrôleurs', 'Électronique numérique', 'C++', 'Temps réel', 'Réseaux'],
                    2 => ['Arduino', 'FPGA', 'Raspberry Pi', 'Capteurs', 'Actionneurs'],
                ],
                3 => [
                    1 => ['Robotique', 'IoT', 'Linux embarqué', 'Automobile embarquée', 'Sécurité embarquée'],
                    2 => ['AI embarquée', 'Communication sans fil', 'Edge Computing', 'Vision embarquée', 'Projet'],
                ],
                4 => [
                    1 => ['Smart Systems', 'Drone Systems', 'Deep Embedded', 'Cybersécurité', 'Cloud IoT'],
                    2 => ['Temps réel avancé', 'ARM Architecture', 'Protocoles IoT', 'Projet industriel', 'Stage'],
                ],
                5 => [
                    1 => ['PFE', 'Innovation embarquée', 'Véhicules intelligents', 'Industrie 4.0'],
                    2 => ['Soutenance', 'Projet IA embarquée', 'Smart Robotics', 'Management industriel'],
                ],
            ],
            // Business – 5 ans
            'BUS' => [
                1 => [
                    1 => ['Économie', 'Comptabilité', 'Marketing', 'Communication'],
                    2 => ['Finance', 'Management', 'Statistiques', 'Mathématiques financières'],
                ],
                2 => [
                    1 => ['Ressources humaines', 'Commerce international', 'Fiscalité', 'E-commerce'],
                    2 => ['Business Intelligence', 'Gestion projet', 'Analyse financière', 'Droit des affaires'],
                ],
                3 => [
                    1 => ['Leadership', 'Supply Chain', 'Digital Marketing', 'Innovation'],
                    2 => ['Entrepreneuriat', 'Startup Management', 'CRM', 'Business Analytics'],
                ],
                4 => [
                    1 => ['Management stratégique', 'Intelligence économique', 'Audit', 'Gestion risques'],
                    2 => ['Data Business', 'Finance avancée', 'Transformation digitale', 'Stage'],
                ],
                5 => [
                    1 => ['Projet Business', 'PFE', 'Consulting', 'Management international'],
                    2 => ['Soutenance', 'Stage professionnel', 'Innovation Business', 'Leadership avancé'],
                ],
            ],
            // Architecture – 6 ans
            'AR' => [
                1 => [
                    1 => ['Dessin architectural', 'Géométrie', 'Arts plastiques', 'Histoire architecture'],
                    2 => ['Perspective', 'Design intérieur', 'Matériaux construction', 'DAO'],
                ],
                2 => [
                    1 => ['Urbanisme', 'Architecture résidentielle', 'Structures', 'Paysagisme'],
                    2 => ['BIM', 'Architecture commerciale', 'Modélisation 3D', 'Construction durable'],
                ],
                3 => [
                    1 => ['Smart Cities', 'Patrimoine architectural', 'VR Architecture', 'Design urbain'],
                    2 => ['Architecture avancée', 'Gestion projet', 'Architecture écologique', 'Stage'],
                ],
                4 => [
                    1 => ['Urbanisme avancé', 'BIM avancé', 'Architecture moderne', 'Structures complexes'],
                    2 => ['Architecture hospitalière', 'Architecture intelligente', 'Projet urbain', 'Stage'],
                ],
                5 => [
                    1 => ['Projet architectural', 'Cabinet architecture', 'Innovation design', 'Smart Building'],
                    2 => ['Projet urbain avancé', 'Management architecture', 'Stage professionnel', 'Pré-PFE'],
                ],
                6 => [
                    1 => ['PFE', 'Mémoire', 'Recherche architecture', 'Architecture internationale'],
                    2 => ['Soutenance', 'Projet final', 'Entrepreneuriat architecture', 'Urbanisme durable'],
                ],
            ],
            // Dentaire – 6 ans
            'DA' => [
                1 => [
                    1 => ['Anatomie', 'Biologie', 'Chimie', 'Histologie'],
                    2 => ['Physiologie', 'Biochimie', 'Microbiologie', 'Santé publique'],
                ],
                2 => [
                    1 => ['Pharmacologie', 'Radiologie', 'Pathologie', 'Matériaux dentaires'],
                    2 => ['Dentisterie conservatrice', 'Endodontie', 'Chirurgie buccale', 'Prothèse'],
                ],
                3 => [
                    1 => ['Orthodontie', 'Implantologie', 'Pédodontie', 'Parodontologie'],
                    2 => ['Clinique dentaire', 'Esthétique dentaire', 'Stage clinique', 'Cas médicaux'],
                ],
                4 => [
                    1 => ['Chirurgie avancée', 'Diagnostic', 'Imagerie dentaire', 'Santé bucco-dentaire'],
                    2 => ['Stage hospitalier', 'Orthodontie avancée', 'Implantologie avancée', 'Recherche'],
                ],
                5 => [
                    1 => ['Clinique avancée', 'Cas complexes', 'Gestion cabinet', 'PFE'],
                    2 => ['Internat', 'Stage professionnel', 'Projet médical', 'Soutenance'],
                ],
                6 => [
                    1 => ['Recherche médicale', 'Cas cliniques avancés', 'Chirurgie spécialisée', 'Innovation médicale'],
                    2 => ['Soutenance finale', 'Projet final', 'Gestion clinique', 'Éthique médicale'],
                ],
            ],
            // Génie Civil – 5 ans
            'GC' => [
                1 => [
                    1 => ['Mathématiques', 'Physique', 'Dessin technique', 'Chimie', 'Informatique', 'Communication'],
                    2 => ['Résistance des matériaux', 'Topographie', 'Mécanique', 'Géologie', 'DAO/CAO', 'Anglais technique'],
                ],
                2 => [
                    1 => ['Béton armé', 'Hydraulique', 'Construction métallique', 'Géotechnique', 'Matériaux de construction'],
                    2 => ['Mécanique des sols', 'Structures', 'Routes', 'Assainissement', 'Urbanisme'],
                ],
                3 => [
                    1 => ['Ponts', 'Barrages', 'Calcul des structures', 'BIM', 'Génie parasismique'],
                    2 => ['Transport', 'Gestion de chantier', 'Construction durable', 'VRD', 'Projet génie civil'],
                ],
                4 => [
                    1 => ['Structures avancées', 'Management de projet', 'Architecture technique', 'Estimation des coûts', 'Hydrologie'],
                    2 => ['BIM avancé', 'Sécurité chantier', 'Génie environnemental', 'Ouvrages spéciaux', 'Stage'],
                ],
                5 => [
                    1 => ['PFE', 'Stage professionnel', 'Smart Construction', 'Audit bâtiment'],
                    2 => ['Soutenance', 'Expertise bâtiment', 'Management BTP', 'Innovation construction'],
                ],
            ],
        ];

        foreach ($filieres as $filiereData) {
            $filiere = Filiere::create([
                'name' => $filiereData['name'],
                'code' => $filiereData['code'],
                'description' => $filiereData['description']
            ]);
            // Create years and semesters, then modules
            for ($y = 1; $y <= $filiereData['duration_years']; $y++) {
                $year = Year::create([
                    'filiere_id' => $filiere->id,
                    'year_number' => $y,
                ]);
                foreach (['S1', 'S2'] as $sem) {
                    $semester = Semester::create([
                        'year_id' => $year->id,
                        'semester_number' => ($sem === 'S1' ? 1 : 2),
                    ]);
                    $semNum = ($sem === 'S1' ? 1 : 2);
                    $moduleNames = $modulesMapping[$filiereData['code']][$y][$semNum] ?? [];
                    foreach ($moduleNames as $idx => $moduleName) {
                        Module::create([
                            'filiere_id' => $filiere->id,
                            'year' => $y,
                            'semester' => $semNum,
                            'name' => $moduleName,
                        ]);
                    }
                }
            }
        }
    }
}
