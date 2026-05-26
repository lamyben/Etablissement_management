<?php

use App\Http\Controllers\admin_etab\DepartementController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\EtablissementController;
use App\Http\Controllers\FiliereController;
use App\Http\Controllers\NiveauController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\AnnonceController;
use App\Http\Controllers\ClubController;
use App\Http\Controllers\EmploiController;
use App\Http\Controllers\ExamenController;
use App\Http\Controllers\admin_etab\ProfesseurController;
use App\Http\Controllers\PartenairController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\ElementModuleController;
use App\Http\Controllers\admin_etab\HomeController;
use App\Http\Controllers\responsable_depart\HomeController as Responsable_departHomeController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\admin_etab\ProgrammeTypeController;
use App\Http\Controllers\AdminFiliere\FiliereController as AdminFiliereFiliereController;
use App\Models\Etablissement;

use App\Models\Module;
use Illuminate\Http\Request;

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\AccueilController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/




Route::get('/', [AccueilController::class, 'index'])->name('Accueil');
Route::get('/A propos', [AccueilController::class, 'Apropos'])->name('Apropos');
Route::get('/Contact', [AccueilController::class, 'Contact'])->name('Contact');
Route::get('/Services', [AccueilController::class, 'Services'])->name('Services');
Route::get('AnnonceDetail/{id}', [AccueilController::class, 'AnnonceDetail'])->name('AnnonceDetail');
Route::get('ClubDetail/{id}', [AccueilController::class, 'ClubDetail'])->name('ClubDetail');
Route::get('PartenairDetail/{id}', [AccueilController::class, 'PartenairDetail'])->name('PartenairDetail');




// Routes pour mot de passe oublié
Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');


Route::get('/login', [UserController::class, 'login'])->name('login');
Route::post('/cnx', [UserController::class, 'cnx'])->name('cnx');
Route::get('/test', [UserController::class, 'test'])->name('test');
Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
Route::get('/dash', [UserController::class, 'dash'])->name('dash');
Route::get('/profile', [UserController::class, 'profile'])->name('profile')->middleware('auth');
Route::put('/update/{id}', [UserController::class, 'update'])->name('update');



Route::get('/AjouterDepartement', [UserController::class, 'AjouterDepartement'])->name('AjouterDepartement');
Route::get('/ListDepartements', [UserController::class, 'ListDepartements'])->name('ListDepartements');
Route::get('/UserList', [UserController::class, 'UserList'])->name('UserList');

Route::group(['prefix' => 'admin-etab', 'middleware' => ['auth', 'isAdminEtab'], 'as' => 'admin-etab.'], function () {
    Route::get('/', [HomeController::class, 'AdminEtab'])->name('dashboard');

    Route::get('departement/index', [DepartementController::class, 'index'])->name('departement.index');
    Route::get('departement/create', [DepartementController::class, 'create'])->name('departement.create');
    Route::post('/store', [DepartementController::class, 'store'])->name('departement.store');

    Route::get('departement/listFilieres/{id}', [EtablissementController::class, 'ListeFilieres'])->name('departement.listFilieres');
    Route::get('departement/listFilieres/show/{filiere}', [EtablissementController::class, 'showFiliere'])->name('departement.showFiliere');




    Route::get('departement/{departement}', [DepartementController::class, 'detail'])->name('departement.detail');
    Route::get('departement/edit/{id}', [DepartementController::class, 'edit'])->name('departement.edit');
    Route::put('departement/update/{id}', [DepartementController::class, 'update'])->name('departement.update');
    Route::get('/user-list', [DepartementController::class, 'UserList'])->name('UserList');

    Route::get('/etablissement/index', [EtablissementController::class, 'index'])->name('etablissement.index');
    Route::get('/etablissement/edit', [EtablissementController::class, 'edit'])->name('etablissement.edit');
    Route::put('etablissement/update/{id}', [EtablissementController::class, 'update'])->name('etablissement.update');


    Route::get('programme-types/index', [ProgrammeTypeController::class, 'index'])->name('programme-types.index');
    Route::get('programme-types/create', [ProgrammeTypeController::class, 'create'])->name('programme-types.create');
    Route::post('programme-types/store', [ProgrammeTypeController::class, 'store'])->name('programme-types.store');
    Route::get('programme-types/edit/{id}', [ProgrammeTypeController::class, 'edit'])->name('programme-types.edit');
    Route::put('programme-types/update/{id}', [ProgrammeTypeController::class, 'update'])->name('programme-types.update');

    Route::get('/ToutEtudiants', [EtablissementController::class, 'indexEtudiants'])->name('etablissement.ToutEtudiants');
    Route::get('/etudiants/{id}', [EtablissementController::class, 'detailsEtudiants'])->name('etudiants.details');

    Route::get('/professeur/index', [ProfesseurController::class, 'index'])->name('professeur.list');
    Route::get('/professeur/create', [ProfesseurController::class, 'create'])->name('professeur.create');
    Route::post('/professeur/store', [ProfesseurController::class, 'store'])->name('professeur.store');
    Route::get('/professeur/edit/{id}', [ProfesseurController::class, 'edit'])->name('professeur.edit');
    Route::put('/professeur/update/{id}', [ProfesseurController::class, 'update'])->name('professeur.update');
    Route::get('/professeur/detail/{id}', [ProfesseurController::class, 'show'])->name('professeur.detail');


    Route::get('/annonces/index', [AnnonceController::class, 'index'])->name('annonces.index');
    Route::get('/annonces/create', [AnnonceController::class, 'create'])->name('annonces.create');
    Route::post('/annonces', [AnnonceController::class, 'store'])->name('annonces.store');
    Route::get('/annonces/detail/{id}', [AnnonceController::class, 'detail'])->name('annonces.detail');
    Route::get('/annonces/edit/{id}', [AnnonceController::class, 'edit'])->name('annonces.edit');
    Route::put('/annonces/update/{id}', [AnnonceController::class, 'update'])->name('annonces.update');
    Route::delete('/annonces/{id}', [AnnonceController::class, 'destroy'])->name('annonces.destroy');


    Route::get('/clubs/index', [ClubController::class, 'index'])->name('clubs.index');
    Route::get('/clubs/create', [ClubController::class, 'create'])->name('clubs.create');
    Route::post('/clubs', [ClubController::class, 'store'])->name('clubs.store');
    Route::get('/clubs/detail/{id}', [ClubController::class, 'detail'])->name('clubs.detail');
    Route::get('/clubs/edit/{id}', [ClubController::class, 'edit'])->name('clubs.edit');
    Route::put('/clubs/update/{id}', [ClubController::class, 'update'])->name('clubs.update');
    Route::delete('/clubs/{id}', [ClubController::class, 'destroy'])->name('clubs.destroy');

    Route::get('/partenairs/index', [PartenairController::class, 'index'])->name('partenairs.index');
    Route::get('/partenairs/create', [PartenairController::class, 'create'])->name('partenairs.create');
    Route::post('/partenairs', [PartenairController::class, 'store'])->name('partenairs.store');
    Route::get('/partenairs/detail/{id}', [PartenairController::class, 'detail'])->name('partenairs.detail');
    Route::get('/partenairs/edit/{id}', [PartenairController::class, 'edit'])->name('partenairs.edit');
    Route::put('/partenairs/update/{id}', [PartenairController::class, 'update'])->name('partenairs.update');
    Route::delete('/partenairs/{id}', [PartenairController::class, 'destroy'])->name('partenairs.destroy');
});

// Route::get('admin-etab/departement/create', [ResponsableController::class, 'index']);
Route::post('/store', [UserController::class, 'store'])->name('user.store');

//dropdown de responsable

// Route::get('admin-etab/departement/create', [ResponsableController::class, 'ResponsableDropdownDepart'])->name('ResponsableDropdownCreate');
// Route::get('responsable-depart/filieres/create', [ProgrammeTypeController::class, 'ProgrammeTypeDropdown'])->name('ProgrammeTypeDropdown');



Route::group(['prefix' => 'responsable-depart', 'middleware' => ['auth', 'isResponsableDepartement'], 'as' => 'responsable-depart.'], function () {
    Route::get('/', [Responsable_departHomeController::class, 'index'])->name('dashboard');

    Route::get('dashboard', [UserController::class, 'dashDepart'])->name('dashboard');
    Route::get('filieres/index', [FiliereController::class, 'index'])->name('filieres.index');
    Route::get('filieres/create', [FiliereController::class, 'create'])->name('filieres.create');

    Route::post('filieres/store', [FiliereController::class, 'store'])->name('filieres.store');
    Route::get('filieres/{filiere}', [FiliereController::class, 'detail'])->name('filieres.detail');
    Route::get('filieres/edit/{id}', [FiliereController::class, 'edit'])->name('filieres.edit');
    Route::put('filieres/update/{id}', [FiliereController::class, 'update'])->name('filieres.update');

    Route::get('niveaux/index', [DepartementController::class, 'niveauxListe'])->name('niveaux.index');
    Route::get('etudiants/index/{niveau_id}', [DepartementController::class, 'etudiantsListe'])->name('etudiants.index');


    Route::get('departement/index', [DepartementController::class, 'showDepart'])->name('departement.index');
    Route::get('departement/edit', [DepartementController::class, 'editDepart'])->name('departement.edit');
    Route::put('departement/update/{id}', [DepartementController::class, 'updateDepart'])->name('departement.update');

    Route::get('/ToutEtudiants', [DepartementController::class, 'indexEtudiants'])->name('departement.ToutEtudiants');
    Route::get('/etudiants/{id}', [DepartementController::class, 'detailsEtudiants'])->name('etudiants.details');
});


Route::group(['prefix' => 'responsable-filiere', 'middleware' => ['auth', 'isResponsableFiliere'], 'as' => 'responsable-filiere.'], function () {
    Route::get('dashboard', [UserController::class, 'dashFiliere'])->name('dashboard');


    Route::get('filieres/index', [FiliereController::class, 'showFiliere'])->name('filieres.index');
    Route::get('filieres/edit', [FiliereController::class, 'editFiliere'])->name('filieres.edit');
    Route::put('filieres/update/{id}', [FiliereController::class, 'updateFiliere'])->name('filieres.update');


    Route::get('niveaux/index', [NiveauController::class, 'index'])->name('niveaux.index');
    Route::get('niveaux/create', [NiveauController::class, 'create'])->name('niveaux.create');
    Route::post('niveaux/store', [NiveauController::class, 'store'])->name('niveaux.store');

    Route::get('modules/index/{filiere_id}/{niveau_id}', [ModuleController::class, 'index'])->name('modules.index');
    Route::get('modules/create/{niveau_id}', [ModuleController::class, 'create'])->name('modules.create');
    Route::post('modules/store', [ModuleController::class, 'store'])->name('modules.store');
    Route::get('modules/edit/{id}', [ModuleController::class, 'edit'])->name('modules.edit');
    Route::put('modules/update/{id}', [ModuleController::class, 'update'])->name('modules.update');

    Route::get('elements/index/{id}', [ElementModuleController::class, 'index'])->name('elements-module.index');
    Route::get('elements/edit/{id}', [ElementModuleController::class, 'edit'])->name('elements-module.edit');
    Route::put('elements/update/{id}', [ElementModuleController::class, 'update'])->name('elements-module.update');

    Route::get('emplois_temps/index', [EmploiController::class, 'index'])->name('emplois_temps.index');
    Route::get('emplois_temps/create', [EmploiController::class, 'create'])->name('emplois_temps.create');
    Route::post('emplois_temps/store', [EmploiController::class, 'store'])->name('emplois_temps.store');
    Route::get('emplois_temps/{id}', [EmploiController::class, 'show'])->name('emplois_temps.show');
    Route::get('emplois_temps/edit/{id}', [EmploiController::class, 'edit'])->name('emplois_temps.edit');
    Route::put('emplois_temps/update/{id}', [EmploiController::class, 'update'])->name('emplois_temps.update');
    Route::post('/emplois_temps/upload', [EmploiController::class, 'upload'])->name('emplois_temps.upload');

    Route::get('notifications/index', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('notifications/create', [NotificationController::class, 'create'])->name('notifications.create');
    Route::post('notifications/store', [NotificationController::class, 'store'])->name('notifications.store');
    Route::get('notifications/edit/{id}', [NotificationController::class, 'edit'])->name('notifications.edit');
    Route::put('notifications/update/{id}', [NotificationController::class, 'update'])->name('notifications.update');
    Route::get('notifications/detail/{id}', [NotificationController::class, 'details'])->name('notifications.details');


    Route::get('emplois_exam/index', [ExamenController::class, 'index'])->name('emplois_exam.index');
    Route::get('emplois_exam/create', [ExamenController::class, 'create'])->name('emplois_exam.create');
    Route::post('emplois_exam/store', [ExamenController::class, 'store'])->name('emplois_exam.store');
    Route::post('/emplois_exam/upload', [ExamenController::class, 'upload'])->name('emplois_exam.upload');
    Route::get('emplois_exam/edit/{id}', [ExamenController::class, 'edit'])->name('emplois_exam.edit');
    Route::put('emplois_exam/update/{id}', [ExamenController::class, 'update'])->name('emplois_exam.update');
    Route::get('emplois_exam/{id}', [ExamenController::class, 'show'])->name('emplois_exam.show');



    Route::post('/filiere/storMedia', [AdminFiliereFiliereController::class, 'storeMedia'])->name('filiere.storeMedia');

    Route::get('etudiants/index/{niveau_id}', [EtudiantController::class, 'index'])->name('etudiants.index');
    Route::get('/niveau/{niveau}/etudiants/create', [EtudiantController::class, 'create'])->name('etudiants.create');
    // Route::post('etudiants/store', [EtudiantController::class, 'store'])->name('etudiants.store');
    Route::match(['get', 'post'], '/etudiants/create/{id?}', [EtudiantController::class, 'storeOrUpdate'])->name('etudiants.storeOrUpdate');
    // Route::post('etudiants/store', [EtudiantController::class, 'store'])->name('etudiants.store');
    // Route::put('etudiants/update/{id}', [EtudiantController::class, 'update'])->name('etudiants.update');

    Route::get('/etudiants/{id}', [EtudiantController::class, 'details'])->name('etudiants.details');
    Route::post('/import-etudiants', [EtudiantController::class, 'import'])->name('import.etudiants');
    Route::get('/responsable-filiere/etudiants/check-cni', [EtudiantController::class, 'checkCni'])->name('check-cni.etudiants');

    Route::get('etudiants/edit/{id}', [EtudiantController::class, 'edit'])->name('etudiants.edit');
    Route::put('etudiants/update/{id}', [EtudiantController::class, 'update'])->name('etudiants.update');

    Route::get('/ToutEtudiants', [FiliereController::class, 'indexEtudiants'])->name('filieres.ToutEtudiants');

    // Route::get('/notes/create', [NoteController::class, 'create'])->name('notes.create');

    Route::get('/notes/index', [NoteController::class, 'index'])->name('notes.index');

    // Formulaire d'ajout de notes
    Route::get('/notes/create', [NoteController::class, 'create'])->name('notes.create');
    Route::get('/notes/edit', [NoteController::class, 'edit'])->name('notes.edit');
    Route::post('/notes/edit', [NoteController::class, 'update'])->name('notes.update');

    Route::get('/notes/etudiants-modules/{niveauId}', [NoteController::class, 'getEtudiantsEtModules']);
    Route::get('/notes/elements/{moduleId}', [NoteController::class, 'getElements']);

    Route::get('/notes/template', [NoteController::class, 'downloadTemplate'])->name('notes.template');
    Route::post('/notes/store', [NoteController::class, 'store'])->name('notes.store');

    Route::post('/notes/uploadExcel', [NoteController::class, 'uploadExcel'])->name('notes.uploadExcel');

    // routes/web.php





});

Route::group(['prefix' => 'Etudiant', 'middleware' => ['auth', 'isEtudiant'], 'as' => 'Etudiant.'], function () {

    Route::get('dashboard', [UserController::class, 'dashEtudiant'])->name('dashboard');
    Route::get('dashboard/navbar', [UserController::class, 'navbarEtudiant']);
    Route::get('/MonCursus/index', [EtudiantController::class, 'MonCursus'])->name('MonCursus.index');
    Route::get('/Modules/index', [EtudiantController::class, 'Modules'])->name('Modules.index');
    Route::get('/Modules/{type}/{id}', [EtudiantController::class, 'detail'])->name('Modules.detail');
    Route::get('/Emplois/index', [EtudiantController::class, 'Emplois'])->name('Emplois.index');
    Route::get('notifications', [EtudiantController::class, 'Notification'])->name('navbar.index');
    Route::get('notifications/recentes', [EtudiantController::class, 'fetchNotifications'])->name('notifications.recentes');
    Route::get('notifications/{id}', [EtudiantController::class, 'ShowNotif'])->name('notifications.show');
    Route::get('/Emplois_exam/index', [EtudiantController::class, 'Examens'])->name('Emplois_exam.index');

    Route::get('/MesNotes/index', [EtudiantController::class, 'MesNotes'])->name('MesNotes.index');
    Route::post('/MesNotes/results', [EtudiantController::class, 'filter'])->name('MesNotes.filter');
    Route::get('/MesNotes/bulletin/{semestre}', [EtudiantController::class, 'telechargerBulletin'])->name('MesNotes.bulletin');
});
