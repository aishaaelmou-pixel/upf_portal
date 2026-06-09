<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\IdCardController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Professor;
use App\Http\Controllers\Student;
use App\Http\Controllers\AcademicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::post('/contact', [LandingController::class, 'contact'])->name('landing.contact');
Route::get('/lang/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

// ── Carte d'identification numérique — scan public (sans auth) ──
Route::get('/id-card/scan/{token}', [IdCardController::class, 'scan'])->name('id-card.scan');
// Route courte pour QR code compact (ex: /c/AbCd1234)
Route::get('/c/{short}', [IdCardController::class, 'scanShort'])->name('id-card.scan-short');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Forgot / Reset Password
    Route::get('/forgot-password', [AuthController::class, 'showForgotForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

    // OAuth SSO Google
    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
    
    // OAuth SSO Microsoft (simulation for now)
    Route::get('/auth/microsoft', [AuthController::class, 'redirectToMicrosoft'])->name('auth.microsoft');
    Route::get('/auth/microsoft/simulate', [AuthController::class, 'simulateMicrosoft'])->name('auth.microsoft.simulate');
    Route::get('/auth/microsoft/callback', [AuthController::class, 'handleMicrosoftCallback'])->name('auth.microsoft.callback');

    // QR Login
    Route::get('/login/qr', [AuthController::class, 'showQrLogin'])->name('login.qr');
    Route::post('/login/qr', [AuthController::class, 'qrLogin'])->name('login.qr.submit');

    // Biometric Login
    Route::post('/login/biometric', [AuthController::class, 'biometricLogin'])->name('login.biometric');

    // 2FA Verification during Login
    Route::get('/login/2fa', [AuthController::class, 'show2faForm'])->name('login.2fa');
    Route::post('/login/2fa', [AuthController::class, 'verify2fa'])->name('login.2fa.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Email Verification (requires auth but not verified)
Route::middleware('auth')->group(function () {
    Route::get('/email/verify', [AuthController::class, 'showVerifyEmail'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [AuthController::class, 'verifyEmail'])->middleware('signed')->name('verification.verify');
    Route::post('/email/verification-notification', [AuthController::class, 'resendVerificationEmail'])->middleware('throttle:6,1')->name('verification.send');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');

    // ── Carte d'identification numérique ──────────────────────────
    Route::get('/id-card/download', [IdCardController::class, 'download'])->name('id-card.download');
    Route::post('/id-card/{user}/regenerer', [IdCardController::class, 'regenerate'])->name('id-card.regenerate');
    
    Route::get('/profil', [\App\Http\Controllers\ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profil/mot-de-passe', [\App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profil/2fa/enable', [\App\Http\Controllers\ProfileController::class, 'enable2fa'])->name('profile.2fa.enable');
    Route::post('/profil/2fa/disable', [\App\Http\Controllers\ProfileController::class, 'disable2fa'])->name('profile.2fa.disable');
    Route::post('/profil/biometrie/register', [\App\Http\Controllers\ProfileController::class, 'registerBiometric'])->name('profile.biometric.register');
    Route::post('/profil/biometrie/delete', [\App\Http\Controllers\ProfileController::class, 'deleteBiometric'])->name('profile.biometric.delete');

    // Emploi du temps API (FullCalendar & iCal)
    Route::get('/api/schedules/events', [\App\Http\Controllers\Api\ScheduleApiController::class, 'events'])->name('api.schedules.events');
    Route::post('/api/schedules/{schedule}/move', [\App\Http\Controllers\Api\ScheduleApiController::class, 'move'])->name('api.schedules.move');
    Route::get('/schedules/export/{user}', [\App\Http\Controllers\Api\ScheduleApiController::class, 'exportIcal'])->name('schedules.export');

    // Réservation des salles (API & Vues partagées)
    Route::get('/api/reservations/events', [\App\Http\Controllers\Api\ReservationApiController::class, 'events'])->name('api.reservations.events');
    Route::post('/api/reservations/smart-search', [\App\Http\Controllers\Api\ReservationApiController::class, 'smartSearch'])->name('api.reservations.smart');
    Route::get('/api/reservations/map-status', [\App\Http\Controllers\Api\ReservationApiController::class, 'mapStatus'])->name('api.reservations.map');
    
    Route::get('/reservations/calendrier', function() { return view('shared.reservations.calendar'); })->name('reservations.calendar');
    Route::get('/reservations/campus', function() { return view('shared.reservations.campus'); })->name('reservations.campus');
    Route::get('/reservations/smart-booking', function() { 
        return view('shared.reservations.smart-booking', ['rooms' => \App\Models\Room::all()]); 
    })->name('reservations.smart');

    Route::get('/etudiant/material/{material}/download', [Student\MaterialDownloadController::class, 'download'])->name('student.material.download');
    Route::get('/material/{material}/download', [Student\MaterialDownloadController::class, 'download'])->name('material.download');
});

Route::middleware(['auth', 'verified', 'role:student'])->prefix('etudiant')->name('student.')->group(function () {
    Route::get('/dashboard', [Student\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/classement', [Student\RankingController::class, 'index'])->name('ranking');
    Route::get('/notes', [Student\GradeController::class, 'index'])->name('grades.index');
    Route::get('/ia-academique', [Student\AcademicAiController::class, 'index'])->name('academic-ai.index');
    Route::post('/ia-academique/generer', [Student\AcademicAiController::class, 'generate'])->name('academic-ai.generate');
    Route::get('/examens', [Student\ExamController::class, 'index'])->name('exams.index');
    Route::get('/absences', [Student\AbsenceController::class, 'index'])->name('absences.index');
    Route::post('/absences/justificatif', [Student\AbsenceController::class, 'storeJustification'])->name('absences.justification');
    Route::get('/emploi-du-temps', [Student\ScheduleController::class, 'index'])->name('schedule');
    Route::get('/classroom', [Student\ClassroomController::class, 'index'])->name('classroom.index');
    Route::get('/classroom/{module}', [Student\ClassroomController::class, 'show'])->name('classroom.show');
    Route::post('/classroom/{module}/comment', [Student\ClassroomController::class, 'comment'])->name('classroom.comment');
    
    // Interactive Classroom additions
    Route::post('/classroom/quiz/{quiz}/submit', [Student\ClassroomController::class, 'submitQuiz'])->name('classroom.quiz.submit');
    Route::post('/classroom/reaction/{type}/{id}', [Student\ClassroomController::class, 'toggleReaction'])->name('classroom.reaction');
    
    Route::patch('/objectif', [Student\DashboardController::class, 'updateGoal'])->name('goal.update');
    Route::post('/chatbot', [Student\ChatbotController::class, 'ask'])->name('chatbot.ask');
    Route::post('/chatbot/transcription', [Student\ChatbotController::class, 'transcribe'])->name('chatbot.transcribe');
    Route::get('/demandes', [Student\AdminRequestController::class, 'index'])->name('requests.index');
    Route::get('/demandes/nouvelle', [Student\AdminRequestController::class, 'create'])->name('requests.create');
    Route::post('/demandes', [Student\AdminRequestController::class, 'store'])->name('requests.store');
    Route::get('/demandes/{adminRequest}/telecharger', [Student\AdminRequestController::class, 'download'])->name('requests.download');
});

Route::middleware(['auth', 'verified', 'role:professor'])->prefix('professeur')->name('professor.')->group(function () {
    Route::get('/dashboard', [Professor\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/notes', [Professor\GradeController::class, 'index'])->name('grades.index');
    Route::get('/notes/{module}', [Professor\GradeController::class, 'edit'])->name('grades.edit');
    Route::put('/notes/{module}', [Professor\GradeController::class, 'update'])->name('grades.update');
    Route::get('/presences', [Professor\AttendanceController::class, 'index'])->name('attendance.index');
    Route::get('/presences/{module}/nouvelle', [Professor\AttendanceController::class, 'create'])->name('attendance.create');
    Route::post('/presences/{module}', [Professor\AttendanceController::class, 'store'])->name('attendance.store');
    Route::get('/cahier-textes', [Professor\LessonLogController::class, 'index'])->name('lesson-logs.index');
    Route::get('/cahier-textes/nouveau', [Professor\LessonLogController::class, 'create'])->name('lesson-logs.create');
    Route::post('/cahier-textes', [Professor\LessonLogController::class, 'store'])->name('lesson-logs.store');
    Route::get('/classroom', [Professor\ClassroomController::class, 'index'])->name('classroom.index');
    Route::get('/classroom/{module}', [Professor\ClassroomController::class, 'show'])->name('classroom.show');
    Route::post('/classroom/{module}/annonce', [Professor\ClassroomController::class, 'storeAnnouncement'])->name('classroom.announcement');
    Route::post('/classroom/{module}/support', [Professor\ClassroomController::class, 'storeMaterial'])->name('classroom.material');
    Route::post('/classroom/{module}/comment', [Professor\ClassroomController::class, 'comment'])->name('classroom.comment');
    
    // Interactive Classroom additions
    Route::post('/classroom/{module}/video', [Professor\ClassroomController::class, 'storeVideo'])->name('classroom.video');
    Route::post('/classroom/{module}/live', [Professor\ClassroomController::class, 'storeLiveStream'])->name('classroom.live');
    Route::post('/classroom/{module}/quiz', [Professor\ClassroomController::class, 'storeQuiz'])->name('classroom.quiz');
    Route::post('/classroom/reaction/{type}/{id}', [Professor\ClassroomController::class, 'toggleReaction'])->name('classroom.reaction');
    
    Route::get('/emploi-du-temps', [Professor\ScheduleController::class, 'index'])->name('schedule');
    Route::get('/reservations', [Professor\ReservationController::class, 'index'])->name('reservations.index');
    Route::post('/reservations', [Professor\ReservationController::class, 'store'])->name('reservations.store');
    Route::delete('/reservations/{reservation}', [Professor\ReservationController::class, 'destroy'])->name('reservations.destroy');
    Route::get('/demandes', [Professor\AdminRequestController::class, 'index'])->name('requests.index');
    Route::get('/demandes/nouvelle/{type}', [Professor\AdminRequestController::class, 'create'])->name('requests.create');
    Route::post('/demandes', [Professor\AdminRequestController::class, 'store'])->name('requests.store');
    Route::get('/demandes/{adminRequest}/telecharger', [Professor\AdminRequestController::class, 'download'])->name('requests.download');

    // Soutenances
    Route::get('/soutenances', [Professor\SoutenanceController::class, 'index'])->name('soutenances.index');
    Route::post('/soutenances', [Professor\SoutenanceController::class, 'store'])->name('soutenances.store');

    // Bibliothèque numérique
    Route::get('/bibliotheque', [Professor\LibraryController::class, 'index'])->name('library.index');
    Route::post('/bibliotheque/favoris', [Professor\LibraryController::class, 'toggleFavorite'])->name('library.favorite');

    // Rapports exportables
    Route::get('/rapports', [Professor\ReportController::class, 'index'])->name('reports.index');
    Route::post('/rapports/generer', [Professor\ReportController::class, 'generate'])->name('reports.generate');

    // Banque de questions
    Route::get('/banque-questions', [Professor\QuestionBankController::class, 'index'])->name('question-bank.index');
    Route::post('/banque-questions', [Professor\QuestionBankController::class, 'store'])->name('question-bank.store');
    Route::delete('/banque-questions', [Professor\QuestionBankController::class, 'destroy'])->name('question-bank.destroy');

    // Copilote IA du Professeur
    Route::get('/copilote-ia', [Professor\AiCopilotController::class, 'index'])->name('ai-copilot.index');
    Route::post('/copilote-ia/generer', [Professor\AiCopilotController::class, 'generate'])->name('ai-copilot.generate');

    // Centre de workflow
    Route::get('/workflow', [Professor\WorkflowController::class, 'index'])->name('workflow.index');
    Route::get('/workflow/nouveau', [Professor\WorkflowController::class, 'create'])->name('workflow.create');
    Route::post('/workflow', [Professor\WorkflowController::class, 'store'])->name('workflow.store');
    Route::get('/workflow/{workflowDocument}', [Professor\WorkflowController::class, 'show'])->name('workflow.show');
    Route::get('/workflow/{workflowDocument}/telecharger', [Professor\WorkflowController::class, 'download'])->name('workflow.download');

    // Messagerie interne
    Route::get('/messagerie', [Professor\MessagingController::class, 'index'])->name('messaging.index');
    Route::post('/messagerie/envoyer', [Professor\MessagingController::class, 'send'])->name('messaging.send');
    Route::post('/messagerie/broadcast', [Professor\MessagingController::class, 'broadcast'])->name('messaging.broadcast');

    // Gestion des examens
    Route::get('/examens', [Professor\ExamController::class, 'index'])->name('exams.index');
    Route::get('/examens/{module}/emargement', [Professor\ExamController::class, 'emargement'])->name('exams.emargement');

    // Recherche scientifique
    Route::get('/recherche', [Professor\ResearchController::class, 'index'])->name('research.index');
    Route::post('/recherche/publications', [Professor\ResearchController::class, 'storePublication'])->name('research.publication.store');
    Route::post('/recherche/projets', [Professor\ResearchController::class, 'storeProject'])->name('research.project.store');

    // Encadrement PFE/Mémoires
    Route::get('/encadrement', [Professor\SupervisionController::class, 'index'])->name('supervision.index');

    // Portefeuille numérique
    Route::get('/portfolio', [Professor\PortfolioController::class, 'index'])->name('portfolio.index');

    // Statistiques pédagogiques
    Route::get('/statistiques', [Professor\StatisticsController::class, 'index'])->name('statistics.index');
});

Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');
    
    // Account Approvals
    Route::get('/approbations', [Admin\ApprovalController::class, 'index'])->name('approvals.index');
    Route::post('/approbations/{user}/approuver', [Admin\ApprovalController::class, 'approve'])->name('approvals.approve');
    Route::post('/approbations/{user}/rejeter', [Admin\ApprovalController::class, 'reject'])->name('approvals.reject');

    Route::get('/utilisateurs', [Admin\UserController::class, 'index'])->name('users.index');
    Route::get('/utilisateurs/nouveau', [Admin\UserController::class, 'create'])->name('users.create');
    Route::post('/utilisateurs', [Admin\UserController::class, 'store'])->name('users.store');
    Route::get('/utilisateurs/{user}', [Admin\UserController::class, 'show'])->name('users.show');
    Route::get('/utilisateurs/{user}/modifier', [Admin\UserController::class, 'edit'])->name('users.edit');
    Route::put('/utilisateurs/{user}', [Admin\UserController::class, 'update'])->name('users.update');
    Route::delete('/utilisateurs/{user}', [Admin\UserController::class, 'destroy'])->name('users.destroy');
    Route::get('/filieres', [Admin\ResourceController::class, 'filieres'])->name('filieres');
    Route::post('/filieres', [Admin\ResourceController::class, 'storeFiliere'])->name('filieres.store');
    Route::get('/filieres/{filiere}/modifier', [Admin\ResourceController::class, 'editFiliere'])->name('filieres.edit');
    Route::put('/filieres/{filiere}', [Admin\ResourceController::class, 'updateFiliere'])->name('filieres.update');
    Route::delete('/filieres/{filiere}', [Admin\ResourceController::class, 'destroyFiliere'])->name('filieres.destroy');
    Route::get('/filieres/{filiere}/affecter-etudiants', [Admin\ResourceController::class, 'affectStudentsForm'])->name('filieres.affect');
    Route::post('/filieres/{filiere}/affecter-etudiants', [Admin\ResourceController::class, 'affectStudents'])->name('filieres.affect.store');
    Route::get('/groupes', [Admin\ResourceController::class, 'groups'])->name('groups');
    Route::post('/groupes', [Admin\ResourceController::class, 'storeGroup'])->name('groups.store');
    Route::get('/groupes/{group}/modifier', [Admin\ResourceController::class, 'editGroup'])->name('groups.edit');
    Route::put('/groupes/{group}', [Admin\ResourceController::class, 'updateGroup'])->name('groups.update');
    Route::delete('/groupes/{group}', [Admin\ResourceController::class, 'destroyGroup'])->name('groups.destroy');
    Route::get('/groupes/{group}/affectation', [Admin\ResourceController::class, 'affectGroupStudentsForm'])->name('groups.affect');
    Route::post('/groupes/{group}/affectation', [Admin\ResourceController::class, 'affectGroupStudents'])->name('groups.affect.store');
    Route::get('/modules', [Admin\ResourceController::class, 'modules'])->name('modules');
    Route::post('/modules', [Admin\ResourceController::class, 'storeModule'])->name('modules.store');
    Route::get('/modules/{module}/modifier', [Admin\ResourceController::class, 'editModule'])->name('modules.edit');
    Route::put('/modules/{module}', [Admin\ResourceController::class, 'updateModule'])->name('modules.update');
    Route::delete('/modules/{module}', [Admin\ResourceController::class, 'destroyModule'])->name('modules.destroy');
    Route::get('/modules/{module}/affectation', [Admin\ResourceController::class, 'affectProfessorsForm'])->name('modules.affect');
    Route::post('/modules/{module}/affectation', [Admin\ResourceController::class, 'affectProfessors'])->name('modules.affect.store');
    Route::get('/salles', [Admin\ResourceController::class, 'rooms'])->name('rooms');
    Route::post('/salles', [Admin\ResourceController::class, 'storeRoom'])->name('rooms.store');
    Route::get('/notes', [Admin\GradeController::class, 'index'])->name('grades.index');
    Route::post('/notes/creer', [Admin\GradeController::class, 'store'])->name('grades.store');
    Route::patch('/notes/{grade}', [Admin\GradeController::class, 'update'])->name('grades.update');
    Route::post('/notes/{grade}/valider', [Admin\GradeController::class, 'validateGrade'])->name('grades.validate');
    Route::get('/notes/historique', [Admin\GradeController::class, 'history'])->name('grades.history');
    Route::get('/notes/classement', [Admin\GradeController::class, 'ranking'])->name('grades.ranking');
    Route::get('/notes/ia-analyse', [Admin\GradeController::class, 'aiPerformanceAnalysis'])->name('grades.ia-analyse');
    Route::get('/notes/export/pdf', [Admin\GradeController::class, 'exportPdf'])->name('grades.export.pdf');
    Route::get('/notes/export/excel', [Admin\GradeController::class, 'exportExcel'])->name('grades.export.excel');
    Route::get('/absences', [Admin\AbsenceController::class, 'index'])->name('absences.index');
    Route::post('/absences', [Admin\AbsenceController::class, 'store'])->name('absences.store');
    Route::get('/absences/scanner', [Admin\AbsenceController::class, 'scanner'])->name('absences.scanner');
    Route::post('/absences/scanner/scan', [Admin\AbsenceController::class, 'scanQr'])->name('absences.scan');
    Route::get('/absences/statistiques', [Admin\AbsenceController::class, 'statistics'])->name('absences.statistics');
    Route::post('/absences/{absence}/notify', [Admin\AbsenceController::class, 'notifyParents'])->name('absences.notify');
    Route::get('/justificatifs', [Admin\AbsenceController::class, 'justifications'])->name('justifications');
    Route::post('/justificatifs/{justification}/{action}', [Admin\AbsenceController::class, 'reviewJustification'])->name('justifications.review');
    Route::get('/cahiers-textes', [Admin\LessonLogController::class, 'index'])->name('lesson-logs.index');
    Route::get('/emploi-du-temps', [Admin\ScheduleController::class, 'index'])->name('schedules.index');
    Route::post('/emploi-du-temps', [Admin\ScheduleController::class, 'store'])->name('schedules.store');
    Route::delete('/emploi-du-temps/{schedule}', [Admin\ScheduleController::class, 'destroy'])->name('schedules.destroy');
    Route::get('/reservations', [Admin\ReservationController::class, 'index'])->name('reservations.index');
    Route::post('/reservations', [Admin\ReservationController::class, 'store'])->name('reservations.store');
    Route::delete('/reservations/{reservation}', [Admin\ReservationController::class, 'destroy'])->name('reservations.destroy');
    Route::get('/demandes', [Admin\AdminRequestController::class, 'index'])->name('requests.index');
    Route::post('/demandes/{adminRequest}/approuver', [Admin\AdminRequestController::class, 'approve'])->name('requests.approve');
    Route::post('/demandes/{adminRequest}/refuser', [Admin\AdminRequestController::class, 'reject'])->name('requests.reject');

    // Centre de workflow admin
    Route::get('/workflow', [Admin\WorkflowController::class, 'index'])->name('workflow.index');
    Route::get('/workflow/{workflowDocument}', [Admin\WorkflowController::class, 'show'])->name('workflow.show');
    Route::post('/workflow/{workflowDocument}/approuver', [Admin\WorkflowController::class, 'approve'])->name('workflow.approve');
    Route::post('/workflow/{workflowDocument}/rejeter', [Admin\WorkflowController::class, 'reject'])->name('workflow.reject');
    Route::post('/workflow/{workflowDocument}/archiver', [Admin\WorkflowController::class, 'archive'])->name('workflow.archive');
    Route::get('/workflow/{workflowDocument}/telecharger', [Admin\WorkflowController::class, 'download'])->name('workflow.download');

    // Cartes d'identification
    Route::get('/cartes-id', [Admin\IdCardAdminController::class, 'index'])->name('id-cards.index');
    Route::get('/cartes-id/{user}/telecharger', [Admin\IdCardAdminController::class, 'download'])->name('id-cards.download');
    Route::post('/cartes-id/{user}/regenerer', [Admin\IdCardAdminController::class, 'regenerate'])->name('id-cards.regenerate');
    Route::post('/cartes-id/regenerer-tout', [Admin\IdCardAdminController::class, 'regenerateAll'])->name('id-cards.regenerate-all');
    Route::post('/cartes-id/{user}/desactiver', [Admin\IdCardAdminController::class, 'deactivate'])->name('id-cards.deactivate');
    Route::post('/cartes-id/{user}/activer', [Admin\IdCardAdminController::class, 'activate'])->name('id-cards.activate');

    // Portail Premium d'Administration
    Route::get('/premium', [Admin\PremiumController::class, 'index'])->name('premium.index');
    Route::post('/premium/action', [Admin\PremiumController::class, 'action'])->name('premium.action');
    Route::post('/premium/ai-chat', [Admin\PremiumController::class, 'aiChat'])->name('premium.ai-chat');

    // Centre de Décision Intelligent (Smart Center)
    Route::get('/smart-center', [Admin\SmartCenterController::class, 'index'])->name('smart-center.index');
    Route::post('/smart-center/simulate', [Admin\SmartCenterController::class, 'simulate'])->name('smart-center.simulate');
});
Route::get('/academique', [AcademicController::class, 'index'])->name('academic.index');

// Vérification publique des documents workflow
Route::get('/workflow/verify/{hash}', [Admin\WorkflowController::class, 'verify'])->name('workflow.verify');
