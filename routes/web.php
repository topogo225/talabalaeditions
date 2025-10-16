<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CustomAuthController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\PanierController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
//front


    Route::get('/', [FrontController::class, 'index'])->name('front');

    Route::get('/frontend', [FrontController::class, 'nouvelle_edition'])->name('nouvelle_edition');
    Route::get('/frontend/search', [FrontController::class, 'search'])->name('search');

    Route::get('/frontend/actualite', [FrontController::class, 'actualite'])->name('actualite');
    Route::get('/frontend/detaille-actualite/{rfk}', [FrontController::class, 'detaille_actualite'])->name('detaille_actualite');

    Route::get('/frontend/coeur', [FrontController::class, 'coeur'])->name('coeur');
    Route::get('/frontend/ouvrage', [FrontController::class, 'ouvrage'])->name('ouvrage');
    Route::get('/frontend/category/{rfk}', [FrontController::class, 'category'])->name('category');

    Route::get('/frontend/contact', [FrontController::class, 'contact'])->name('contact');
    Route::post('/frontend/add-contact', [FrontController::class, 'add_contact'])->name('add_contact');

    Route::get('/frontend/dataille-ouvrage/{rfk}', [FrontController::class, 'detaille_ouvrage'])->name('detaille_ouvrage');
    Route::get('/frontend/description', [FrontController::class, 'description'])->name('description');
    Route::get('/frontend/agenda', [FrontController::class, 'agenda'])->name('agenda');
    Route::get('/frontend/auteur-liste', [FrontController::class, 'auteur_liste'])->name('auteur_liste');
    Route::get('/frontend/description-auteur/{auteur}', [FrontController::class, 'description_auteur'])->name('description_auteur');
    Route::get('/frontend/etre-edite', [FrontController::class, 'etre_edite'])->name('etre_edite');
    Route::get('/frontend/compte-client', [FrontController::class, 'compte_client'])->name('compte_client');
    Route::get('/frontend/logout-front', [FrontController::class, 'logout_front'])->name('logout_front');

    //login end register front
    Route::get('/frontend/custom-login', [CustomAuthController::class, 'login_front'])->name('login_front');
    Route::post('/frontend/custom-login-user', [CustomAuthController::class, 'login_user'])->name('login_user');

    Route::get('/frontend/custom-register', [CustomAuthController::class, 'register'])->name('register');
    Route::post('/frontend/custom-register-user', [CustomAuthController::class, 'register_user'])->name('register_user');
    Route::post('/frontend/go-topanier', [CustomAuthController::class, 'goto_panier'])->name('goto_panier');

    //lecteur
    Route::get('/frontend/view-ebook{rfk}', [FrontController::class, 'view'])->name('view');

    //panier
    Route::get('/frontend/panier/{rfk}', [FrontController::class, 'list_panier'])->name('list_panier');
    Route::get('/frontend/add-panier/{id}', [FrontController::class, 'add_panier'])->name('add_panier');
    Route::get('/frontend/collection-add-panier/{id}', [FrontController::class, 'collection_add_panier'])->name('collection_add_panier');
    Route::post('/frontend/update-panier', [FrontController::class, 'update_panier'])->name('update_panier');
    Route::get('/frontend/remove', [FrontController::class, 'cart_remove'])->name('cart_remove');
    Route::post('/frontend/clear', [FrontController::class, 'cart_clear'])->name('cart_clear');
    Route::get('/frontend/delete-incart/{id}', [FrontController::class, 'delete_in_cart'])->name('delete_in_cart');
    // Route::get('/frontend/add-panier', [PanierController::class, 'add_panier'])->name('add_panier');;

    //payement
    Route::post('/frontend/commande/{rfk}', [FrontController::class, 'commande'])->name('commande');
    Route::get('/frontend/payement/{session}/{rfk}', [FrontController::class, 'payement'])->name('payement');

    //resizeImage
    Route::get('/resize-image', [ImageController::class, 'resize_image'])->name('resize_image');

    //etre edite

    Route::post('/admin/auteur-add', [FrontController::class, 'auteur_add'])->name('auteur_add');

    //fin front

    // admin
    Route::get('/login-backend', [AdminController::class, 'login_admin'])->name('login_admin');
    Route::post('/admin/conect-user', [AdminController::class, 'conect_user'])->name('conect_user');
    Route::get('/frontend/logout-admin', [AdminController::class, 'logout_admin'])->name('logout_admin');


Route::group(['middleware' => ['auth']], function (){

    Route::get('/administration', [AdminController::class, 'index'])->name('admin');
    Route::post('/authentification', [AdminController::class, 'authentification'])->name('authentification');

    //utilisateur
    Route::get('/admin/category-admin', [AdminController::class, 'category_admin'])->name('category_admin');
    Route::get('/admin/utlisateurliste', [AdminController::class, 'utilisateur_liste'])->name('utilisateur_liste');
    Route::get('/admin/form-utilisateur', [AdminController::class, 'form_utilisateur'])->name('form_utilisateur');
    Route::post('/admin/add-utilisateur', [AdminController::class, 'add_utilisateur'])->name('add_utilisateur');
    Route::get('/admin/edit-utilisateur/{id}', [AdminController::class, 'edit_utilisateur'])->name('edit_utilisateur');
    Route::post('/admin/update-utilisateur/{id}', [AdminController::class, 'update_utilisateur'])->name('update_utilisateur');
    Route::get('/admin/delete-utilisateur/{id}', [AdminController::class, 'delete_utilisateur'])->name('delete_utilisateur');

    //categories
    Route::get('/admin/category-liste', [AdminController::class, 'category_liste'])->name('category_liste');
    Route::get('/admin/form-category', [AdminController::class, 'form_category'])->name('form_category');
    Route::post('admin/add-category', [AdminController::class, 'add_category'])->name('add_category');
    Route::get('/admin/edit-category/{id}', [AdminController::class, 'edit_category'])->name('edit_category');
    Route::post('/admin/update-category/{id}', [AdminController::class, 'category_update'])->name('category_update');
    Route::get('/admin/delete-category/{id}', [AdminController::class, 'category_delete'])->name('category_delete');

    // collections
    Route::get('/admin/collection-liste', [AdminController::class, 'collection_liste'])->name('collection_liste');
    Route::get('/admin/formcollection', [AdminController::class, 'form_collection'])->name('form_collection');
    Route::post('/admin/add-collection', [AdminController::class, 'add_collection'])->name('add_collection');
    Route::get('/admin/collection-ready/{id}', [AdminController::class, 'collection_ready'])->name('collection_ready');
    Route::get('/admin/edit-collection/{rfk}', [AdminController::class, 'edit_collection'])->name('edit_collection');
    Route::post('admin/update-collection{rfk}', [AdminController::class, 'update_collection'])->name('update_collection');
    Route::get('/admin/delete-collection/{rfk}', [AdminController::class, 'delete_collection'])->name('delete_collection');


    //ouvrage
    Route::get('/admin/ouvrage-liste', [AdminController::class, 'ouvrage_liste'])->name('ouvrage_liste');
    Route::get('/admin/formouvrage', [AdminController::class, 'form_ouvrage'])->name('form_ouvrage');
    Route::post('/admin/add-ouvrage', [AdminController::class, 'add_ouvrage'])->name('add_ouvrage');
    Route::get('/admin/ouvrage-ready/{id}', [AdminController::class, 'ouvrage_ready'])->name('ouvrage_ready');
    Route::get('/admin/edit-ouvrage/{rfk}', [AdminController::class, 'edit_ouvrage'])->name('edit_ouvrage');
    Route::post('admin/update-ouvrage{rfk}', [AdminController::class, 'update_ouvrage'])->name('update_ouvrage');
    Route::get('/admin/delete-ouvrage/{rfk}', [AdminController::class, 'delete_ouvrage'])->name('delete_ouvrage');
    //commande
    Route::get('/admin/comande-client', [AdminController::class, 'comande_client'])->name('comande_client');

    //carrousel
    Route::get('/admin/form-carrousel', [AdminController::class, 'form_carrousel'])->name('form_carrousel');
    Route::get('/admin/carrousel-list', [AdminController::class,'carrousel_list'])->name('carrousel_list');
    Route::post('/admin/add-carrousel', [AdminController::class, 'add_carrousel'])->name('add_carrousel');
    Route::get('/admin/delete-carrousel/{id}', [AdminController::class, 'delete_carrousel'])->name('delete_carrousel');

    //actualite
    Route::get('/admin/actualite-liste', [AdminController::class, 'actualite_liste'])->name('actualite_liste');
    Route::get('/admin/form-actualite', [AdminController::class, 'form_actualite'])->name('form_actualite');
    Route::post('/admin/add-actualite', [AdminController::class, 'add_actualite'])->name('add_actualite');
    Route::get('/admin/actualite-ready/{id}', [AdminController::class, 'actualite_ready'])->name('actualite_ready');
    Route::get('/admin/edit-actualite/{id}', [AdminController::class, 'edit_actualite'])->name('edit_actualite');
    Route::post('/admin/update-ouvrage/{id}', [AdminController::class, 'update_actualite'])->name('update_actualite');
    Route::get('/admin/delete-actualite/{id}', [AdminController::class, 'delete_actualite'])->name('delete_actualite');

    //agenda
    Route::get('/admin/form-agenda', [AdminController::class, 'form_agenda'])->name('form_agenda');
    Route::post('/admin/add-agenda', [AdminController::class, 'add_agenda'])->name('add_agenda');
    Route::get('/admin/agenda-liste', [AdminController::class, 'agenda_liste'])->name('agenda_liste');
    Route::get('/admin/agenda-ready/{id}', [AdminController::class, 'agenda_ready'])->name('agenda_ready');
    Route::get('/admin/edit-agenda/{id}', [AdminController::class, 'edit_agenda'])->name('edit_agenda');
    Route::post('/admin/update-agenda/{id}', [AdminController::class, 'update_agenda'])->name('update_agenda');
    Route::get('/admin/delete-agenda/{id}', [AdminController::class, 'delete_agenda'])->name('delete_agenda');

    //etre edité
    Route::get('/admin/auteur-edite', [AdminController::class, 'auteur_edite'])->name('auteur_edite');
    Route::get('/admin/auteur-ready/{rfk}', [AdminController::class, 'auteur_ready'])->name('auteur_ready');
    Route::get('/admin/delete-auteur/{id}', [AdminController::class, 'delete_auteur'])->name('delete_auteur');

    //Abonnée
    Route::get('/admin/form-abonne', [AdminController::class, 'form_abonne'])->name('form_abonne');
    Route::get('/admin/abonne-list', [AdminController::class,'abonne_list'])->name('abonne_list');
    Route::post('/admin/add-abonne', [AdminController::class, 'add_abonne'])->name('add_abonne');
    Route::get('/admin/edit-abonne/{id}', [AdminController::class, 'edit_abonne'])->name('edit_abonne');
    Route::post('/admin/update-abonne/{id}', [AdminController::class, 'update_abonne'])->name('update_abonne');
    Route::get('/admin/delete-abonne/{id}', [AdminController::class, 'abonne_delete'])->name('abonne_delete');


    //register admin
    Route::post('/admin/register-admin', [AdminController::class, 'register_admin'])->name('register_admin');

});
