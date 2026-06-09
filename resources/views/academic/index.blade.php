<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Structure académique</title>
    <meta name="description" content="Exploration des filières, années, semestres et modules du portail UPF">
    <style>
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #1e1e2f, #282842);
            color: #f0f0f0;
        }
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 1rem;
        }
        .filiere-card {
            background: rgba(255,255,255,0.08);
            border-radius: 12px;
            margin-bottom: 2rem;
            padding: 1.5rem;
            backdrop-filter: blur(8px);
            box-shadow: 0 4px 30px rgba(0,0,0,0.5);
        }
        .filiere-card h2 {
            margin-top: 0;
            color: #ffdd57;
        }
        .year-section {margin-top: 1rem;}
        .semester {
            margin-left: 1.5rem;
            margin-top: 0.5rem;
        }
        .module-list {
            margin-left: 2.5rem;
            list-style: disc;
        }
        a {
            color: #66d9ef;
            text-decoration: none;
        }
        a:hover {text-decoration: underline;}
        @media (max-width: 768px) {
            .container {margin: 1rem;}
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Structure académique – Université UPF</h1>
        @foreach($filieres as $filiere)
            <section class="filiere-card">
                <h2>{{ $filiere->name }} — {{ $filiere->duration_years }} ans</h2>
                @foreach($filiere->years as $year)
                    <div class="year-section">
                        <h3>{{ $year->year_number }}{{ $year->year_number == 1 ? 'ère' : 'ème' }} année</h3>
                        @foreach($year->semesters as $semester)
                            <div class="semester">
                                <h4>S{{ $semester->semester_number }}</h4>
                                <ul class="module-list">
                                    @foreach($semester->modules as $module)
                                        <li>{{ $module->name }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </section>
        @endforeach
    </div>
</body>
</html>
