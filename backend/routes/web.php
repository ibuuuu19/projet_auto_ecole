<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Broadcast;
use App\Models\Client;
use App\Models\Voiture; 
use App\Http\Controllers\Admin\AdminContactController;
use App\Http\Controllers\Auth\{GoogleAuthController, SocialAuthController, AuthenticatedSessionController, RegisteredUserController};
use App\Http\Controllers\{
    HomeController,
    DashboardController,
    UserDashboardController,
    AdminDashboardController,
    CodeCourseController,
    ExerciseCodeController,
    PrincipalAdminDashboardController,
    PrincipalAdminController,
    PythonServiceController,
    ContratController,
    ImportHistoriqueController,
    VoitureController,
    ClientController,
    DevisController,
    FinanceController,
    AlerteContratController,
    FavorisController,
    ContactController,
    PrincipalSettingsController,
    ProfileController,
    AiAssistantController,
    PrincipalUserController,
    UserController,
    PrevisionVoitureController,
    FactureController
};
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| ROUTES PUBLIQUES
|--------------------------------------------------------------------------
*/

// Home
Route::middleware('track.visitor')->group(function () {
    Route::get('/', fn () => view('welcome'))->name('home');

    Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');

    Route::get('/voitures', [VoitureController::class, 'index'])->name('voitures.index');
    Route::get('/voitures/{id}', [VoitureController::class, 'show'])
        ->whereNumber('id')
        ->name('voitures.show');
    Route::get('/voitures/{id}/fiche-technique', [VoitureController::class, 'ficheTechnique'])->name('voitures.fiche_technique');

    Route::get('/voitures-disponibles', [VoitureController::class, 'voituresDisponibles'])->name('voitures.disponibles');
    Route::get('/voitures-louees', [VoitureController::class, 'voituresLouees'])->name('voitures.louees');
    Route::get('/voitures-maintenance', [VoitureController::class, 'voituresMaintenance'])->name('voitures.maintenance');

    Route::get('/a-propos', fn () => view('pages.about'));
    Route::get('/termes', fn () => view('pages.termes'))->name('termes');
    Route::get('/politique-confidentialite', function () {
        return view('pages.politique-confidentialite');
    })->name('politique-confidentialite');
    Route::get('/mentions-legales', function () {
        return view('pages.mentions-legales');
    })->name('mentions-legales');

    Route::resource('devis', DevisController::class)->only(['index', 'show', 'create', 'store']);
});


// Formulaire de login
Route::get('/login', [AuthenticatedSessionController::class, 'create'])
    ->name('login');
// Soumission du formulaire
Route::post('/login', [AuthenticatedSessionController::class, 'store'])
    ->name('login.store');
    
// resumé
Route::get('/devis/resume/{contrat_id}', [DevisController::class, 'summary'])
     ->name('devis.summary');
Route::get('/devis/summary/{contrat_id}', [DevisController::class, 'summary'])
    ->name('devis.summary');
Route::delete('/devis/{devis}', [DevisController::class, 'destroy'])->name('devis.destroy');

    
// Formulaire de changement de mot de passe
Route::get('/profile/password', function () {
    return view('profile.password');
})->name('profile.password');
    // Formulaire d'inscription
Route::get('/register', [RegisteredUserController::class, 'create'])
    ->name('register');
// Soumission du formulaire
Route::post('/register', [RegisteredUserController::class, 'store'])
    ->name('register.store');

// IA 
Route::post('/ai/chat', [AiAssistantController::class, 'chat'])->name('ai.chat');
Route::post('/ai/generate-contract', [AiAssistantController::class, 'generateContract'])->name('ai.generate.contract');

/*|--------------------------------------------------------------------------
| ROUTES PUBLIQUES - FINANCES
|--------------------------------------------------------------------------*/
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/finances', [FinanceController::class, 'index'])->name('finances.index');
});


// Déconnexion
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->name('logout');

// Contact
// 🤖 AI
Route::post('contacts/{contact}/ai-reply', [AdminContactController::class,'aiReply'])->name('admin.contacts.ai');

Route::delete('contacts/{contact}', [AdminContactController::class,'destroy'])->name('admin.contacts.destroy');

Route::get('/contacts/inbox', [AdminContactController::class, 'inbox'])->name('admin.contacts.inbox');
Route::get('/contacts', [AdminContactController::class,'index'])->name('admin.contacts.index');
Route::get('/contacts/{contact}', [AdminContactController::class,'show'])->name('admin.contacts.show');
Route::post('/contacts/{contact}/reply', [AdminContactController::class,'reply'])->name('admin.contacts.reply');
Route::get('/contacts/{contact}/ai', [AdminContactController::class,'aiReply'])->name('admin.contacts.ai');
Route::post('/contact', [ContactController::class, 'send'])->middleware('throttle:5,1')->name('contact.send');

// Paiements devis
Route::post('/devis/payments/wave/checkout', [DevisController::class, 'waveCheckout'])
    ->name('devis.payments.wave');
Route::post('/devis/payments/omoney/launch', [DevisController::class, 'orangeMoneyLaunch'])
    ->name('devis.payments.omoney');


// photo 
Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])
     ->middleware(['auth']) // assure que l'utilisateur est connecté
     ->name('profile.updatePhoto');
// avatar
Route::patch('/profile/avatar', [ProfileController::class, 'updateAvatar'])
     ->middleware(['auth']) // assure que l'utilisateur est connecté
     ->name('profile.avatar');
     
// Langue
Route::get('/lang/{locale}', function ($locale) {
    if (!in_array($locale, ['fr','wo', 'en'])) abort(400);
    session(['locale' => $locale]);
    return back();
})->name('lang.switch');

/*
|--------------------------------------------------------------------------
| AUTHENTIFICATION & SOCIAL LOGIN
|--------------------------------------------------------------------------
*/

// Google OAuth
Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback']);

// Apple & Microsoft
Route::get('/auth/{provider}', [SocialAuthController::class, 'redirect'])
    ->whereIn('provider', ['google','microsoft','apple'])
    ->name('oauth.redirect');
Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'callback'])
    ->whereIn('provider', ['google','microsoft','apple'])
    ->name('oauth.callback');

/*
|--------------------------------------------------------------------------
| PRÉVISIONS (Public + Auth)
|--------------------------------------------------------------------------
*/
Route::middleware('track.visitor')->prefix('previsions')->name('previsions.')->group(function () {
    Route::get('/', [PrevisionVoitureController::class, 'index'])->name('index');
    Route::match(['get','post'], '/prevision', [PrevisionVoitureController::class, 'prevision'])->name('prevision');
    Route::get('/disponibles', [PrevisionVoitureController::class, 'voituresDisponibles'])->name('disponibles');
    Route::get('/{id}', [PrevisionVoitureController::class, 'show'])->name('show');
});

/*
|--------------------------------------------------------------------------
| ROUTES AUTHENTIFIÉES
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/cours-code', [CodeCourseController::class, 'index'])->name('code-course.index');
    Route::get('/cours-code/media/{index}', [CodeCourseController::class, 'media'])
        ->whereNumber('index')
        ->name('code-course.media');
    Route::post('/cours-code/access/{user}/grant', [CodeCourseController::class, 'grant'])->name('code-course.grant');
    Route::delete('/cours-code/access/{user}/revoke', [CodeCourseController::class, 'revoke'])->name('code-course.revoke');

    Route::get('/exercices-code', [ExerciseCodeController::class, 'index'])->name('exercise-code.index');
    Route::post('/exercices-code/{series}/submit', [ExerciseCodeController::class, 'submit'])
        ->where('series', 'B[0-9]+')
        ->name('exercise-code.submit');
    Route::get('/exercices-code/media/{series}/{page}', [ExerciseCodeController::class, 'media'])
        ->where('series', 'B[0-9]+')
        ->whereNumber('page')
        ->name('exercise-code.media');

    // Dashboard unique
    Route::get('/dashboard', function () {
        $user = auth()->user();
        if ($user->is_principal_admin) return redirect()->route('principal.dashboard');
        if ($user->is_admin) return redirect()->route('admin.dashboard');
        return redirect()->route('user.dashboard');
    })->name('dashboard');

    
    // retour
    Route::post('/contrats/{contrat}/retour', [ContratController::class, 'retour'])
    ->name('contrats.retour');
    
    // devis converti
    Route::post('/devis/{devis}/convert', [DevisController::class, 'convert'])
    ->name('devis.convert');
    // devis accept
    Route::post('/devis/{id}/accept', [DevisController::class, 'accept'])
    ->name('devis.accept');
    // devis reject
    Route::post('/devis/{id}/reject', [DevisController::class, 'reject'])
    ->name('devis.reject');

    // Notifications lues
    Route::post('/notifications/read', function () {
    auth()->user()->unreadNotifications->markAsRead();
    return back();
    })->middleware('auth')->name('notifications.read');

    // Lire une notification spécifique
    Route::post('/notifications/{id}/read', function ($id) {
        auth()->user()
            ->unreadNotifications()
            ->where('id', $id)
            ->update(['read_at' => now()]);

        return back();
    })->name('notifications.read.one');

    // Broadcast channels
    Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
        return (int) $user->id === (int) $id;
    });
    Route::get('/notifications/unread-count', function () {
    return response()->json([
        'count' => auth()->user()->unreadNotifications()->count(),
        'new'   => auth()->user()->unreadNotifications()->exists(),
    ]);
    })->middleware('auth');


    
    // Import historique seul accessible aux admins
    Route::middleware(['auth', 'admin'])->prefix('import')->name('import.historique.')->group(function () {
        Route::get ('historique',          [ImportHistoriqueController::class, 'index'])           ->name('index');
        Route::post('historique',          [ImportHistoriqueController::class, 'store'])           ->name('store');
        Route::post('historique/train',    [ImportHistoriqueController::class, 'trainModel'])      ->name('train');
        Route::get ('historique/template', [ImportHistoriqueController::class, 'downloadTemplate'])->name('template');
        Route::get ('historique/export/workbook',     [ImportHistoriqueController::class, 'downloadAnalysisWorkbook'])   ->name('dataset.workbook');
        Route::get ('historique/export/contrats-csv', [ImportHistoriqueController::class, 'downloadContractsDatasetCsv'])->name('dataset.contrats');
        Route::get ('historique/export/devis-csv',    [ImportHistoriqueController::class, 'downloadDevisDatasetCsv'])    ->name('dataset.devis');
    });

    // ── NOUVELLES ROUTES ── //
    Route::middleware(['auth'])->group(function () {

    Route::get('/factures', [FactureController::class, 'index'])->name('factures.index');
    Route::get('/factures/create', [FactureController::class, 'create'])->name('factures.create');
    Route::post('/factures', [FactureController::class, 'store'])->name('factures.store');
    Route::get('/factures/{facture}', [FactureController::class, 'show'])->name('factures.show');
         // ✅ Correct (synchrone — exporte + copie + retourne les stats)
        Route::post('contrats/export-ml', [ImportHistoriqueController::class, 'exportAndSync'])->name('contrats.export-ml');
        // Status de l'export (polling AJAX)
        Route::get ('ml/export-status',    [ImportHistoriqueController::class, 'exportStatus'])     ->name('ml.export-status');
        // Prédictions ML
        Route::post('api/ml/predict',      [ImportHistoriqueController::class, 'getPredictions'])   ->name('ml.predict');

        Route::get('/ml/predict', [ImportHistoriqueController::class, 'getPredictions'])->name('ml.predict');
        Route::get('/ml/status', [ImportHistoriqueController::class, 'exportStatus'])->name('ml.status');
    });
    
   # Check profile photo
   Route::get('/check-profile-photo', function () {
    $u = \App\Models\User::where('email', 'contact@fagaru.com')->first();
    return [
        'profile_photo' => $u?->profile_photo,
        'exists_public' => $u && $u->profile_photo ? file_exists(public_path($u->profile_photo)) : false,
        'auth_profile_photo' => auth()->user()?->profile_photo,
    ];
    });

    // Favoris
    Route::post('/favoris/{voiture}/toggle', [FavorisController::class, 'toggle'])->name('favoris.toggle');
    Route::get('/mes-favoris', [FavorisController::class, 'index'])->name('favoris.index');

    
    // Dashboard utilisateur
    Route::get('/user/dashboard', [UserDashboardController::class, 'dashboard'])->name('user.dashboard');

    // Profil
    Route::get('/profile/password', [ProfileController::class, 'showPasswordForm'])->name('profile.password');
    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'index'])->name('index');
        Route::get('/show', [ProfileController::class, 'show'])->name('show');
        Route::get('/edit', [ProfileController::class, 'edit'])->name('edit');
        Route::match(['put','patch'], '/', [ProfileController::class, 'update'])->name('update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
    });

    // Alertes contrats
    Route::prefix('alertes')->name('alertes.')->group(function () {
        Route::post('/check', [AlerteContratController::class, 'checkAndGenerateAlerts'])->name('check');
        Route::get('/', [AlerteContratController::class, 'index'])->name('index');
        Route::post('/{alerte}/mark-as-read', [AlerteContratController::class, 'markAsRead'])->name('markAsRead');
        Route::delete('/{alerte}', [AlerteContratController::class, 'destroy'])->name('destroy');
    });

    
    // Contrats
    Route::get('/contrats', [ContratController::class, 'index'])->name('contrats.index');
    Route::get('/contrats/create', [ContratController::class, 'create'])->name('contrats.create');
    Route::post('/contrats', [ContratController::class, 'store'])->name('contrats.store');
    Route::get('/contrats/{contrat}', [ContratController::class, 'show'])->name('contrats.show');
    Route::get('/contrats/{contrat}/edit', [ContratController::class, 'edit'])->name('contrats.edit');
    Route::put('/contrats/{contrat}', [ContratController::class, 'update'])->name('contrats.update');
    Route::delete('/contrats/{contrat}', [ContratController::class, 'destroy'])->name('contrats.destroy');

    Route::get('/contrats/{contrat}/pdf', [ContratController::class, 'generatePdf'])->name('contrats.pdf');
    Route::get('/contrats/{contrat}/download', [ContratController::class, 'download'])->name('contrats.download');
    Route::get('/contrats/available-voitures', [ContratController::class, 'availableVoitures'])
     ->name('contrats.available');
    Route::get('/contrats/available', [ContratController::class, 'availableVoitures'])
     ->name('contrats.available');
     // Réactiver un contrat
    Route::post('/contrats/{contrat}/reactiver', 
    [ContratController::class, 'reactiver']
    )->name('contrats.reactiver');

    // Génération de contrat via IA
    Route::post('/contrats/{contrat}/generate-ia', 
    [ContratController::class, 'generateIA']
    )->name('contrats.generateIA');



    // Python service
    Route::get('/python-test', [PythonServiceController::class, 'run'])->name('python.test');

});

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminDashboardController::class, 'dashboard'])->name('dashboard');
     
    // Voitures
    Route::resource('voitures', VoitureController::class);
   
    // Clients & Users
    Route::resource('clients', ClientController::class);
    Route::resource('users', UserController::class);

    
    Route::get('/contacts/inbox', [AdminContactController::class, 'inbox'])->name('admin.contacts.inbox');
    Route::get('/contacts', [AdminContactController::class,'index'])->name('admin.contacts.index');
    Route::get('/contacts/{contact}', [AdminContactController::class,'show'])->name('admin.contacts.show');
    Route::post('/contacts/{contact}/reply', [AdminContactController::class,'reply'])->name('admin.contacts.reply');
    Route::get('/contacts/{contact}/ai', [AdminContactController::class,'aiReply'])->name('admin.contacts.ai');
    Route::delete('/contacts/{contact}', [AdminContactController::class,'destroy'])->name('admin.contacts.destroy');
        
    // Prévisions
    Route::get('/previsions/voitures', [PrevisionVoitureController::class, 'index'])->name('previsions.voitures');

    // Devis admin
    Route::get('/devis', [DevisController::class, 'index'])->name('devis.index');
    Route::get('/devis/{devis}', [DevisController::class, 'show'])->name('devis.show');
    Route::delete('/devis/{devis}', [DevisController::class, 'destroy'])->name('devis.destroy');
});

/*
|--------------------------------------------------------------------------
| PRINCIPAL ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('principal')->name('principal.')->group(function () {

    Route::get('/dashboard', [PrincipalAdminDashboardController::class, 'dashboard'])->name('dashboard');
    
    // Finances
    Route::get('/finances', [FinanceController::class, 'index'])->name('finances.index');

    //devis delete
    Route::delete('/devis/{devis}', [DevisController::class, 'destroy'])->name('devis.destroy');

    // Admins
    Route::resource('admins', PrincipalAdminController::class)->except(['show']);

    // Users
    Route::get('/users', [PrincipalUserController::class, 'index'])->name('users.index');
    


    // Settings
    Route::get('/settings', [PrincipalSettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings', [PrincipalSettingsController::class, 'update'])->name('settings.update');

    // Contrats
    Route::resource('contrats', ContratController::class);
});

/*
|--------------------------------------------------------------------------
| SUPER ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','super.admin'])->prefix('super-admin')->name('super.admin.')->group(function () {

    Route::resource('/', PrincipalAdminController::class);
    Route::get('/users', [PrincipalUserController::class, 'index'])->name('users.index');
    Route::get('/favoris-clients', [FavorisController::class, 'adminIndex'])->name('favorites.index');
    Route::get('/finances', [FinanceController::class, 'index'])->name('finances.index');
    Route::delete('/devis/{devis}', [DevisController::class, 'destroy'])->name('devis.destroy');

});
