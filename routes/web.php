<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\aboutcontroller;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\clientController;
use App\Http\Controllers\ProjetController;
use App\Http\Controllers\contactcontroller;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\AvancementController;
use App\Http\Controllers\freelancerController;
use App\Http\Controllers\ProjetadminController;
use App\Http\Controllers\PropositionController;
use App\Http\Controllers\CategorieadminController;
use App\Http\Controllers\FreelanceradminController;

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

Route::get('/',[GuestController::class,'home']);
Route::get('/projet/details/{id}',[GuestController::class,'projetdetails']);
Route::get('/projet/categorie/list/{id}',[GuestController::class,'categorieprojet']);
Route::get('/projet',[GuestController::class,'projet']);
Route::get('/about',[GuestController::class,'about']);
Route::get('/contact',[GuestController::class,'contact']);
Route::post('/contact/store',[GuestController::class,'store']);
// page freelancers
Route::get('/freelancer',[GuestController::class,'freelancers']);

Route::get('/freelancer/proposition',[PropositionController::class,'proposition']);
Route::post('/freelancer/proposition/store',[PropositionController::class,'store']);
Route::get('/freelancer/proposition/delete/{id}',[PropositionController::class,'destroy']);
Route::post('/freelancer/proposition/update',[PropositionController::class,'update']);
Route::get('/freelancer/proposition/confirmer/{id}',[PropositionController::class,'confirmer']);



Route::get('/freelancer/avancement',[AvancementController::class,'avancement']);
Route::post('/freelancer/avancement/store',[AvancementController::class,'store']);
Route::get('/freelancer/avancement/delete/{id}',[AvancementController::class,'destroy']);
Route::post('/freelancer/avancement/update',[AvancementController::class,'update']);


Auth::routes(['verify' => true]);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/admin/dashboard',[AdminController::class,'dashboard']);
// route pour le admin
Route::get('/admin/categorie',[CategorieadminController::class,'categorie']);
Route::post('/admin/categorie/store',[CategorieadminController::class,'store']);
Route::get('/admin/categorie/delete/{id}',[CategorieadminController::class,'destroy']);
Route::post('/admin/categorie/update',[CategorieadminController::class,'update']);
// projet
Route::get('/admin/projet',[ProjetadminController::class,'projet']);
Route::post('/admin/projet/store',[ProjetadminController::class,'store']);
Route::get('/admin/projet/delete/{id}',[ProjetadminController::class,'destroy']);
Route::post('/admin/projet/update',[ProjetadminController::class,'update']);
//projetclient
Route::get('/admin/projetclient',[ProjetadminController::class,'projetclient']);
// confirmer le projet client
Route::get('/admin/projet/confirmer/{id}',[ProjetadminController::class,'confirmer']);

Route::get('/admin/client',[clientController::class,'client']);
Route::post('/admin/client/store',[clientController::class,'store']);
Route::get('/admin/client/delete/{id}',[clientController::class,'destroy']);
Route::post('/admin/client/update',[clientController::class,'update']);

Route::get('/admin/freelancer',[FreelanceradminController::class,'freelancer']);
Route::post('/admin/freelancer/store',[FreelanceradminController::class,'store']);
Route::get('/admin/freelancer/delete/{id}',[FreelanceradminController::class,'destroy']);
Route::post('/admin/freelancer/update',[FreelanceradminController::class,'update']);
// freela,cer connecter
Route::get('/admin/utilisateur',[AdminController::class,'utilisateur']);
Route::get('/admin/freelancer/delete/{id}',[AdminController::class,'destroy']);
Route::post('/admin/freelancer/update',[AdminController::class,'update']);
// clients connecter
Route::get('/admin/client/delete/{id}',[AdminController::class,'destroy']);
Route::post('/admin/client/update',[AdminController::class,'update']);
// profile admin
Route::get('/admin/profile',[AdminController::class,'profile']);
Route::post('/admin/profile/update',[AdminController::class,'updateprofile']);
// pour affichage de page contact
Route::get('/admin/contact',[AdminController::class,'contact']);
// pour affichage le detail de message
Route::get('/contact/details/{id}',[AdminController::class,'details']);
// freelancer
Route::get('/freelancer/dashboard',[freelancerController::class,'dashboard']);

// route pour le client
Route::get('/client/dashboard',[clientController::class,'dashboard']);
Route::get('/client/categorie',[CategorieController::class,'categorie']);
Route::post('/client/categorie/store',[CategorieController::class,'store']);
Route::get('/client/categorie/delete/{id}',[CategorieController::class,'destroy']);
Route::post('/client/categorie/update',[CategorieController::class,'update']);
// projet
Route::get('/client/projet',[ProjetController::class,'projet']);
Route::post('/client/projet/store',[ProjetController::class,'store']);
Route::get('/client/projet/delete/{id}',[ProjetController::class,'destroy']);
Route::post('/client/projet/update',[ProjetController::class,'update']);
// reviews
Route::post('/client/reviews/store',[clientController::class,'addreview'])->middleware('auth');
Route::post('/client/reviews/reply', [clientController::class, 'addReply'])->middleware('auth');
Route::get('/client/profile',[clientController::class,'profile'])->middleware('auth');
Route::post('/client/profile/update',[clientController::class,'updateprofile'])->middleware('auth');
// list proposition fait par le client
Route::get('/client/listproposition',[ClientController::class,'listproposition']);
Route::get('/client/proposition/delete',[clientController::class,'destroyproposition']);
Route::post('/client/proposition/update',[clientController::class,'updateproposition']);
// confirmation proposition
Route::get('/client/proposition/confirmer/{id}',[clientController::class,'confirmer']);
Route::get('/client/avancement',[clientController::class,'avancement']);
// conversation entre le client et le freelancer
// Messagerie

 // pour systeme de messagerie

Route::middleware(['auth'])->group(function () {
    Route::get('/messages/{user}', [MessageController::class, 'show'])->name('messages.show'); // voir conversation avec user
    Route::post('/messages', [MessageController::class, 'store'])->name('messages.store'); // envoyer message
});
// Pour l'client : Voir les freelancers disponibles
Route::get('/freelancers', function () {
    $freelancers = \App\Models\User::where('role', 'freelancer')->get();
    return view('freelancer.message', compact('freelancers'));
})->middleware('auth');
// Pour l’freelancer : Voir les clients disponibles
Route::get('/clients', function () {
    $clients = \App\Models\User::where('role', 'client')->get();
    return view('client.message', compact('clients'));
})->middleware('auth');

// verifier des nouveaux message

Route::get('/messages/check/{id}', [MessageController::class, 'checkNew'])->name('messages.check');

use App\Http\Controllers\PaiementController;

Route::middleware(['auth'])->prefix('client')->group(function () {

    // Paiement D17
    Route::get('/paiement/d17', [PaiementController::class,'d17']);
    Route::post('/paiement/d17', [PaiementController::class,'storeD17']);

    // Paiement Stripe
    Route::get('/paiement/stripe', [PaiementController::class,'stripe']);
    Route::post('/paiement/stripe', [PaiementController::class,'stripePost'])->name('client.stripe.post');

    // Callback Stripe webhook (facultatif)
    Route::post('/paiement/stripe/webhook', [PaiementController::class,'stripeWebhook']);
});





