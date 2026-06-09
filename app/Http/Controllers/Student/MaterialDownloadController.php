<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\CourseMaterial;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class MaterialDownloadController extends Controller
{
    public function download(CourseMaterial $material)
    {
        $material->load(['module.filiere', 'module.groups', 'professor.user']);

        if (!$this->canDownload($material)) {
            abort(403);
        }

        $module = $material->module;
        $documentKind = $this->detectDocumentKind($material);
        $content = $this->contentFor($module->name, $documentKind, $material->title);
        $typeLabel = $this->documentTypeLabel($documentKind);

        $pdf = Pdf::loadView('pdf.material', [
            'title' => $material->title,
            'moduleName' => $module->name,
            'moduleCode' => $module->code,
            'professor' => $material->professor?->user?->name ?? 'Enseignant UPF',
            'type' => $documentKind,
            'typeLabel' => $typeLabel,
            'content' => $content,
            'semester' => $module->semester,
            'year' => date('Y') . '/' . (date('Y') + 1),
            'filiereName' => $module->filiere?->name ?? 'Filière',
            'createdAt' => $material->created_at,
        ]);

        $filename = Str::slug($module->code . '-' . $typeLabel . '-' . $material->title) . '.pdf';

        return $pdf->download($filename);
    }

    private function canDownload(CourseMaterial $material): bool
    {
        $user = Auth::user();

        if (!$user || !$material->module) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isStudent() && $user->student) {
            return $material->module
                ->groups()
                ->where('groups.id', $user->student->group_id)
                ->exists();
        }

        if ($user->isProfessor() && $user->professor) {
            return $material->professor_id === $user->professor->id
                || $user->professor->teachingModules()->where('modules.id', $material->module_id)->exists();
        }

        return false;
    }

    private function detectDocumentKind(CourseMaterial $material): string
    {
        $value = Str::lower(Str::ascii($material->type . ' ' . $material->title));

        if (Str::contains($value, ['td', 'travaux diriges', 'exercice', 'exercices'])) {
            return 'td';
        }

        if (Str::contains($value, ['tp', 'travaux pratiques', 'atelier', 'lab', 'pratique'])) {
            return 'tp';
        }

        if (Str::contains($value, ['exam', 'examen', 'controle', 'evaluation', 'qcm', 'test'])) {
            return 'exam';
        }

        if (Str::contains($value, ['document', 'annexe', 'complement'])) {
            return 'document';
        }

        return 'cours';
    }

    private function documentTypeLabel(string $kind): string
    {
        return match ($kind) {
            'td' => 'Travaux dirigés',
            'tp' => 'Travaux pratiques',
            'exam' => 'Évaluation',
            'document' => 'Document complémentaire',
            default => 'Support de cours',
        };
    }

    private function contentFor(string $moduleName, string $kind, string $title): array
    {
        $key = $this->moduleKey($moduleName);
        $pack = $this->packs($moduleName, $title)[$key] ?? $this->packs($moduleName, $title)['generic'];

        if ($kind === 'td' || $kind === 'tp') {
            return [
                'introduction' => $pack['practice_intro'],
                'sections' => $pack['exercises'],
                'summary' => $pack['practice_summary'],
            ];
        }

        if ($kind === 'exam') {
            return [
                'introduction' => "Cette évaluation porte sur les notions principales du module {$moduleName}. L'objectif est de vérifier la compréhension, la méthode et la capacité d'application.",
                'sections' => $pack['exam'],
                'summary' => 'Conseil : commencez par les questions de cours, puis traitez les exercices en justifiant chaque étape.',
            ];
        }

        if ($kind === 'document') {
            return [
                'introduction' => "Ce document complémentaire accompagne le module {$moduleName}. Il sert à clarifier les notions essentielles et à guider la révision.",
                'sections' => $pack['sections'],
                'summary' => $pack['summary'],
            ];
        }

        return [
            'introduction' => $pack['course_intro'],
            'sections' => $pack['sections'],
            'summary' => $pack['summary'],
        ];
    }

    private function moduleKey(string $moduleName): string
    {
        $name = Str::lower(Str::ascii($moduleName));

        return match (true) {
            Str::contains($name, ['algorithm']) => 'algorithmique',
            Str::contains($name, ['programmation c', 'langage c']) => 'programmation_c',
            Str::contains($name, ['python']) => 'python',
            Str::contains($name, ['base', 'donnee', 'bdd']) => 'base_donnees',
            Str::contains($name, ['structure']) => 'structures_donnees',
            Str::contains($name, ['systeme', 'exploitation']) => 'systemes',
            Str::contains($name, ['architecture', 'ordinateur']) => 'architecture',
            Str::contains($name, ['math']) => 'mathematiques',
            Str::contains($name, ['anglais']) => 'anglais',
            Str::contains($name, ['communication']) => 'communication',
            default => 'generic',
        };
    }

    private function packs(string $moduleName, string $title): array
    {
        return [
            'algorithmique' => [
                'course_intro' => "Ce cours présente les bases de l'algorithmique pour résoudre des problèmes de manière claire, correcte et efficace.",
                'sections' => [
                    ['title' => '1. Notion d’algorithme', 'content' => "Un algorithme est une suite finie d'instructions non ambiguës permettant de transformer des données d'entrée en résultats. Il doit être correct, déterministe et réalisable."],
                    ['title' => '2. Variables, conditions et boucles', 'content' => "Les variables stockent les données. Les conditions permettent de choisir un traitement. Les boucles permettent de répéter une opération tant qu'une condition est vérifiée ou pour un nombre défini d'itérations."],
                    ['title' => '3. Tableaux et parcours', 'content' => "Les tableaux permettent de regrouper plusieurs valeurs. Les traitements courants sont la recherche, le calcul d'une somme, le minimum, le maximum et le tri."],
                    ['title' => '4. Récursivité', 'content' => "Une fonction récursive s'appelle elle-même. Elle doit toujours contenir un cas d'arrêt et un cas général qui rapproche du cas d'arrêt."],
                    ['title' => '5. Complexité', 'content' => "La complexité évalue le coût en temps ou en mémoire : O(1), O(log n), O(n), O(n²). Elle permet de comparer plusieurs solutions."],
                ],
                'exercises' => [
                    ['title' => 'Exercice 1 : Recherche dans un tableau', 'content' => "Écrire un algorithme qui recherche une valeur X dans un tableau T. Donner la position si elle existe, sinon afficher 'valeur introuvable'. Préciser la complexité."],
                    ['title' => 'Exercice 2 : Tri par sélection', 'content' => "Appliquer le tri par sélection sur T = [64, 25, 12, 22, 11]. Détailler les étapes puis écrire le pseudo-code."],
                    ['title' => 'Exercice 3 : Récursivité', 'content' => "Écrire une fonction récursive factorielle(n), puis une version itérative. Comparer les deux approches."],
                    ['title' => 'Exercice 4 : Complexité', 'content' => "Calculer la complexité d'un algorithme contenant une boucle simple, puis deux boucles imbriquées."],
                ],
                'exam' => [
                    ['title' => 'Question 1', 'content' => "Définir un algorithme et citer ses propriétés principales."],
                    ['title' => 'Question 2', 'content' => "Écrire un pseudo-code de recherche séquentielle."],
                    ['title' => 'Question 3', 'content' => "Comparer recherche séquentielle et recherche dichotomique."],
                    ['title' => 'Question 4', 'content' => "Calculer la complexité d'un algorithme avec double boucle."],
                ],
                'summary' => "À retenir : savoir écrire un pseudo-code, manipuler les tableaux, utiliser conditions/boucles, comprendre la récursivité et estimer la complexité.",
                'practice_intro' => "Ce TD applique les notions fondamentales d'algorithmique : tableaux, recherche, tri, récursivité et complexité.",
                'practice_summary' => "Après ce TD, l'étudiant doit être capable de résoudre un problème simple en pseudo-code et de justifier la complexité de sa solution.",
            ],
            'programmation_c' => [
                'course_intro' => "Ce cours présente les bases du langage C : syntaxe, variables, structures de contrôle, fonctions, tableaux, pointeurs et fichiers.",
                'sections' => [
                    ['title' => '1. Structure d’un programme C', 'content' => "Un programme C contient des bibliothèques, une fonction main(), des instructions et éventuellement des fonctions auxiliaires."],
                    ['title' => '2. Types, variables et opérateurs', 'content' => "Les types int, float, double, char permettent de représenter les données. Les opérateurs réalisent calculs, comparaisons et opérations logiques."],
                    ['title' => '3. Conditions et boucles', 'content' => "if, else, switch, for, while et do while permettent de contrôler le flux d'exécution du programme."],
                    ['title' => '4. Fonctions et tableaux', 'content' => "Les fonctions organisent le code. Les tableaux stockent des collections de valeurs et se parcourent avec des indices."],
                    ['title' => '5. Pointeurs', 'content' => "Un pointeur contient une adresse mémoire. Il permet le passage par adresse, la manipulation de tableaux et l'allocation dynamique."],
                ],
                'exercises' => [
                    ['title' => 'Exercice 1 : Conditions', 'content' => "Écrire un programme C qui lit un entier et indique s'il est pair, impair, positif ou négatif."],
                    ['title' => 'Exercice 2 : Tableaux', 'content' => "Lire un tableau de N entiers, puis afficher la somme, la moyenne, le minimum et le maximum."],
                    ['title' => 'Exercice 3 : Fonctions', 'content' => "Créer une fonction max(a, b), une fonction factorielle(n) et une fonction qui inverse un tableau."],
                    ['title' => 'Exercice 4 : Pointeurs', 'content' => "Écrire une fonction echanger(int *a, int *b) permettant de permuter deux valeurs."],
                ],
                'exam' => [
                    ['title' => 'Question 1', 'content' => "Donner la structure minimale d'un programme C."],
                    ['title' => 'Question 2', 'content' => "Écrire une fonction qui calcule la moyenne d'un tableau."],
                    ['title' => 'Question 3', 'content' => "Expliquer le rôle d'un pointeur avec un exemple."],
                ],
                'summary' => "À retenir : maîtriser la syntaxe C, les tableaux, les fonctions et les pointeurs.",
                'practice_intro' => "Ce TD permet de pratiquer le langage C à travers des exercices de programmation progressifs.",
                'practice_summary' => "Après ce TD, l'étudiant doit savoir écrire, compiler et corriger un programme C simple.",
            ],
            'mathematiques' => [
                'course_intro' => "Ce cours rassemble les outils mathématiques nécessaires aux sciences de l'ingénieur.",
                'sections' => [
                    ['title' => '1. Algèbre linéaire', 'content' => "Vecteurs, matrices, déterminants et systèmes linéaires permettent de modéliser de nombreux problèmes."],
                    ['title' => '2. Analyse', 'content' => "Les suites, limites, dérivées et intégrales permettent d'étudier les fonctions."],
                    ['title' => '3. Probabilités', 'content' => "Les probabilités modélisent les phénomènes aléatoires et aident à mesurer l'incertitude."],
                    ['title' => '4. Statistiques', 'content' => "Moyenne, variance, écart-type et distributions permettent d'analyser les données."],
                ],
                'exercises' => [
                    ['title' => 'Exercice 1 : Matrices', 'content' => "Soit A = [[1,2],[3,4]]. Calculer le déterminant, l'inverse si elle existe, puis A²."],
                    ['title' => 'Exercice 2 : Systèmes linéaires', 'content' => "Résoudre un système de trois équations par la méthode de Gauss."],
                    ['title' => 'Exercice 3 : Dérivées', 'content' => "Calculer la dérivée de f(x)=x³-3x²+2x-1 et déterminer ses extrema."],
                ],
                'exam' => [
                    ['title' => 'Question 1', 'content' => "Résoudre un système linéaire par élimination."],
                    ['title' => 'Question 2', 'content' => "Calculer une dérivée et interpréter le résultat."],
                    ['title' => 'Question 3', 'content' => "Calculer une moyenne et une variance."],
                ],
                'summary' => "À retenir : matrices, systèmes, dérivées, intégrales et notions de probabilité.",
                'practice_intro' => "Ce TD applique les méthodes mathématiques vues en cours à des exercices guidés.",
                'practice_summary' => "Après ce TD, l'étudiant doit savoir choisir une méthode de calcul et justifier ses étapes.",
            ],
            'base_donnees' => [
                'course_intro' => "Ce cours présente la conception, la modélisation et l'interrogation des bases de données relationnelles.",
                'sections' => [
                    ['title' => '1. Concepts fondamentaux', 'content' => "Une base de données organise les informations pour faciliter le stockage, la recherche, la mise à jour et la sécurité."],
                    ['title' => '2. Modélisation MCD/MLD', 'content' => "Le MCD représente les entités, attributs et associations. Le MLD transforme ce modèle en tables relationnelles."],
                    ['title' => '3. SQL', 'content' => "SQL permet de créer des tables, insérer des données, interroger avec SELECT et relier des tables avec JOIN."],
                    ['title' => '4. Normalisation', 'content' => "La normalisation réduit les redondances et évite les anomalies d'insertion, modification et suppression."],
                ],
                'exercises' => [
                    ['title' => 'Exercice 1 : MCD', 'content' => "Concevoir le MCD d'une bibliothèque universitaire : Livre, Auteur, Étudiant, Emprunt."],
                    ['title' => 'Exercice 2 : SQL', 'content' => "Écrire des requêtes SELECT avec WHERE, ORDER BY, GROUP BY et JOIN."],
                    ['title' => 'Exercice 3 : Normalisation', 'content' => "Identifier les dépendances fonctionnelles et proposer une décomposition en 3NF."],
                ],
                'exam' => [
                    ['title' => 'Question 1', 'content' => "Différencier MCD, MLD et MPD."],
                    ['title' => 'Question 2', 'content' => "Écrire une requête SQL avec jointure."],
                    ['title' => 'Question 3', 'content' => "Expliquer l'intérêt de la normalisation."],
                ],
                'summary' => "À retenir : tables, clés, relations, SQL, jointures et normalisation.",
                'practice_intro' => "Ce TD porte sur la modélisation de données et les requêtes SQL.",
                'practice_summary' => "Après ce TD, l'étudiant doit savoir modéliser un cas simple et écrire les requêtes principales.",
            ],
            'structures_donnees' => [
                'course_intro' => "Ce cours étudie les structures de données utilisées pour organiser efficacement l'information.",
                'sections' => [
                    ['title' => '1. Listes chaînées', 'content' => "Une liste chaînée est composée de nœuds contenant une valeur et une référence vers le nœud suivant."],
                    ['title' => '2. Piles et files', 'content' => "La pile suit le principe LIFO. La file suit le principe FIFO."],
                    ['title' => '3. Arbres', 'content' => "Les arbres organisent les données de manière hiérarchique. Les arbres binaires facilitent certaines recherches."],
                    ['title' => '4. Tables de hachage', 'content' => "Une table de hachage permet un accès rapide grâce à une fonction de hachage."],
                ],
                'exercises' => [
                    ['title' => 'Exercice 1 : Liste chaînée', 'content' => "Implémenter l'insertion, la suppression et l'affichage d'une liste chaînée."],
                    ['title' => 'Exercice 2 : Pile', 'content' => "Utiliser une pile pour vérifier le parenthésage d'une expression."],
                    ['title' => 'Exercice 3 : File', 'content' => "Simuler une file d'attente avec enfiler et défiler."],
                ],
                'exam' => [
                    ['title' => 'Question 1', 'content' => "Comparer tableau et liste chaînée."],
                    ['title' => 'Question 2', 'content' => "Expliquer LIFO et FIFO."],
                    ['title' => 'Question 3', 'content' => "Décrire le parcours d'un arbre binaire."],
                ],
                'summary' => "À retenir : choisir la structure adaptée selon le coût d'accès, d'insertion et de suppression.",
                'practice_intro' => "Ce TD applique les structures de données avec des exercices d'implémentation.",
                'practice_summary' => "Après ce TD, l'étudiant doit savoir choisir et manipuler une structure adaptée au problème.",
            ],
            'systemes' => [
                'course_intro' => "Ce cours présente les principes des systèmes d'exploitation : processus, mémoire, fichiers et synchronisation.",
                'sections' => [
                    ['title' => '1. Rôle du système d’exploitation', 'content' => "Le système d'exploitation gère les ressources matérielles et fournit des services aux applications."],
                    ['title' => '2. Processus et ordonnancement', 'content' => "Un processus est un programme en exécution. L'ordonnanceur répartit le temps processeur entre les processus."],
                    ['title' => '3. Mémoire', 'content' => "La mémoire est gérée par allocation, pagination, segmentation et mémoire virtuelle."],
                    ['title' => '4. Synchronisation', 'content' => "Les sémaphores, mutex et moniteurs évitent les conflits entre processus concurrents."],
                ],
                'exercises' => [
                    ['title' => 'Exercice 1 : Ordonnancement', 'content' => "Appliquer FCFS, SJF et Round Robin à une liste de processus."],
                    ['title' => 'Exercice 2 : Mémoire', 'content' => "Calculer les adresses physiques à partir d'une table de pages."],
                    ['title' => 'Exercice 3 : Synchronisation', 'content' => "Résoudre un problème producteur-consommateur avec sémaphores."],
                ],
                'exam' => [
                    ['title' => 'Question 1', 'content' => "Définir processus, thread et ordonnanceur."],
                    ['title' => 'Question 2', 'content' => "Comparer pagination et segmentation."],
                    ['title' => 'Question 3', 'content' => "Expliquer une condition de concurrence."],
                ],
                'summary' => "À retenir : processus, ordonnancement, mémoire virtuelle et synchronisation.",
                'practice_intro' => "Ce TD applique les mécanismes des systèmes d'exploitation avec des cas concrets.",
                'practice_summary' => "Après ce TD, l'étudiant doit comprendre les coûts et les risques liés à la gestion des ressources.",
            ],
            'architecture' => [
                'course_intro' => "Ce cours présente l'organisation interne d'un ordinateur : processeur, mémoire, bus, entrées/sorties et représentation des données.",
                'sections' => [
                    ['title' => '1. Représentation des données', 'content' => "Les données sont représentées en binaire. Les entiers, caractères et nombres réels utilisent des codages spécifiques."],
                    ['title' => '2. Processeur', 'content' => "Le processeur exécute les instructions grâce à l'unité de contrôle, l'UAL et les registres."],
                    ['title' => '3. Mémoire', 'content' => "La hiérarchie mémoire comprend registres, cache, RAM et stockage secondaire."],
                    ['title' => '4. Bus et entrées/sorties', 'content' => "Les bus transportent données, adresses et signaux de contrôle entre les composants."],
                ],
                'exercises' => [
                    ['title' => 'Exercice 1 : Conversion', 'content' => "Convertir des nombres entre décimal, binaire et hexadécimal."],
                    ['title' => 'Exercice 2 : Mémoire', 'content' => "Calculer la capacité mémoire à partir du nombre de lignes d'adresse."],
                    ['title' => 'Exercice 3 : Processeur', 'content' => "Décrire le cycle fetch-decode-execute pour une instruction simple."],
                ],
                'exam' => [
                    ['title' => 'Question 1', 'content' => "Expliquer le rôle des registres."],
                    ['title' => 'Question 2', 'content' => "Convertir un nombre décimal en binaire."],
                    ['title' => 'Question 3', 'content' => "Décrire la hiérarchie mémoire."],
                ],
                'summary' => "À retenir : binaire, processeur, registres, mémoire, bus et cycle d'instruction.",
                'practice_intro' => "Ce TD applique les notions d'architecture avec des conversions et calculs de mémoire.",
                'practice_summary' => "Après ce TD, l'étudiant doit comprendre comment les composants matériels coopèrent.",
            ],
            'python' => [
                'course_intro' => "Ce cours présente la programmation Python : syntaxe, structures, fonctions, collections et fichiers.",
                'sections' => [
                    ['title' => '1. Bases de Python', 'content' => "Python utilise une syntaxe lisible, des variables dynamiques et l'indentation pour structurer le code."],
                    ['title' => '2. Conditions et boucles', 'content' => "if, for et while permettent de contrôler le déroulement d'un programme."],
                    ['title' => '3. Fonctions et modules', 'content' => "Les fonctions rendent le code réutilisable. Les modules organisent les fonctionnalités."],
                    ['title' => '4. Collections', 'content' => "Listes, tuples, dictionnaires et ensembles permettent de manipuler des données."],
                ],
                'exercises' => [
                    ['title' => 'Exercice 1 : Listes', 'content' => "Lire une liste de notes et calculer la moyenne, le minimum et le maximum."],
                    ['title' => 'Exercice 2 : Fonctions', 'content' => "Créer une fonction qui teste si un nombre est premier."],
                    ['title' => 'Exercice 3 : Dictionnaires', 'content' => "Créer un dictionnaire étudiant -> note, puis afficher les étudiants ayant plus de 10."],
                ],
                'exam' => [
                    ['title' => 'Question 1', 'content' => "Écrire une boucle for en Python."],
                    ['title' => 'Question 2', 'content' => "Comparer liste et dictionnaire."],
                    ['title' => 'Question 3', 'content' => "Écrire une fonction simple."],
                ],
                'summary' => "À retenir : syntaxe Python, listes, dictionnaires, fonctions et fichiers.",
                'practice_intro' => "Ce TD entraîne à écrire des programmes Python simples et lisibles.",
                'practice_summary' => "Après ce TD, l'étudiant doit savoir résoudre un problème de base en Python.",
            ],
            'anglais' => [
                'course_intro' => "Ce cours développe l'anglais technique nécessaire pour comprendre, présenter et rédiger dans un contexte informatique.",
                'sections' => [
                    ['title' => '1. Vocabulaire technique', 'content' => "Termes liés aux logiciels, réseaux, bases de données, sécurité et développement."],
                    ['title' => '2. Compréhension de documents', 'content' => "Lire une documentation technique, repérer les idées principales et reformuler."],
                    ['title' => '3. Communication professionnelle', 'content' => "Présenter un projet, écrire un e-mail professionnel et expliquer une solution."],
                ],
                'exercises' => [
                    ['title' => 'Exercice 1 : Vocabulary', 'content' => "Traduire et utiliser 15 termes techniques dans des phrases."],
                    ['title' => 'Exercice 2 : Reading', 'content' => "Lire un court texte technique et répondre aux questions de compréhension."],
                    ['title' => 'Exercice 3 : Presentation', 'content' => "Préparer une présentation de 2 minutes sur un outil informatique."],
                ],
                'exam' => [
                    ['title' => 'Question 1', 'content' => "Compréhension d'un texte technique."],
                    ['title' => 'Question 2', 'content' => "Rédaction d'un e-mail professionnel."],
                    ['title' => 'Question 3', 'content' => "Définir des termes techniques en anglais."],
                ],
                'summary' => "À retenir : vocabulaire technique, compréhension, rédaction et présentation orale.",
                'practice_intro' => "Ce TD pratique l'anglais technique à travers lecture, vocabulaire et expression.",
                'practice_summary' => "Après ce TD, l'étudiant doit pouvoir expliquer un sujet technique simple en anglais.",
            ],
            'communication' => [
                'course_intro' => "Ce cours développe les compétences de communication écrite, orale et professionnelle.",
                'sections' => [
                    ['title' => '1. Communication écrite', 'content' => "Rédiger clairement un e-mail, un rapport, une synthèse ou une demande administrative."],
                    ['title' => '2. Communication orale', 'content' => "Présenter une idée, structurer un discours et gérer le temps de parole."],
                    ['title' => '3. Travail en équipe', 'content' => "Écouter, reformuler, argumenter et gérer les échanges dans un groupe."],
                ],
                'exercises' => [
                    ['title' => 'Exercice 1 : E-mail', 'content' => "Rédiger un e-mail professionnel pour demander un rendez-vous à un professeur."],
                    ['title' => 'Exercice 2 : Synthèse', 'content' => "Résumer un texte en 8 lignes en gardant les idées principales."],
                    ['title' => 'Exercice 3 : Présentation', 'content' => "Préparer une présentation orale structurée : introduction, développement, conclusion."],
                ],
                'exam' => [
                    ['title' => 'Question 1', 'content' => "Rédiger un message professionnel clair."],
                    ['title' => 'Question 2', 'content' => "Faire la synthèse d'un document."],
                    ['title' => 'Question 3', 'content' => "Présenter un plan oral."],
                ],
                'summary' => "À retenir : clarté, structure, argumentation et adaptation au destinataire.",
                'practice_intro' => "Ce TD applique les techniques de communication dans des situations universitaires et professionnelles.",
                'practice_summary' => "Après ce TD, l'étudiant doit communiquer avec clarté à l'écrit comme à l'oral.",
            ],
            'generic' => [
                'course_intro' => "Ce support présente les notions essentielles du module {$moduleName}.",
                'sections' => [
                    ['title' => '1. Introduction', 'content' => "Présentation des objectifs du module {$moduleName} et des notions principales."],
                    ['title' => '2. Concepts clés', 'content' => "Définitions, méthodes et exemples importants liés au module."],
                    ['title' => '3. Applications', 'content' => "Exemples pratiques, exercices et situations d'application."],
                ],
                'exercises' => [
                    ['title' => 'Exercice 1 : Questions de cours', 'content' => "Définir les concepts principaux du module {$moduleName}."],
                    ['title' => 'Exercice 2 : Application', 'content' => "Résoudre un cas pratique en appliquant la méthode du cours."],
                    ['title' => 'Exercice 3 : Synthèse', 'content' => "Produire une fiche courte avec définitions, exemples et points à retenir."],
                ],
                'exam' => [
                    ['title' => 'Question 1', 'content' => "Définir les notions essentielles du module."],
                    ['title' => 'Question 2', 'content' => "Expliquer une méthode avec un exemple."],
                    ['title' => 'Question 3', 'content' => "Résoudre une application simple."],
                ],
                'summary' => "À retenir : comprendre les définitions, appliquer les méthodes et s'entraîner avec les exercices.",
                'practice_intro' => "Ce TD accompagne le module {$moduleName} avec des exercices d'application.",
                'practice_summary' => "Après ce TD, l'étudiant doit savoir appliquer les notions principales du module.",
            ],
        ];
    }
}
