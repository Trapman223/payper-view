<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\API\videoController;
use App\Http\Controllers\notificationController;
use App\Http\Controllers\API\transactionController;
use App\Http\Controllers\API\utilisateurController;
use App\Http\Controllers\API\administrateurController;
use App\Http\Controllers\API\servicePaiementControllers;
use App\Http\Controllers\API\historiqueAchatsControllers;
use App\Http\Controllers\API\serviceStreamingControllers;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('utilisateurs',[utilisateurController::class,'listUtilisateur']);
Route::get('utilisateur/{id}',[utilisateurController::class,'getUtilisateur']);
Route::get('utilisateur-email/{email}',[utilisateurController::class,'getUtilisateurEmail']);
Route::get('count-utilisateur',[utilisateurController::class,'CountUtilisateur']);
Route::post('create-utilisateur',[utilisateurController::class,'createUtilisateur']);
Route::put('utilisateur/{id}',[utilisateurController::class,'updatetUtilisateur']);
Route::put('utilisateur/statut/{id}',[utilisateurController::class,'updatetUtilisateurStatut']);
Route::delete('utilisateur/{id}',[utilisateurController::class,'deleteUtilisateur']);

//creons les apis pour les administrateur
Route::post('create-administrateur',[administrateurController::class,'createAdminstrateur']);
Route::get('administrateurs',[administrateurController::class,'listAdminstrateur']);

Route::get('count-administrateur',[administrateurController::class,'CountAdminstrateur']);
Route::put('administrateur/{id}',[administrateurController::class,'updateAdminstrateur']);
Route::get('administrateur-email/{email}',[administrateurController::class,'getAdminstrateurEmail']);
Route::put('administrateur/statut/{id}',[administrateurController::class,'updateAdminstrateurStatut']);
Route::delete('administrateur/{id}',[administrateurController::class,'deleteAdminstrateur']);
//creons les apis pour les historiques d'achats
Route::post('create-historique-achats',[historiqueAchatsControllers::class,'createHistorique_achats']);
Route::get('historique-achats',[historiqueAchatsControllers::class,'listHistorique_achats']);
Route::get('historique-achats/{id}',[historiqueAchatsControllers::class,'getHistorique_achats']);
Route::put('historique-achats/{id}',[historiqueAchatsControllers::class,'updateHistorique_achats']);
Route::put('historique-achats/statut/{id}',[historiqueAchatsControllers::class,'updateHistorique_achats_Statut']);
Route::delete('historique-achats/{id}',[historiqueAchatsControllers::class,'deleteHistorique_achats']);
//creons les apis pour les services streaming
Route::post('create-url-evenement',[serviceStreamingControllers::class,'createUrl']);
Route::put('update-url-evenement/{id}',[serviceStreamingControllers::class,'updateEvenement']);
Route::get('services-streaming',[serviceStreamingControllers::class,'listServiceStreaming']);
Route::get('services-streaming/{id}',[serviceStreamingControllers::class,'getServiceStreaming']);
Route::get('services-streaming-all-video/{id}',[serviceStreamingControllers::class,'getALLServiceStreaming']);
Route::get('services-streaming/{episode}/{id}',[serviceStreamingControllers::class,'getServiceSerieStreaming']);
Route::put('services-streaming/{id}',[serviceStreamingControllers::class,'updateServiceStreaming']);
Route::put('services-streaming/statut/{id}',[serviceStreamingControllers::class,'updateServiceStreamingStatut']);
Route::delete('services-streaming/{id}',[serviceStreamingControllers::class,'deleteServiceStreaming']);
//creons les apis pour les services de paiement
Route::post('create-services-paiement',[servicePaiementControllers::class,'createServicePaiement']);
Route::get('services-paiement',[servicePaiementControllers::class,'listServicePaiement']);
Route::get('services-paiement/{id}',[servicePaiementControllers::class,'getServicePaiement']);
Route::put('services-paiement/{id}',[servicePaiementControllers::class,'updateServicePaiement']);
Route::put('services-paiement/statut/{id}',[servicePaiementControllers::class,'updateServicePaiementStatut']);
Route::delete('services-paiement/{id}',[servicePaiementControllers::class,'deleteServicePaiement']);

//creons les apis pour les videos
Route::post('create-video',[videoController::class,'createVideo']);
Route::get('videos',[videoController::class,'listVideo']);

Route::get('video/{id}',[videoController::class,'getVideo']);
Route::get('count-video',[videoController::class,'CountVideo']);
Route::get('count-film',[videoController::class,'CountFilm']);
Route::get('count-serie',[videoController::class,'CountSerie']);
Route::get('count-evenement',[videoController::class,'CountEvenement']);

Route::get('video/{categorie}/{id}',[videoController::class,'getVideoContenu']);
Route::get('video-categorie/{categorie}',[videoController::class,'getallVideo']);
Route::get('videoCategorie/{categorie}',[videoController::class,'getVideoActive']);
Route::get('categorie/{categorie}',[videoController::class,'getallCategorie']);
Route::get('annee/{annee}',[videoController::class,'getallAnnee']);
Route::get('video-dure',[videoController::class,'getallVideodure']);

Route::post('update-video/{id}',[videoController::class,'updateVideo']);
Route::post('update-video-serie/{id}',[videoController::class,'updateVideoSerie']);

Route::put('video/contenu/{id}',[videoController::class,'updateVideoContenu']);


Route::delete('video-delete/{id}',[videoController::class,'updateVideoStatut']);


//creons une episode de la serie
Route::post('create-serie',[videoController::class,'createSerie']);
Route::get('serie-dure',[videoController::class,'getallSerieDure']);
Route::post('serie/creat-episode',[videoController::class,'createEpisode']);
Route::post('update-serie-episode/{id}',[videoController::class,'updateEpisode']);
Route::get('serie/episode/{id}',[videoController::class,'getAllEpisodeSerie']);
Route::delete('serie-delete/{id}',[videoController::class,'updateSerieStatut']);
Route::get('serie/{id}',[videoController::class,'getSerie']);
//creons les apis pour les evenements
Route::post('create-evenement',[videoController::class,'createEvenement']);
Route::get('evenements',[videoController::class,'getAllEvenement']);
Route::post('update-evenement/{id}',[videoController::class,'updateEvenement']);
Route::get('evenement-temps',[videoController::class,'getallEvenementTemps']);
//creons les apis pour les services de paiement
Route::post('create-transaction',[transactionController::class,'createTransaction']);
Route::get('transactions',[transactionController::class,'listTransaction']);
Route::get('somme-video-transactions',[transactionController::class,'SommeTransaction']);
Route::get('countOtransaction/{videoID}',[transactionController::class,'countTransactionVideo']);
Route::get('transaction/{id}',[transactionController::class,'getTransaction']);
Route::get('TransactionUser/{idUser}/{idVideo}',[transactionController::class,'fetchTransaction']);


Route::get('transactions-user/{id}',[transactionController::class,'listUserTransaction']);
Route::put('transaction/{id}',[transactionController::class,'updateTransaction']);
Route::put('transaction/statut/{id}',[transactionController::class,'updateTransactionStatut']);
Route::delete('transaction/{id}',[transactionController::class,'deleteTransaction']);


Route::post('login',[AuthController::class,'login']);
Route::post('register',[AuthController::class,'register']);
Route::post('logout',[AuthController::class,'logout'])->middleware('auth:sanctum');
Route::post('forgotpassword',[AuthController::class,'sendResetLinkEmail']);
Route::post('resetpassword',[AuthController::class,'sendResetLinkEmail']);


Route::get('/notifications/unread/{id}',[notificationController::class,'getUnreadNotifications']);
Route::post('/notifications/read/{id_notification}/{id_user}',[notificationController::class,'markNotificationAsRead']);
