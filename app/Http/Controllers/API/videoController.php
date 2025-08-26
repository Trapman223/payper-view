<?php

namespace App\Http\Controllers\API;

use Log;
use App\Models\film;
use App\Models\serie;
use App\Models\video;
use App\Models\evenement;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Controllers\notificationController;
use App\Http\Controllers\API\serviceStreamingControllers;

class videoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function listVideo()
    {
        $videos = video::orderBy('created_at', 'desc')->get();
        return response()->json($videos);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function createVideo(Request $request)
    {
        $request->validate([
            "titre"=>  "required",
            "description" => "required",
            "categorie" => "required",
            "pathImage"=> 'required|image|mimes:jpeg,png,jpg,gif,svg|max:1000000',
            //'video' => 'required|mimes:mp4,avi,mov|max:1000000000',
            "prix" => "required",
            "auteur" => "required",
            "courteDescription" => "required",
            "annee" => "required",
            "type" => "required",
        ]);

        $video = new video();
        $video->titre = $request->titre;
        $video->description = $request->description;
        $video->courteDescription = $request->courteDescription;
        $video->categorie = $request->categorie;
        $video->prix = $request->prix;
        $video->pathImage = $request->file('pathImage')->store('images','public');
        $video->annee = $request->annee;
        $video->type = $request->type;
        $video->auteur = $request->auteur;
        $video->statut = "Active";
        $video -> save();
        $derniervideo = video::latest()->first();
        if($video->categorie=="film"){
            $film = new film();
            $film->videoID = $derniervideo->id;
            $film->pathImage = $video->pathImage;
            $film->dure = $request->dure;
            $film->statut = "Active";
            $film->save();
            $streaming = new serviceStreamingControllers();
            $streaming->createStreaming($request,$derniervideo->id,0);
            return response()->json([
            'message' => 'film créé avec succès',
            'Film' => $film
        ], 201);

        }

    }

    public function createSerie(Request $request)
    {
        $request->validate([
            "titre" => "required",
            "description" => "required",
            "categorie" => "required",
            "pathImage" => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:1000000',
            "prix" => "required",
            "auteur" => "required",
            "courteDescription" => "required",
            "annee" => "required",
            "type" => "required",
        ]);

        $serieExists = video::where("titre",$request->titre)->exists();

        $video = new video();
        $video->titre = $request->titre;
        $video->description = $request->description;
        $video->courteDescription = $request->courteDescription;
        $video->categorie = $request->categorie;
        $video->prix = $request->prix;
        $video->pathImage = $request->file('pathImage')->store('images', 'public');
        $video->annee = $request->annee;
        $video->type = $request->type;
        $video->auteur = $request->auteur;
        $video->saison = $serieExists ? video::where("titre",$request->titre)->latest()->first()->saison + 1 : 1;
        $video->statut = "Active";
        $video->save();

        return response()->json([
            'message' => 'Serie créé avec succès',
            'Serie' => $serieExists
        ], 201);
    }
    public function updateVideoSerie(Request $request,$id)
    {
        $video = video::find($id);
        if (!$video) {
            return response()->json(['message' => 'Vidéo non trouvée'], 404);
        }
        $request->validate([
            "titre" => "required",
            "description" => "required",
            "categorie" => "required",
            "pathImage" => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:1000000',
            "prix" => "required",
            "auteur" => "required",
            "courteDescription" => "required",
            "annee" => "required",
            "type" => "required",
        ]);

        $video->titre = $request->titre;
        $video->description = $request->description;
        $video->courteDescription = $request->courteDescription;
        $video->categorie = $request->categorie;
        $video->prix = $request->prix;
        $video->pathImage = $request->file('pathImage')->store('images', 'public');
        $video->annee = $request->annee;
        $video->type = $request->type;
        $video->auteur = $request->auteur;

        $video->statut = "Active";
        $video->save();

        return response()->json([
            'message' => 'Serie modifier avec succès',
            'Serie' => $video
        ], 201);
    }

    public function createEvenement(Request $request){
        $request->validate([
            "titre"=>  "required",
            "description" => "required",
            "categorie" => "required",
            "pathImage"=> 'required|image|mimes:jpeg,png,jpg,gif,svg|max:1000000',
            //'video' => 'required|mimes:mp4,avi,mov|max:1000000000',
            //"prix" => "required",
            "auteur" => "required",
            "type" => "required",
            "courteDescription" => "required",
            "annee" => "required",
            'heure_debut'=> "required",
            'heure_fin'=> "required",
        ]);
        $video = new video();
        $video->titre = $request->titre;
        $video->description = $request->description;
        $video->courteDescription = $request->courteDescription;
        $video->categorie = $request->categorie;
        $video->type = $request->type;
        if($request->type==="privee"){
        $video->prix = $request->prix;
        }
        else{
            $video->prix =0;
        }
        $video->pathImage = $request->file('pathImage')->store('images','public');
        $video->annee = $request->annee;
        $video->auteur = $request->auteur;
        $video->statut = "Active";
        $video -> save();
        $evenement = new evenement();
        $derniervideo = video::latest()->first();
        $evenement->videoID =  $derniervideo->id;
        $evenement->pathImage = $video->pathImage;
        $evenement->categorie = $request->type;
        $evenement->date = $request->date;
        $evenement->heureDebut = $request->heure_debut;
        $evenement->heureFin = $request->heure_fin;
        $evenement->statut ="Active";
        $evenement -> save();

        return response()->json([
            'message' => 'Evènement créé avec succès',
            'Evenement' => $evenement
        ], 201);

    }
    public function updateEvenement(Request $request,$id){
        $video = video::find($id);
        if (!$video) {
            return response()->json(['message' =>'video non trouvée'], 404);
        }
        $evenement = evenement::where('videoID',$id)->first();
        if (!$evenement) {
            return response()->json(['message' => 'Evenement non trouvée'], 404);
        }
        $request->validate([
            "titre"=>  "required",
            "description" => "required",
            "categorie" => "required",
            "pathImage"=> 'required|image|mimes:jpeg,png,jpg,gif,svg|max:1000000',
            //'video' => 'required|mimes:mp4,avi,mov|max:1000000000',
            "prix" => "required",
            "auteur" => "required",
            "type" => "required",
            "courteDescription" => "required",
            "annee" => "required",
            'heure_debut'=> "required",
            'heure_fin'=> "required",
        ]);

        $video->titre = $request->titre;
        $video->description = $request->description;
        $video->courteDescription = $request->courteDescription;
        $video->categorie = $request->categorie;
        $video->type = $request->type;
        $video->prix = $request->prix;
        $video->pathImage = $request->file('pathImage')->store('images','public');
        $video->annee = $request->annee;
        $video->auteur = $request->auteur;
        $video->statut = "Active";
        $video->save();


        $evenement->pathImage = $video->pathImage;
        $evenement->categorie = $request->type;
        $evenement->date = $request->date;
        $evenement->heureDebut = $request->heure_debut;
        $evenement->heureFin = $request->heure_fin;
        $evenement->statut ="Active";
        $evenement->save();

        return response()->json([
            'message' => 'Evènement modifier avec succès',
            'Evenement' => $evenement
        ], 201);

    }

    public function createEpisode(Request $request)
    {
        $request->validate([
            "titre" => "required",
            "description" => "required",
            "pathImage" => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:1000000',
            'video' => 'required|mimes:mp4,avi,mov|max:1000000000',
            "courteDescription" => "required",
            "dure" => "required",
            "videoID" => "required",
        ]);

        // Récupérer la saison de la vidéo
        $video = video::find($request->videoID);
        if (!$video) {
            return response()->json(['message' => 'Vidéo non trouvée'], 404);
        }

        $videoSaison = $video->saison;

        // Créer un nouvel épisode
        $serie = new serie();
        $serie->titre = $request->titre;
        $serie->description = $request->description;
        $serie->courteDescription = $request->courteDescription;

        // Trouver le dernier épisode de la saison
        $dernierEpisode = serie::where('videoID', $request->videoID)
                            ->where('saison', $videoSaison)
                            ->latest('episode')
                            ->first();

        $serie->episode = $dernierEpisode ? $dernierEpisode->episode + 1 : 1;

        $serie->pathImage = $request->file('pathImage')->store('images', 'public');
        $serie->dure = $request->dure;
        $serie->saison = $videoSaison;
        $serie->videoID = $request->videoID;
        $serie->statut = "Active";
        $serie->save();

        // Créer un service de streaming pour l'épisode
        $streaming = new serviceStreamingControllers();
        $streaming->createStreaming($request, $request->videoID, $serie->episode);
        $notification = new notificationController();
        $notification->sendNotification($request);
        return response()->json([
            'message' => 'Épisode créé avec succès',
            'Serie' => $serie
        ], 201);
    }
    public function updateEpisode(Request $request ,$id)
    {
        $request->validate([
            "titre" => "required",
            "description" => "required",
            "pathImage" => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:1000000',
            'video' => 'required|mimes:mp4,avi,mov|max:1000000000',
            "courteDescription" => "required",
            "dure" => "required",
            "videoID" => "required",
        ]);

        // Récupérer la saison de la vidéo
        $serie = serie::find($id);
        if (!$serie) {
            return response()->json(['message' => 'Vidéo non trouvée'], 404);
        }

        $serie->titre = $request->titre;
        $serie->description = $request->description;
        $serie->courteDescription = $request->courteDescription;

        $serie->pathImage = $request->file('pathImage')->store('images', 'public');
        $serie->dure = $request->dure;

        $serie->videoID = $request->videoID;
        $serie->statut = "Active";
        $serie->save();

        // Créer un service de streaming pour l'épisode
        $streaming = new serviceStreamingControllers();
        $streaming->updateStreamingEpisode($request, $request->videoID, $serie->episode);

        return response()->json([
            'message' => 'Épisode créé avec succès',
            'Serie' => $serie
        ], 201);
    }


    /**
     * Display the specified resource.
     */

    public function getVideo(string $id){
        $video = video::find($id);
        if (!$video) {
            return response()->json(['message' => 'Video non trouvé'], 404);
        }
        return response()->json($video);
    }
    public function getSerie(string $id){
        $serie = serie::find($id);
        if (!$serie) {
            return response()->json(['message' => 'Serie non trouvé'], 404);
        }
        return response()->json($serie);
    }
    public function CountVideo(){
        $videoCount = Video::count(); // Assurez-vous que la classe Video est correctement importée

        return response()->json($videoCount );
    }

    public function CountSerie(){
        $serieCount = Video::where("categorie",'serie')->count(); // Assurez-vous que la classe Serie est correctement importée
        return response()->json($serieCount);
    }

    public function CountFilm(){
        $filmCount = Film::count(); // Assurez-vous que la classe Film est correctement importée
        return response()->json($filmCount);
    }


    public function CountEvenement(){
        $evenementCount = evenement::count();
        return response()->json($evenementCount);
    }

    public function getallVideo($categorie){
        $allvideo = video::where("categorie",$categorie)->orderBy('created_at', 'desc')->get();
        return response()->json($allvideo);
    }
    public function getVideoActive($categorie){
        $allvideo = video::where("categorie",$categorie)
                           ->where('statut','Active')
                           ->orderBy('created_at', 'desc')
                           ->get();
        return response()->json($allvideo);
    }
    public function getallVideodure(){

        $allfilm = film::orderBy('created_at', 'desc')->get(['videoID','dure']);
        return response()->json($allfilm);
    }
    public function getallEvenementTemps(){

        $allevenement = evenement::orderBy('created_at', 'desc')->get(['videoID','date','heureDebut','heureFin',]);
        return response()->json($allevenement);
    }




    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function updateVideo(Request $request, string $id)
    {
        // Find the video by ID
        $video = Video::find($id);
        if (!$video) {
            return response()->json(['message' => 'Video not found'], 404);
        }

        // Validate the request
        $request->validate([
            "titre" => "required|string|max:255",
            "description" => "required|string",
            "categorie" => "required|string",
            "pathImage" => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:10000',
            'video' => 'nullable|mimes:mp4,avi,mov|max:10000000',
            "prix" => "required|numeric",
            "auteur" => "required|string|max:255",
            "courteDescription" => "required|string",
            "dure" => "required|string",
            "annee" => "required|integer",
            "type" => "required|string",
        ]);

        // Update video details
        $video->titre = $request->input('titre');
        $video->description = $request->input('description');
        $video->courteDescription = $request->input('courteDescription');
        $video->categorie = $request->input('categorie');
        $video->prix = $request->input('prix');
        $video->annee = $request->input('annee');
        $video->type = $request->input('type');
        $video->auteur = $request->input('auteur');
        $video->statut = "Active";

        // Handle pathImage
        if ($request->hasFile('pathImage')) {
            $pathImage = $request->file('pathImage')->store('images', 'public');
            $video->pathImage = $pathImage;
        }

        $video->save();

        // Update related records based on category
        if ($video->categorie === "film") {
            $films = Film::where("videoID", $id)->get();
            foreach ($films as $film) {
                $film->pathImage = $video->pathImage;
                $film->dure = $request->input('dure');
                $film->statut = "Active";
                $film->save();
            }

            $streaming = new ServiceStreamingControllers();
            $streaming->updateFilmStreaming($request, $id);

            return response()->json([
                'message' => 'Film modifié avec succès',
                'Film' => $films
            ], 201);
        }

        return response()->json($video);
    }

    public function updateVideoStatut(string $id)
    {
        $video = video::find($id);
        if (!$video) {
            return response()->json(['message' => 'Video non trouvé'], 404);
        }
        if ($video->statut==="Active"){
            $video->statut='Inactive';
            $video->save();
        }else if ($video->statut==="Inactive"){
            $video->statut='Active';
            $video->save();
        }
     return response()->json($video);
    }
    public function updateSerieStatut(string $id)
    {
        $serie = serie::find($id);
        if (!$serie) {
            return response()->json(['message' => 'Serie non trouvé'], 404);
        }
        if ($serie->statut==="Active"){
            $serie->statut='Inactive';
            $serie->save();
        }else if ($serie->statut==="Inactive"){
            $serie->statut='Active';
            $serie->save();
        }
     return response()->json($serie);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function deleteVideo(string $id)
    {
        $video = video::find($id);
        if (!$video) {
            return response()->json(['message' => 'Video non trouvé'], 404);
        }
        else if($video->categorie =="film"){
            $films = film::where("videoID",$id)->get();
            foreach ($films as $film) {
                $film->delete();
            }

        }
        else if($video->categorie =="serie"){
            $series = serie::where("videoID",$id)->get();
            foreach ($series as $serie) {
                $serie->delete();
            }
        }
        else if($video->categorie =="evenement"){
            $evenements = evenement::where("videoID",$id)->get();
            foreach ($evenements as $evenement) {
                $evenement->delete();
            }
        }
        $video->delete();
        return response()->json(['message' => 'Video supprimé avec succès']);
    }


    public function getVideoContenu(string $categorie,string $id)
    {
        $video = video::find($id);
        if (!$video) {
            return response()->json(['message' => 'Video non trouvé'], 404);
        }
        else if($video->categorie =="film"){
            $film = film::where("videoID",$id)->get();
            return response()->json($film);
        }
        else if($video->categorie =="serie"){
            $serie = serie::where("videoID",$id)->get();
            return response()->json($serie);
        }
        else if($video->categorie =="evenement"){
            $evenement = evenement::where("videoID",$id)->get();
            return response()->json($evenement);
        }
    }
    public function getAllEvenement(){
        $evenement = evenement::where('statut' , 'Active')->get();
        return response()->json($evenement);
    }
    public function getallCategorie(string $categorie)
    {
        // Filtrer les vidéos par catégorie
        if ($categorie === "film") {
            // Récupérer les films avec leurs types et années
            $films = video::select('type')->where('categorie','film') ->distinct()->get();
            return response()->json($films);
        } elseif ($categorie === "serie") {
            // Récupérer les séries avec leurs types et années
            $series = video::select('type')->where('categorie','serie')->distinct()->get();
            return response()->json($series);
        } else {
            return response()->json(['message' => 'Catégorie invalide'], 400);
        }
    }
    public function getallAnnee(string $categorie)
    {
        // Filtrer les vidéos par catégorie
        if ($categorie === "film") {
            // Récupérer les films avec leurs types et années
            $films = video::select('annee')->where('categorie','film')->distinct()->get();
            return response()->json($films);
        } elseif ($categorie === "serie") {
            // Récupérer les séries avec leurs types et années
            $series = video::select('annee')->where('categorie','serie')->distinct()->get();
            return response()->json($series);
        } else {
            return response()->json(['message' => 'Catégorie invalide'], 400);
        }
    }



    public function getallSerieDure(){
        $allSerie = serie::orderBy('created_at', 'desc')->get();
        return response()->json($allSerie);
    }
    public function getAllEpisodeSerie(string $id){
        $allSerie = serie::where('videoID',$id)->orderBy('created_at', 'desc')->get();
        return response()->json($allSerie);
    }

}
