<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ $material->title }}</title>
    <style>
        @page {
            margin: 50px 45px;
        }
        body {
            font-family: 'Helvetica Neue', 'Helvetica', 'Arial', sans-serif;
            color: #1e293b;
            line-height: 1.5;
            font-size: 15px;
        }
        
        /* Header styling */
        .pdf-header {
            border-bottom: 2px solid #1e3a8a;
            padding-bottom: 12px;
            margin-bottom: 25px;
        }
        .school-name {
            font-size: 16px;
            font-weight: bold;
            color: #1e3a8a;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .department-name {
            font-size: 11px;
            color: #64748b;
            text-transform: uppercase;
            margin-top: 2px;
        }
        .doc-meta-table {
            width: 100%;
            margin-top: 15px;
            border-collapse: collapse;
        }
        .doc-meta-table td {
            font-size: 12.5px;
            color: #475569;
            padding: 2px 0;
            vertical-align: top;
        }
        
        /* Document Title Header */
        .doc-title-box {
            background-color: #f1f5f9;
            border-left: 5px solid #2563eb;
            padding: 15px;
            margin-bottom: 25px;
            border-radius: 0 4px 4px 0;
        }
        .doc-title {
            font-size: 23px;
            font-weight: bold;
            color: #1e3a8a;
            margin: 0 0 5px 0;
            text-transform: capitalize;
        }
        .doc-subtitle {
            font-size: 13.5px;
            color: #475569;
            margin: 0;
        }

        /* Section Headings */
        h2 {
            font-size: 16px;
            color: #1e3a8a;
            border-bottom: 1px solid #cbd5e1;
            padding-bottom: 5px;
            margin-top: 25px;
            margin-bottom: 12px;
            text-transform: uppercase;
        }
        h3 {
            font-size: 14px;
            color: #0f172a;
            margin-top: 15px;
            margin-bottom: 8px;
        }

        /* Content spacing */
        p {
            margin-top: 0;
            margin-bottom: 10px;
            text-align: justify;
        }
        ul, ol {
            margin-top: 0;
            margin-bottom: 15px;
            padding-left: 20px;
        }
        li {
            margin-bottom: 6px;
        }

        /* Highlight Boxes */
        .info-box {
            background-color: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 6px;
            padding: 12px;
            margin-bottom: 20px;
        }
        .info-box-title {
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 5px;
        }

        /* Exercise Boxes */
        .exercise-card {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 12px 15px;
            margin-bottom: 18px;
            page-break-inside: avoid;
        }
        .exercise-num {
            font-weight: bold;
            color: #2563eb;
            font-size: 13.5px;
            margin-bottom: 8px;
            text-transform: uppercase;
            border-bottom: 1px dashed #cbd5e1;
            padding-bottom: 4px;
        }

        /* Code snippets */
        pre {
            background-color: #1e293b;
            color: #f8fafc;
            font-family: 'Courier New', Courier, monospace;
            font-size: 12.5px;
            padding: 12px;
            border-radius: 5px;
            margin: 10px 0 15px 0;
            white-space: pre-wrap;
            word-break: break-all;
        }
        
        /* Exam Banner */
        .exam-banner {
            border: 2px solid #dc2626;
            background-color: #fef2f2;
            color: #991b1b;
            padding: 12px;
            text-align: center;
            font-weight: bold;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        /* Footer styling */
        .pdf-footer {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            border-top: 1px solid #e2e8f0;
            padding-top: 8px;
            text-align: center;
            font-size: 10px;
            color: #64748b;
        }
    </style>
</head>
<body>

    @php
        $titleLower = strtolower($material->title);
        $moduleName = $material->module->name ?? '';
        $moduleLower = strtolower($moduleName);
        $filiereCode = strtoupper($material->module->filiere->code ?? 'GEN');
        $filiereName = $material->module->filiere->name ?? 'Matières Générales';
        $year = $material->module->year ?? 1;

        // Map filiere code to category keys
        $category = 'generic';
        if ($filiereCode === 'GI' || $filiereCode === 'SE' || Str::contains($moduleLower, ['algo', 'c', 'programmation', 'ordinateurs', 'informatique'])) {
            $category = 'gi';
        } elseif ($filiereCode === 'BUS' || Str::contains($moduleLower, ['comptabilité', 'économie', 'marketing', 'commerce', 'business', 'gestion'])) {
            $category = 'business';
        } elseif ($filiereCode === 'AR' || Str::contains($moduleLower, ['dessin architectural', 'architecture', 'urbanisme'])) {
            $category = 'architecture';
        } elseif ($filiereCode === 'DA' || Str::contains($moduleLower, ['dentaire', 'anatomie', 'biologie', 'odontologie', 'histologie'])) {
            $category = 'dentaire';
        } elseif ($filiereCode === 'GC' || Str::contains($moduleLower, ['civil', 'béton', 'rdm', 'sols', 'topographie'])) {
            $category = 'genie_civil';
        }

        // Identify document type (TD, TP, Examen, Cours)
        $docType = 'cours';
        if (Str::contains($titleLower, ['td', 'travaux dirigés', 'exercice', 'fiche d\'exercice', 'exercices'])) {
            $docType = 'td';
        } elseif (Str::contains($titleLower, ['tp', 'travaux pratiques', 'atelier', 'lab', 'projet'])) {
            $docType = 'tp';
        } elseif (Str::contains($titleLower, ['exam', 'contrôle', 'test', 'quiz', 'qcm', 'évaluation'])) {
            $docType = 'exam';
        }

        // Database of curriculum data per major (Filiere)
        $curriculum = [
            'gi' => [
                'cours' => [
                    'intro' => 'Ce support pédagogique aborde les aspects de programmation de bas niveau, d\'algorithmique avancée et d\'architecture système pour l\'ingénierie informatique et embarquée au niveau Année ' . $year . '.',
                    'sec1_title' => '1. Principes et Modélisation Numérique',
                    'sec1_content' => 'L\'informatique et les systèmes embarqués requièrent une modélisation fine du flux de données et du contrôle matériel. À ce niveau (Année ' . $year . '), nous étudions l\'optimisation de la complexité temporelle et la gestion fine de l\'allocation dynamique de mémoire, fondamentales pour le fonctionnement d\'applications robustes.',
                    'sec2_title' => '2. Structures & Gestion Système',
                    'sec2_content' => '• Optimisation Algorithmique : Application de la notation Grand O pour quantifier l\'utilisation CPU.
• Allocation Mémoire : Utilisation systématique de la pile pour les variables d\'appel rapide et du tas pour les structures dynamiques persistantes.
• Intégration Matérielle : Gestion des interruptions, timers et entrées/sorties via des registres d\'adresse.',
                    'sec3_title' => '3. Exemple de Code (Programmation / Algorithmique)',
                    'sec3_content' => "void process_signal(int *input_stream, int size) {\n    int *buffer = (int*) malloc(size * sizeof(int));\n    if (buffer == NULL) return;\n    for(int i = 0; i < size; i++) {\n        buffer[i] = input_stream[i] * 2; // Filtrage élémentaire\n    }\n    free(buffer);\n}",
                    'conclusion' => 'Ce chapitre pose les jalons requis pour aborder le développement d\'applications critiques nécessitant une performance maîtrisée.'
                ],
                'td' => [
                    'intro' => 'Fiche de travaux dirigés (TD) - Exercices d\'application théorique - Année ' . $year . '.',
                    'ex1_title' => 'Exercice 1 : Analyse Algorithmique',
                    'ex1_body' => 'Calculez la complexité temporelle théorique dans le pire des cas d\'une fonction appliquant un double parcours d\'arbre pour le module ' . $moduleName . '. Justifiez la pertinence d\'une alternative itérative.',
                    'ex2_title' => 'Exercice 2 : Gestion dynamique de structure',
                    'ex2_body' => 'Rédigez en langage C ou en pseudo-code une structure de données dynamique adaptée au thème "' . $material->title . '". Implémentez la fonction de création et celle de libération des ressources.',
                    'ex3_title' => 'Exercice 3 : Résolution d\'interblocage',
                    'ex3_body' => 'Soit un système de threads concurrents se partageant des ressources communes. Identifiez le cas de deadlock potentiel et proposez une synchronisation basée sur les sémaphores.'
                ],
                'tp' => [
                    'intro' => 'Fiche de travaux pratiques (TP) - Manipulations concrètes et programmation - Année ' . $year . '.',
                    'ex1_title' => 'Partie 1 : Configuration et Build',
                    'ex1_body' => 'Configurez votre espace de travail. Rédigez un fichier de compilation automatique (Makefile ou script shell) pour automatiser le build du module ' . $moduleName . '.',
                    'ex2_title' => 'Partie 2 : Implémentation du cœur logique',
                    'ex2_body' => 'Implémentez l\'algorithme central décrit dans le document de cours "' . $material->title . '". Veillez à inclure des commentaires détaillés expliquant la logique du flux.',
                    'ex3_title' => 'Partie 3 : Détection de fuites de ressources',
                    'ex3_body' => 'Exécutez votre programme à l\'aide d\'un analyseur de ressources (type Valgrind). Rédigez un compte-rendu présentant le rapport d\'exécution et démontrant l\'absence de fuites.'
                ],
                'exam' => [
                    'duration' => '2h00',
                    'coef' => 'Coefficient : 3',
                    'instructions' => [
                        'Calculatrices et tous documents interdits.',
                        'Une syntaxe correcte et structurée est exigée.',
                        'Le barème prend en compte la gestion optimale des structures de données.'
                    ],
                    'parts' => [
                        [
                            'title' => 'Partie A : Restitution de Connaissances (8 points)',
                            'questions' => [
                                'Expliquez la différence entre la compilation et l\'interprétation de code.',
                                'Définissez formellement le rôle d\'une table des pages dans la gestion de la mémoire virtuelle.',
                                'Qu\'est-ce que l\'exclusion mutuelle et pourquoi est-elle nécessaire dans un système multi-threadé ?'
                            ]
                        ],
                        [
                            'title' => 'Partie B : Épreuve Pratique de Conception (12 points)',
                            'questions' => [
                                'Concevez l\'architecture globale d\'un système logiciel modulaire répondant au cas d\'étude : "' . $material->title . '".',
                                'Implémentez la fonction principale en pseudo-code ou langage C.',
                                'Calculez sa complexité temporelle et proposez une amélioration d\'une complexité inférieure.'
                            ]
                        ]
                    ]
                ]
            ],
            'business' => [
                'cours' => [
                    'intro' => 'Ce support de cours présente les cadres conceptuels, financiers et stratégiques nécessaires aux futurs managers et dirigeants d\'entreprises au niveau Année ' . $year . '.',
                    'sec1_title' => '1. Analyse Macro-Stratégique et Rentabilité',
                    'sec1_content' => 'La performance d\'une organisation repose sur l\'adéquation de son modèle d\'affaires avec les dynamiques de son marché. À ce niveau (Année ' . $year . '), nous explorons les techniques d\'analyse concurrentielle (SWOT, 5 forces de Porter) et les bases de la comptabilité décisionnelle permettant de maximiser les marges opérationnelles.',
                    'sec2_title' => '2. Pilotage Opérationnel',
                    'sec2_content' => '• Comptabilité de Gestion : Détermination du coût de revient et affectation des charges directes et indirectes.
• Stratégie Marketing : Ciblage, positionnement de produit, et implémentation du mix marketing opérationnel.
• Gestion des RH : Alignement des compétences sur la stratégie commerciale globale de l\'entreprise.',
                    'sec3_title' => '3. Formule de Pilotage Budgétaire',
                    'sec3_content' => "Calcul du Point Mort (en jours de vente) :\n\n  Point Mort = (Seuil de Rentabilité / Chiffre d'Affaires Annuel) * 360 jours\n\nCe calcul indique le jour précis de l'année à partir duquel l'entreprise commence à générer du bénéfice net.",
                    'conclusion' => 'L\'analyse rigoureuse des indicateurs de performance financiers est indispensable pour valider la pérennité de toute décision commerciale.'
                ],
                'td' => [
                    'intro' => 'Fiche de TD - Analyse de cas d\'affaires et calculs financiers - Année ' . $year . '.',
                    'ex1_title' => 'Exercice 1 : SWOT d\'Entreprise',
                    'ex1_body' => 'Soit une entreprise du secteur confrontée à la problématique "' . $material->title . '". Établissez sa matrice SWOT. Formulez les axes d\'action stratégiques prioritaires.',
                    'ex2_title' => 'Exercice 2 : Calcul de Coût de Revient',
                    'ex2_body' => 'À partir du tableau des charges directes et indirectes fourni pour le module ' . $moduleName . ', déterminez le coût de revient d\'une unité de service et la marge sur coût variable correspondante.',
                    'ex3_title' => 'Exercice 3 : Évaluation de Projet d\'Investissement',
                    'ex3_body' => 'Calculez la Valeur Actuelle Nette (VAN) et le Taux de Rentabilité Interne (TRI) du projet décrit dans la fiche technique. Le projet est-il financièrement viable ?'
                ],
                'tp' => [
                    'intro' => 'Fiche de TP - Élaboration de livrables opérationnels et simulations de gestion - Année ' . $year . '.',
                    'ex1_title' => 'Partie 1 : Bilan Prévisionnel',
                    'ex1_body' => 'Construisez le budget prévisionnel d\'exploitation pour le lancement d\'une gamme liée au thème "' . $material->title . '". Déterminez le besoin en fonds de roulement (BFR).',
                    'ex2_title' => 'Partie 2 : Campagne Marketing Mix',
                    'ex2_body' => 'Rédigez la politique de Produit, Prix, Distribution et Communication (les 4P) adaptée au marché cible identifié dans le cadre du cours ' . $moduleName . '.',
                    'ex3_title' => 'Partie 3 : Rédaction d\'un Executive Summary',
                    'ex3_body' => 'Rédigez une synthèse de deux pages destinée aux investisseurs résumant la viabilité économique, le plan de financement initial et les risques majeurs identifiés.'
                ],
                'exam' => [
                    'duration' => '1h30',
                    'coef' => 'Coefficient : 2',
                    'instructions' => [
                        'Calculatrices financières non programmables autorisées.',
                        'Soignez le style d\'écriture commerciale et managériale.',
                        'Le barème prend en compte la logique de l\'argumentation stratégique.'
                    ],
                    'parts' => [
                        [
                            'title' => 'Partie A : Questions Théoriques (8 points)',
                            'questions' => [
                                'Expliquez la différence entre la comptabilité générale (financière) et la comptabilité analytique (de gestion).',
                                'Définissez la notion de Marge sur Coût Variable. Quel est son intérêt pour le décideur ?',
                                'Qu\'est-ce que la culture d\'entreprise et comment influence-t-elle la gestion du changement ?'
                            ]
                        ],
                        [
                            'title' => 'Partie B : Analyse de Cas Pratique (12 points)',
                            'questions' => [
                                'Analysez le bilan d\'exploitation et le compte de résultat synthétique de la société présentée dans "' . $material->title . '".',
                                'Proposez un plan de restructuration pour réduire les coûts fixes sans nuire à la qualité du produit.',
                                'Calculez le nouveau seuil de rentabilité après application de vos recommandations.'
                            ]
                        ]
                    ]
                ]
            ],
            'architecture' => [
                'cours' => [
                    'intro' => 'Ce support théorique étudie les théories de composition spatiale, la physique du bâtiment et la matérialité constructive pour l\'architecture au niveau Année ' . $year . '.',
                    'sec1_title' => '1. Composition Spatiale et Volume',
                    'sec1_content' => 'L\'espace architectural est défini par la relation entre volumes, proportions, ombre et lumière. En Année ' . $year . ', l\'étudiant aborde l\'analyse fonctionnelle des espaces habités ainsi que l\'insertion contextuelle d\'un bâtiment dans son site topographique et paysager.',
                    'sec2_title' => '2. Structure et Stabilité du Bâtiment',
                    'sec2_content' => '• Descente de Charges : Compréhension de la transmission des forces des dalles aux poteaux, poutres, et enfin aux fondations.
• Matériaux de Construction : Caractéristiques physiques du béton armé, du bois de construction, de l\'acier et des parois isolantes.
• Confort Thermique & Environnement : Principes bioclimatiques d\'orientation, ventilation naturelle et isolation.',
                    'sec3_title' => '3. Conventions de Dessin Technique',
                    'sec3_content' => "Tableau d'échelles de référence pour le projet d'architecture :\n- 1/500 : Plan de masse (Implantation générale)\n- 1/100 : Plans de niveaux, coupes longitudinales et transversales\n- 1/50  : Plans de distribution et détails de second œuvre\n- 1/20  : Coupe technique de mur (Détail de façade)",
                    'conclusion' => 'La clarté structurelle et l\'harmonie spatiale constituent les bases d\'une architecture durable et centrée sur l\'humain.'
                ],
                'td' => [
                    'intro' => 'Fiche de TD - Exercices d\'analyse graphique et d\'évaluation constructive - Année ' . $year . '.',
                    'ex1_title' => 'Exercice 1 : Analyse Topographique',
                    'ex1_body' => 'À partir des courbes de niveau fournies pour le module ' . $moduleName . ', dessinez la coupe topographique du terrain et calculez la pente moyenne sur l\'axe d\'implantation du projet.',
                    'ex2_title' => 'Exercice 2 : Organigramme Fonctionnel',
                    'ex2_body' => 'Tracez l\'organigramme logique des relations spatiales pour le programme architectural décrit dans "' . $material->title . '". Distinguez les flux publics, privés et techniques.',
                    'ex3_title' => 'Exercice 3 : Dimensionnement structurel de base',
                    'ex3_body' => 'Calculez la section minimale d\'un poteau en béton armé reprenant une charge axiale centrée cumulée. Utilisez la contrainte de compression admissible spécifiée dans le document.'
                ],
                'tp' => [
                    'intro' => 'Fiche de TP - Ateliers de modélisation et de dessin de détail - Année ' . $year . '.',
                    'ex1_title' => 'Partie 1 : Dessin de Plan au 1/100',
                    'ex1_body' => 'Esquissez au crayon fin le plan général du projet décrit dans la thématique "' . $material->title . '". Respectez les épaisseurs de trait conventionnelles (murs coupés vs. vus).',
                    'ex2_title' => 'Partie 2 : Coupe technique de Façade',
                    'ex2_body' => 'Réalisez la coupe de principe au 1/20ème sur le mur extérieur. Représentez la fondation, la dalle, le mur porteur, l\'isolant extérieur, et la liaison avec la toiture.',
                    'ex3_title' => 'Partie 3 : Maquette d\'étude ou volume 3D',
                    'ex3_body' => 'Modélisez en volume simple ou réalisez une maquette d\'étude au 1/200ème illustrant les jeux de volumes et l\'intégration paysagère décrits dans le cours ' . $moduleName . '.'
                ],
                'exam' => [
                    'duration' => '3h00',
                    'coef' => 'Coefficient : 4',
                    'instructions' => [
                        'Matériel de dessin obligatoire (tés, équerres, stylos techniques).',
                        'Le respect strict de l\'échelle graphique est éliminatoire.',
                        'La note prend en compte l\'expressivité et la propreté graphique.'
                    ],
                    'parts' => [
                        [
                            'title' => 'Partie A : Théorie de l\'Architecture (6 points)',
                            'questions' => [
                                'Expliquez les principes fondamentaux de la perspective conique et de la perspective axonométrique.',
                                'Décrivez les cinq points de l\'architecture moderne formulés par Le Corbusier.',
                                'Qu\'est-ce que l\'architecture bioclimatique et comment se traduit-elle dans l\'implantation d\'un bâtiment ?'
                            ]
                        ],
                        [
                            'title' => 'Partie B : Épreuve de Projet architectural (14 points)',
                            'questions' => [
                                'Concevez une petite structure d\'exposition d\'art contemporain répondant au programme de "' . $material->title . '".',
                                'Dessinez le plan général et la coupe transversale significative à l\'échelle 1/50.',
                                'Rédigez une note d\'intention constructive de 200 mots décrivant les matériaux choisis et leur justification écologique.'
                            ]
                        ]
                    ]
                ]
            ],
            'dentaire' => [
                'cours' => [
                    'intro' => 'Ce support pédagogique aborde les aspects de biologie cellulaire, d\'anatomie cranio-faciale et de bio-matériaux pour la chirurgie dentaire et l\'odontologie en Année ' . $year . '.',
                    'sec1_title' => '1. Morphologie et Histologie Dentaire',
                    'sec1_content' => 'L\'appareil manducateur se compose d\'éléments minéralisés et de tissus parodontaux de soutien. À ce niveau (Année ' . $year . '), nous étudions l\'organisation structurelle de l\'émail (prismes d\'hydroxyapatite) et de la dentine, ainsi que la configuration nerveuse et vasculaire logée dans la pulpe dentaire.',
                    'sec2_title' => '2. Tissus de Soutien (Parodonte)',
                    'sec2_content' => '• Le cément : Tissu minéralisé recouvrant la racine dentaire.
• Le desmodonte (ligament alvéolo-dentaire) : Amortisseur hydraulique transmettant les forces occlusales.
• L\'os alvéolaire : Os logeant la dent, sujet à un remodelage permanent sous l\'action des contraintes masticatoires.',
                    'sec3_title' => '3. Nomenclature de Notation Dentaire',
                    'sec3_content' => "Système de notation de la Fédération Dentaire Internationale (FDI) :\n- Cadran 1 : Maxillaire supérieur droit (Dents 11 à 18)\n- Cadran 2 : Maxillaire supérieur gauche (Dents 21 à 28)\n- Cadran 3 : Mandibule inférieure gauche (Dents 31 à 38)\n- Cadran 4 : Mandibule inférieure droite (Dents 41 à 48)",
                    'conclusion' => 'Une connaissance précise de l\'anatomie des canaux radiculaires et de l\'histologie est indispensable pour réaliser des soins conservateurs et endodontiques performants.'
                ],
                'td' => [
                    'intro' => 'Fiche de TD - Exercices d\'application clinique et anatomique - Année ' . $year . '.',
                    'ex1_title' => 'Exercice 1 : Morphologie de la Molaire',
                    'ex1_body' => 'Décrivez de manière exhaustive la morphologie coronaire de la première molaire mandibulaire permanente en relation avec "' . $material->title . '". Indiquez la position des 5 cuspides.',
                    'ex2_title' => 'Exercice 2 : Pathologie parodontale',
                    'ex2_body' => 'Soit un patient présentant des signes d\'inflammation gingivale et de perte d\'attache osseuse décrits dans le module ' . $moduleName . '. Établissez le diagnostic différentiel entre gingivite et parodontite.',
                    'ex3_title' => 'Exercice 3 : Biocompatibilité des résines composites',
                    'ex3_body' => 'Analysez le comportement d\'étanchéité et les risques de retrait thermique des résines composites modernes utilisées dans le traitement des caries de classe I.'
                ],
                'tp' => [
                    'intro' => 'Fiche de TP - Ateliers cliniques sur simulateurs et morphologie - Année ' . $year . '.',
                    'ex1_title' => 'Partie 1 : Sculpture anatomique sur cire',
                    'ex1_body' => 'Réalisez la sculpture à l\'échelle 2:1 d\'une incisive centrale supérieure à l\'aide d\'un bloc de cire d\'abeille. Respectez les détails des crêtes marginales.',
                    'ex2_title' => 'Partie 2 : Préparation de cavité sur fantôme',
                    'ex2_body' => 'Sur le simulateur (fantôme), préparez une cavité de Black de classe II sur la dent 36 en respectant les marges de sécurité tissulaire décrites dans le support "' . $material->title . '".',
                    'ex3_title' => 'Partie 3 : Obturation et polissage',
                    'ex3_body' => 'Réalisez l\'obturation de la cavité préparée à l\'aide d\'un composite photo-polymérisable. Procédez au polissage pour éliminer les points de sur-occlusion.'
                ],
                'exam' => [
                    'duration' => '1h30',
                    'coef' => 'Coefficient : 3',
                    'instructions' => [
                        'Documents interdits. Rigueur scientifique exigée.',
                        'Les schémas anatomiques doivent être légendés avec précision.',
                        'Le barème prend en compte la connaissance de la terminologie clinique.'
                    ],
                    'parts' => [
                        [
                            'title' => 'Partie A : Questions de Cours (8 points)',
                            'questions' => [
                                'Expliquez le processus d\'amélogenèse et le rôle des améloblastes.',
                                'Définissez la parodontite agressive et citez ses principaux agents microbiens étiologiques.',
                                'Quelle est la différence clinique entre une pulpite réversible et une pulpite irréversible ?'
                            ]
                        ],
                        [
                            'title' => 'Partie B : Cas Clinique de Diagnostic (12 points)',
                            'questions' => [
                                'Un patient consulte pour une douleur localisée au niveau de la dent 46, exacerbée par le froid. Analysez le cas clinique présenté dans "' . $material->title . '".',
                                'Interprétez la radiographie rétro-alvéolaire et décrivez l\'étendue de la lésion carieuse.',
                                'Proposez le protocole clinique de traitement endodontique complet.'
                            ]
                        ]
                    ]
                ]
            ],
            'genie_civil' => [
                'cours' => [
                    'intro' => 'Ce support pédagogique aborde les notions fondamentales de mécanique des structures, de géotechnique et d\'hydraulique pour les ingénieurs de Génie Civil au niveau Année ' . $year . '.',
                    'sec1_title' => '1. Résistance des Matériaux et Dimensionnement',
                    'sec1_content' => 'Le calcul de structure vise à garantir la sécurité des personnes et la durabilité des ouvrages face aux actions gravitationnelles, sismiques ou thermiques. À ce niveau (Année ' . $year . '), nous étudions les états limites (ELU et ELS) et les sollicitations de flexion simple dans les structures en béton armé.',
                    'sec2_title' => '2. Mécanique des Sols et Fondations',
                    'sec2_content' => '• Capacité Portante : Calcul de la charge ultime supportée par un sol d\'assise cohérent ou pulvérulent.
• Fondations Superficielles : Dimensionnement des semelles sous poteau et calcul des tassements.
• Matériaux cimentaires : Formulations de béton de structure, rapport eau/ciment et cinétique d\'hydratation.',
                    'sec3_title' => '3. Formules Clés d\'Ingénierie Structurale',
                    'sec3_content' => "Condition de résistance en flexion simple (Eurocode 2) :\n\n  Moment résistant ultime (M_Rd) >= Moment sollicitant ultime (M_Ed)\n\nCalcul du moment quadratique d'une section rectangulaire (b x h) :\n  I_z = (b * h^3) / 12",
                    'conclusion' => 'La rigueur mathématique dans le calcul de descente de charges est le seul garant de la stabilité des infrastructures et des ouvrages d\'art.'
                ],
                'td' => [
                    'intro' => 'Fiche de TD - Calculs mécaniques de structures et essais géotechniques - Année ' . $year . '.',
                    'ex1_title' => 'Exercice 1 : Diagrammes NVM',
                    'ex1_body' => 'Soit une poutre de longueur L sur deux appuis simples supportant une force ponctuelle centrée F. Calculez les réactions d\'appuis et tracez les diagrammes de l\'effort tranchant V(x) et du moment fléchissant M(x) pour le module ' . $moduleName . '.',
                    'ex2_title' => 'Exercice 2 : Calcul de tassement de sol',
                    'ex2_body' => 'En utilisant la loi d\'œdomètre décrite dans le support "' . $material->title . '", calculez le tassement primaire d\'une couche d\'argile sous une surcharge de fondation de bâtiment.',
                    'ex3_title' => 'Exercice 3 : Ferraillage à l\'ELU',
                    'ex3_body' => 'Soit une poutre en béton armé soumise à un moment fléchissant ultime de service. Calculez la section d\'armatures longitudinales en acier nécessaire en appliquant les coefficients réglementaires.'
                ],
                'tp' => [
                    'intro' => 'Fiche de TP - Essais en laboratoire sur les matériaux et relevés topographiques - Année ' . $year . '.',
                    'ex1_title' => 'Partie 1 : Essai d\'affaissement au cône d\'Abrams',
                    'ex1_body' => 'Mesurez la maniabilité d\'un béton frais à l\'aide du cône d\'Abrams (slump test) conformément à la méthodologie décrite dans "' . $material->title . '". Classez le béton selon sa consistance (S1 à S5).',
                    'ex2_title' => 'Partie 2 : Essai de traction sur éprouvette d\'Acier',
                    'ex2_body' => 'Réalisez l\'essai de traction sur une barre d\'acier de structure. Relevez la courbe de déformation contrainte-allongement, déduisez-en la limite d\'élasticité Re et le module de Young E.',
                    'ex3_title' => 'Partie 3 : Cheminement topographique',
                    'ex3_body' => 'Réalisez un nivellement direct à l\'aide d\'un niveau optique pour calculer les altitudes de points de repère pour le cours ' . $moduleName . '.'
                ],
                'exam' => [
                    'duration' => '2h00',
                    'coef' => 'Coefficient : 3',
                    'instructions' => [
                        'Calculatrices scientifiques non programmables autorisées.',
                        'Tous formulaires officiels joints autorisés.',
                        'Soignez la clarté des diagrammes mécaniques.'
                    ],
                    'parts' => [
                        [
                            'title' => 'Partie A : Questions de Cours (6 points)',
                            'questions' => [
                                'Expliquez le principe des états limites ultimes (ELU) et des états limites de service (ELS). Quelles sont les différences fondamentales ?',
                                'Définissez la cohésion et l\'angle de frottement interne d\'un sol selon le critère de Mohr-Coulomb.',
                                'Pourquoi utilise-t-on le béton précontraint au lieu du béton armé classique pour les grands ouvrages d\'art ?'
                            ]
                        ],
                        [
                            'title' => 'Partie B : Dimensionnement de Structure (14 points)',
                            'questions' => [
                                'Calculez la descente de charges s\'exerçant sur la poutre principale décrite dans le plan de "' . $material->title . '".',
                                'Déterminez l\'effort tranchant maximal et le moment fléchissant maximal à l\'ELU.',
                                'Dimensionnez les armatures métalliques longitudinales et transversales requises (schéma de ferraillage coté exigé).'
                            ]
                        ]
                    ]
                ]
            ],
            'generic' => [
                'cours' => [
                    'intro' => 'Ce support pédagogique pose les bases méthodologiques et définit le programme d\'études pour le module ' . $moduleName . ' au niveau Année ' . $year . '.',
                    'sec1_title' => '1. Introduction aux Concepts Clés',
                    'sec1_content' => 'L\'apprentissage universitaire à ce niveau (Année ' . $year . ') demande une compréhension structurée des concepts et théories clés de la filière ' . $filiereName . '. Nous explorons ici les définitions fondamentales et les approches de résolution théoriques.',
                    'sec2_title' => '2. Cadre d\'Étude et Méthodes',
                    'sec2_content' => '• Terminologie de Base : Maîtrise des termes incontournables liés à la matière.
• Approche Méthodologique : Structuration logique du raisonnement lors de l\'analyse de cas réels.
• Complémentarité Théorie-Pratique : Importance de faire le lien entre les cours magistraux et les séances de travaux dirigés.',
                    'sec3_title' => '3. Synthèse des Étapes clés',
                    'sec3_content' => "Pour acquérir les compétences de ce cours :\n1. Assimilez les définitions fondamentales.\n2. Pratiquez sur les cas cliniques / d'études / techniques de TD.\n3. Consultez la bibliographie et les ressources en ligne suggérées par le professeur.",
                    'conclusion' => 'L\'assiduité aux séances et le travail régulier de recherche sont les clés d\'une assimilation réussie de ce cours.'
                ],
                'td' => [
                    'intro' => 'Fiche de TD - Exercices d\'assimilation et applications pratiques - Année ' . $year . '.',
                    'ex1_title' => 'Exercice 1 : Restitution de définitions',
                    'ex1_body' => 'Rédigez une explication concise des trois concepts clés présentés dans le cours magistral pour le module ' . $moduleName . '.',
                    'ex2_title' => 'Exercice 2 : Résolution de cas pratique',
                    'ex2_body' => 'En appliquant la méthode générale vue en cours par votre professeur, analysez et résolvez le problème concret présenté sous le titre "' . $material->title . '".',
                    'ex3_title' => 'Exercice 3 : Recherche de sources',
                    'ex3_body' => 'Listez trois articles, ouvrages ou documentations de référence abordant la thématique et écrivez un paragraphe résumant la vision d\'un auteur clé.'
                ],
                'tp' => [
                    'intro' => 'Fiche de TP - Travaux pratiques et manipulations - Année ' . $year . '.',
                    'ex1_title' => 'Partie 1 : Travaux préparatoires',
                    'ex1_body' => 'Rassemblez le matériel d\'analyse ou configurez l\'espace de test. Réalisez un test de calibrage initial pour assurer le bon fonctionnement de l\'expérience.',
                    'ex2_title' => 'Partie 2 : Protocole de test',
                    'ex2_body' => 'Exécutez pas à pas le protocole décrit par l\'enseignant pour le support "' . $material->title . '". Prenez des notes rigoureuses de toutes les mesures relevées.',
                    'ex3_title' => 'Partie 3 : Compte-rendu final',
                    'ex3_body' => 'Rédigez une conclusion générale en mettant en évidence l\'interprétation scientifique de vos mesures et signalez les causes potentielles d\'erreur.'
                ],
                'exam' => [
                    'duration' => '2h00',
                    'coef' => 'Coefficient : 2',
                    'instructions' => [
                        'Calculatrices et documents interdits sauf mention explicite.',
                        'Toutes les réponses doivent être rédigées et justifiées avec soin.',
                        'Respectez le temps imparti pour chaque exercice.'
                    ],
                    'parts' => [
                        [
                            'title' => 'Partie A : Restitution Globale (8 points)',
                            'questions' => [
                                'Définissez le concept principal enseigné au cours du semestre.',
                                'Décrivez les étapes de la méthodologie d\'analyse recommandée dans la filière ' . $filiereName . '.',
                                'Présentez une application concrète issue du secteur professionnel.'
                            ]
                        ],
                        [
                            'title' => 'Partie B : Analyse Critique (12 points)',
                            'questions' => [
                                'Répondez de manière structurée et argumentée à la problématique posée par "' . $material->title . '".',
                                'Analysez les contraintes du problème et proposez des solutions d\'amélioration concrètes.',
                                'Concluez en ouvrant sur l\'importance de ce sujet pour le parcours académique global.'
                            ]
                        ]
                    ]
                ]
            ]
        ];

        // Retrieve specific data matching the category and docType
        $data = $curriculum[$category][$docType] ?? $curriculum['generic'][$docType];
    @endphp

    <div class="pdf-header">
        <table style="width: 100%;">
            <tr>
                <td style="width: 50%;">
                    <div class="school-name">Université Polytechnique - UPF</div>
                    <div class="department-name">Département {{ $filiereName }}</div>
                </td>
                <td style="width: 50%; text-align: right;">
                    <div style="font-size: 11px; font-weight: bold; color: #475569;">ESPACE NUMÉRIQUE DE TRAVAIL</div>
                    <div style="font-size: 9px; color: #94a3b8;">Document Officiel PFM</div>
                </td>
            </tr>
        </table>

        <table class="doc-meta-table">
            <tr>
                <td style="width: 50%;">
                    <strong>Filière / Niveau :</strong> {{ $filiereName }} &bull; Année {{ $year }}<br>
                    <strong>Module :</strong> {{ $moduleName }} ({{ $material->module->code ?? 'N/A' }})<br>
                    <strong>Professeur :</strong> {{ $material->professor->user->name ?? 'Enseignant assigné' }}
                </td>
                <td style="width: 50%; text-align: right;">
                    <strong>Date de dépôt :</strong> {{ $material->created_at->format('d/m/Y') }}<br>
                    <strong>Crédits ECTS :</strong> {{ $material->module->credits ?? 0 }} ECTS<br>
                    <strong>Type de document :</strong> {{ strtoupper($docType) }}
                </td>
            </tr>
        </table>
    </div>

    @if($docType === 'exam')
        <div class="exam-banner">
            ÉPREUVE DE CONTRÔLE CONTINU &bull; SESSION OFFICIELLE
            <div style="font-size: 11px; font-weight: normal; margin-top: 4px;">
                Filière : {{ $filiereName }} &bull; Durée conseillée : {{ $data['duration'] }} &bull; {{ $data['coef'] }}
            </div>
        </div>
        
        <div class="info-box">
            <div class="info-box-title">Consignes aux candidats :</div>
            <ul style="margin-bottom: 0;">
                @foreach($data['instructions'] as $instruction)
                    <li>{{ $instruction }}</li>
                @endforeach
            </ul>
        </div>

        @foreach($data['parts'] as $part)
            <h2>{{ $part['title'] }}</h2>
            <ol>
                @foreach($part['questions'] as $q)
                    <li style="margin-bottom: 15px;">{{ $q }}</li>
                @endforeach
            </ol>
        @endforeach

    @elseif($docType === 'td' || $docType === 'tp')
        <div class="doc-title-box">
            <h1 class="doc-title">{{ $material->title }}</h1>
            <div class="doc-subtitle">{{ strtoupper($docType) }} &bull; Fiche pratique &bull; Niveau Année {{ $year }}</div>
        </div>

        <p><em>{{ $data['intro'] }}</em></p>

        <div class="exercise-card">
            <div class="exercise-num">{{ $data['ex1_title'] }}</div>
            <p>{{ $data['ex1_body'] }}</p>
        </div>

        <div class="exercise-card">
            <div class="exercise-num">{{ $data['ex2_title'] }}</div>
            <p>{{ $data['ex2_body'] }}</p>
        </div>

        <div class="exercise-card">
            <div class="exercise-num">{{ $data['ex3_title'] }}</div>
            <p>{{ $data['ex3_body'] }}</p>
        </div>

    @else
        <!-- Support de cours classique -->
        <div class="doc-title-box">
            <h1 class="doc-title">{{ $material->title }}</h1>
            <div class="doc-subtitle">Support de cours théorique officiel &bull; Niveau Année {{ $year }}</div>
        </div>

        <p><strong>Introduction :</strong> {{ $data['intro'] }}</p>

        <h2>{{ $data['sec1_title'] }}</h2>
        <p>{!! nl2br(e($data['sec1_content'])) !!}</p>

        <h2>{{ $data['sec2_title'] }}</h2>
        <p>{!! nl2br(e($data['sec2_content'])) !!}</p>

        <h2>{{ $data['sec3_title'] }}</h2>
        @if(Str::contains($data['sec3_content'], '```'))
            @php
                // Format simple code blocks
                $formattedCode = str_replace(['```c', '```', '```c++', '```java', '```python'], '', $data['sec3_content']);
            @endphp
            <pre>{{ trim($formattedCode) }}</pre>
        @else
            <p>{!! nl2br(e($data['sec3_content'])) !!}</p>
        @endif

        <div class="info-box" style="margin-top: 25px;">
            <div class="info-box-title">Synthèse de l'enseignant :</div>
            <p style="margin-bottom: 0;">{{ $data['conclusion'] }}</p>
        </div>
    @endif

    <div class="pdf-footer">
        Document académique généré dynamiquement &bull; Plateforme PFM &bull; &copy; {{ date('Y') }}
    </div>

</body>
</html>
