<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Contrôleurs
// use App\Http\Controllers\UtilisateurController; // Contrôleur non existant
use App\Http\Controllers\Admin\AdminUserController;
// use App\Http\Controllers\Admin\AdminSalleController; // Contrôleur non existant
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\EquipmentController;
use App\Http\Controllers\User\UserReservationController;
use App\Http\Controllers\Users\ProfileController;
use App\Http\Controllers\CustomAuthController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\ReservationController;
use App\Http\Controllers\User\RoomController as UserRoomController;
use App\Http\Controllers\TranslationController;




// Page d'accueil
Route::get('/', function () {
    return view('home');
})->name('welcome');

// Auth par défaut (login, register, etc.)
Auth::routes();

// Utilisateurs (ressource protégée par auth)
    // Route::resource('utilisateurs', UtilisateurController::class)->middleware('auth'); // Contrôleur non existant

// Dashboard général (après login)
Route::get('/dashboard', function () {
    return view('admin.dashboard');
})->name('dashboard')->middleware('auth');

// Déconnexion utilisateur (utilisation de LoginController)
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

// Routes pour l'admin (avec protection middleware 'auth' + 'is_admin')
Route::prefix('admin')->name('admin.')->middleware(['auth', 'is_admin'])->group(function () {
    Route::resource('users', AdminUserController::class);
    Route::resource('salles', AdminSalleController::class);
    Route::resource('equipments', EquipmentController::class);
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
});

// Redirection après login (si tu utilises le home classique)
Route::get('/home', [HomeController::class, 'index'])->name('home');

// Vue de connexion personnalisée (facultatif si tu utilises le système par défaut de Laravel)
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

Route::get('/auth', function () {
    return view('auth');
})->name('auth');



// Affiche formulaire login
Route::get('/login', function () {
    return view('login');
})->name('login');

// Traitement login
Route::post('/login', [CustomAuthController::class, 'login'])->name('login.custom');

// Affiche formulaire register
Route::get('/register', function () {
    return view('register');
})->name('register');

// Traitement register
Route::post('/register', [CustomAuthController::class, 'register'])->name('register.custom');

Route::post('/register', [RegisterController::class, 'customRegister'])->name('register.custom');


Route::middleware(['auth'])->group(function () {
    Route::get('admin/dashboard', [DashboardController::class, 'dashboard'])->name('admin.dashboard');
});


Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('/rooms', AdminRoomController::class); // CRUD complet admin
    // autres routes admin
});
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('rooms', RoomController::class);
    });



    // Route::resource('utilisateurs', UtilisateurController::class); // Contrôleur non existant
    // Si tu veux aussi gérer les salles :
    Route::resource('rooms', App\Http\Controllers\Admin\RoomController::class);

Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('users', AdminUserController::class);
    Route::resource('salles', AdminSalleController::class);
    Route::resource('rooms', RoomController::class);
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'is_admin'])->group(function () {
    Route::get('/reservations', [ReservationController::class, 'index'])->name('reservations.index');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'is_admin'])->group(function () {
    // ... autres routes admin

    Route::patch('/reservations/{reservation}/status', [ReservationController::class, 'updateStatus'])->name('reservations.updateStatus');
});
use App\Http\Controllers\User\DashboardController; // bien importer le contrôleur

// Route dashboard utilisateur (redirection après login)
Route::middleware(['auth'])->get('/users/dashboard', [DashboardController::class, 'index'])->name('users.dashboard');



Route::prefix('users')->middleware(['auth'])->name('user.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/room', [RoomController::class, 'show'])->name('rooms.index');
    
});


// Dashboard admin
Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
});

Route::get('/admin/dashboard', [AdminDashboardController::class, 'dashboard'])->name('admin.dashboard');

use App\Http\Controllers\Admin\HistoriqueController;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/historiques', [HistoriqueController::class, 'index'])->name('historique.index');
});
Route::get('/admin/historiques', [App\Http\Controllers\Admin\HistoriqueController::class, 'index'])->name('admin.historique.index');
Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('reports', [App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
});
use App\Http\Controllers\Admin\ReportController;

Route::prefix('admin')->name('admin.')->middleware(['auth', 'is_admin'])->group(function () {
    // Tableau de bord
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // reports
    Route::get('/reports', [reportController::class, 'index'])->name('reports.index');
    Route::get('/reports/generate', [reportController::class, 'generate'])->name('reports.generate');
    Route::post('/reports', [reportController::class, 'store'])->name('reports.store');
    Route::get('/reports/download/{id}', [reportController::class, 'download'])->name('reports.download');
});

Route::get('/users/room/show', function () {
    $user = auth()->user();
    $salle = $user->last_viewed_salle; // exemple, à adapter
    return 'Page de la salle : ' . ($salle ? $salle->nom : 'aucune salle trouvée');
})->name('users.room.show');
Route::get('/users/room', [RoomController::class, 'index'])->name('users.room.indexe');



Route::middleware(['auth'])->prefix('users')->name('users.')->group(function () {
    Route::get('room', [RoomController::class, 'index'])->name('room.indexe');
});


Route::middleware(['auth'])->prefix('users')->name('user.')->group(function () {
    Route::get('/reservations', [userReservationController::class, 'index'])->name('reservations.index');
});



Route::get('/users/room/indexe', [RoomController::class, 'index'])->name('users.room.indexe');



Route::middleware(['auth'])->group(function () {
    Route::get('reservations/create/{roomId}', [UserReservationController::class, 'create'])->name('users.reservations.create');
    Route::post('reservations/store', [UserReservationController::class, 'store'])->name('reservations.store');


});

Route::middleware(['auth'])->group(function () {
    Route::get('/users/reservations', [UserReservationController::class, 'index'])->name('users.reservations.index');
});

Route::middleware(['auth'])->prefix('users')->name('users.')->group(function () {
    Route::get('/reservations', [UserReservationController::class, 'index'])->name('reservations.index');
});


// Routes pour les utilisateurs (profil, réservations, etc.)
Route::middleware(['auth'])->prefix('users')->name('users.')->group(function () {
    // Profil utilisateur
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    
    // Réservations utilisateur
    Route::get('/reservations', [UserReservationController::class, 'index'])->name('reservations.index');
    Route::get('/reservations/create/{roomId}', [UserReservationController::class, 'create'])->name('reservations.create');
    Route::post('/reservations/store', [UserReservationController::class, 'store'])->name('reservations.store');
    Route::get('/reservations/{id}', [UserReservationController::class, 'show'])->name('reservations.show');
    Route::patch('/reservations/{id}/annuler', [UserReservationController::class, 'annuler'])->name('reservations.annuler');
    
    // Salles utilisateur
    Route::get('/room', [UserRoomController::class, 'index'])->name('room.index');
    Route::get('/room/{room}', [UserRoomController::class, 'show'])->name('room.show');
    
    // Contact et feedback
    Route::get('/contact', [UserContactController::class, 'index'])->name('contact.index');
    Route::post('/contact', [UserContactController::class, 'store'])->name('contact.store');
    Route::get('/feedback', [FeedbackController::class, 'index'])->name('feedback.index');
    Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');
    
    // Notifications utilisateur
    Route::patch('/notifications/{id}/read', function ($id) {
        $notification = \App\Models\Notification::findOrFail($id);
        if ($notification->destinataire_id === auth()->id()) {
            $notification->update(['read_at' => now()]);
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false], 403);
    })->name('notifications.read');
});

use App\Http\Controllers\Admin\AdminReservationController;

Route::prefix('admin')->name('admin.')->middleware(['auth', 'is_admin'])->group(function () {
    Route::get('/reservations', [ReservationController::class, 'index'])->name('reservations.index');
    Route::patch('/reservations/{id}/status', [ReservationController::class, 'updateStatus'])->name('reservations.updateStatus');
    Route::get('/reservations/{id}', [ReservationController::class, 'show'])->name('reservations.show'); // <-- à ajouter
    
    // Routes pour l'inbox admin
    Route::get('/inbox', [\App\Http\Controllers\Admin\AdminInboxController::class, 'index'])->name('inbox.index');
    Route::get('/inbox/{id}', [\App\Http\Controllers\Admin\AdminInboxController::class, 'show'])->name('inbox.show');
    Route::post('/inbox/{id}/reply', [\App\Http\Controllers\Admin\AdminInboxController::class, 'reply'])->name('inbox.reply');
    
    // Route pour marquer une notification comme lue
    Route::patch('/notifications/{id}/read', function ($id) {
        $notification = \App\Models\Notification::findOrFail($id);
        if ($notification->destinataire_id === auth()->id()) {
            $notification->update(['read_at' => now()]);
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false], 403);
    })->name('notifications.read');
});

Route::get('lang/{locale}', function ($locale) {
    if (in_array($locale, ['fr', 'en'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('lang.switch');

use Illuminate\Support\Facades\Mail;
use App\Mail\TestMail;

Route::get('/test-mail', function () {
    Mail::to('widadlaassibi19@gmail.com')->send(new TestMail());
    return 'Mail envoyé !';
});

// Route de test pour créer une notification admin
Route::get('/test-notification-admin', function () {
    $admin = \App\Models\Utilisateur::where('is_admin', 1)->first();
    if ($admin) {
        \App\Models\Notification::create([
            'type' => 'test_notification_admin',
            'message' => 'Ceci est une notification de test pour l\'admin.',
            'destinataire_id' => $admin->id,
            'date_envoi' => now()->toDateString(),
        ]);
        return 'Notification de test créée pour l\'admin ID: ' . $admin->id;
    }
    return 'Aucun admin trouvé';
});

// Route de test pour créer une notification utilisateur
Route::get('/test-notification-user', function () {
    $user = \App\Models\Utilisateur::where('is_admin', 0)->first();
    if ($user) {
        \App\Models\Notification::create([
            'type' => 'test_notification_user',
            'message' => 'Ceci est une notification de test pour l\'utilisateur.',
            'destinataire_id' => $user->id,
            'date_envoi' => now()->toDateString(),
        ]);
        return 'Notification de test créée pour l\'utilisateur ID: ' . $user->id;
    }
    return 'Aucun utilisateur trouvé';
});

// Route de test pour vérifier l'accès au profil
Route::get('/test-profile-access', function () {
    if (auth()->check()) {
        $user = auth()->user();
        return "Utilisateur connecté : {$user->nom} {$user->prenom} (ID: {$user->id})<br>
                Route users.profile : " . route('users.profile') . "<br>
                Route users.profile.edit : " . route('users.profile.edit');
    }
    return 'Aucun utilisateur connecté';
});


Route::prefix('admin')->middleware(['auth', 'is_admin'])->group(function () {
    Route::get('reports', [ReportController::class, 'index'])->name('admin.reports.index');
    Route::get('reports/create', [ReportController::class, 'create'])->name('admin.reports.create');
    Route::post('reports/generate', [ReportController::class, 'generate'])->name('admin.reports.generate');
    Route::get('reports/{id}', [ReportController::class, 'show'])->name('admin.reports.show');
});


Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [RoomController::class, 'dashboard'])->name('users.dashboard');
});

Route::get('/users/room/{room}', [UserRoomController::class, 'show'])->name('users.room.show');

Route::get('/admin/historique', [HistoriqueController::class, 'index'])
     ->name('admin.historique.index');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('users.dashboard')->middleware(['auth']);

use App\Http\Controllers\CalendarController;

Route::get('/users/room', [UserRoomController::class, 'index'])->name('users.room.index');
use App\Http\Controllers\FeedbackController;

Route::get('/users/feedback', [FeedbackController::class, 'index'])->name('users.feedback.index');
Route::post('/users/feedback', [FeedbackController::class, 'store'])->name('users.feedback.store');

Route::prefix('users')->name('users.')->group(function () {
    Route::prefix('users')->name('users.')->group(function () {
        Route::patch('reservations/{id}/annuler', [UserReservationController::class, 'annuler'])->name('reservations.annuler');
    });
    });
    use App\Http\Controllers\Admin\UserController;


    Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
        Route::resource('users', UserController::class);
    });

    use App\Http\Controllers\Admin\StatistiqueController;

Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/statistiques', [StatistiqueController::class, 'index'])->name('statistiques.index');
});
Route::middleware(['auth', 'is_admin'])->prefix('admin')->group(function () {
    Route::get('/statistiques', [StatistiqueController::class, 'index'])->name('admin.statistiques.index');
});


Route::patch('/admin/reservations/{reservation}/update-statut', [ReservationController::class, 'updateStatut'])
->name('admin.reservations.updateStatut');
use App\Http\Controllers\Admin\AdminFeedbackController;

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth', 'is_admin']], function() {
    // ... other admin routes ...
    Route::get('/admin/feedbacks', [AdminFeedbackController::class, 'index'])->name('admin.feedbacks.index');
});

use Illuminate\Http\Request;

Route::post('/set-theme', function (Request $request) {
    $request->validate(['theme' => 'required|in:light,dark']);
    session(['theme' => $request->theme]);
    return response()->json(['success' => true]);
});

Route::post('/set-language', function (Request $request) {
    $request->validate(['language' => 'required|string']);
    session(['locale' => $request->language]);
    app()->setLocale($request->language);
    return response()->json(['success' => true]);
})->name('set-language');

Route::prefix('admin')->middleware(['auth', 'is_admin'])->group(function () {
    Route::get('/admin/feedbacks', [AdminFeedbackController::class, 'index'])->name('admin.feedback.index');
    Route::delete('/admin/feedbacks/{id}', [AdminFeedbackController::class, 'destroy'])->name('admin.feedback.destroy');
});
Route::middleware(['auth'])->group(function() {
    Route::get('/reservations/{id}', [UserReservationController::class, 'show'])->name('users.reservations.show');
    Route::patch('/reservations/{id}/annuler', [UserReservationController::class, 'annuler'])->name('users.reservations.annuler');
    
    // Route pour marquer une notification utilisateur comme lue
    Route::patch('/users/notifications/{id}/read', function ($id) {
        $notification = \App\Models\Notification::findOrFail($id);
        if ($notification->destinataire_id === auth()->id()) {
            $notification->update(['read_at' => now()]);
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false], 403);
    })->name('users.notifications.read');
});

// Routes Google Calendar
use App\Http\Controllers\GoogleAuthController;

Route::get('/formateur/google-auth', [GoogleAuthController::class, 'redirectToGoogle'])->name('google.auth');
Route::get('/formateur/google-auth/callback', [GoogleAuthController::class, 'handleGoogleCallback'])->name('google.callback');

// Route API pour vérifier la disponibilité d'une salle
Route::get('/api/check-room-availability/{salleId}/{date}', function($salleId, $date) {
    $existingReservation = \App\Models\Reservation::where('salle_id', $salleId)
        ->where('date_demande', $date)
        ->whereIn('statut', ['en attente', 'confirmée'])
        ->first();
    
    return response()->json([
        'available' => !$existingReservation,
        'message' => $existingReservation ? 'Cette salle est déjà réservée pour cette date.' : 'Salle disponible'
    ]);
})->middleware('auth');





// Pages statiques
Route::view('/about', 'about')->name('about');
Route::view('/fonctionalite', 'fonctionalite')->name('fonctionalite');
Route::view('/contact', 'contact')->name('contact');

Route::post('/api/translate', [TranslationController::class, 'translate'])->name('api.translate');

Route::middleware(['auth'])->prefix('users')->name('users.')->group(function () {
    Route::get('/contact', [\App\Http\Controllers\UserContactController::class, 'index'])->name('contact.index');
    Route::post('/contact', [\App\Http\Controllers\UserContactController::class, 'store'])->name('contact.store');
});

