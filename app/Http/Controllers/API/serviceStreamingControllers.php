<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Models\serviceStreaming;
use App\Http\Controllers\Controller;

class serviceStreamingControllers extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function listServiceStreaming()
    {
        $listStreaming = serviceStreaming::all();
        return response()->json($listStreaming);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function createStreaming(Request $request, $videoID,$episode)
    {
        $request->validate([
            'video' => 'required|mimes:mp4,avi,mov|max:100000000000',
        ]);
        if ($request->hasFile('video')) {

            // Enregistrer la vidéo dans la base de données
            $videoModel = new serviceStreaming();
            $videoModel->videoData = $request->file('video')->store('videos/film','public');;
            $videoModel->videoID = $videoID;
            $videoModel->episode = $episode;
            $videoModel->statut = "Active";
            $videoModel->save();

            return response()->json(['message' => 'Video uploaded successfully'],200);
        }

        return response()->json(['message' => 'No video file found'], 400);

    }

    public function createUrl(Request $request){
        $request->validate([
            'videoData' => 'required',
            'videoID' => 'required',
        ]);

        $service = new serviceStreaming();
        $service->videoData =$request->videoData ;
        $service->videoID =$request->videoID ;
        $service->save();
        return response()->json($service);
    }
    public function updateEvenement(Request $request,$id ){
        $oneStreaming = serviceStreaming::where('videoID',$id)->first();
        if (!$oneStreaming) {
            return response()->json(['message' =>$request->videoData], 404);
        }
        $request->validate([
            'videoData' => 'required',
        ]);


        $oneStreaming->videoData =$request->videoData ;
        $oneStreaming->save();
        return response()->json($oneStreaming);
    }

    /**
     * Display the specified resource.
     */

    public function getServiceStreaming(string $id)
    {
        $oneStreaming = serviceStreaming::where('videoID', $id)->first();
        return response()->json($oneStreaming);
    }
    public function getALLServiceStreaming(string $id)
    {
        $oneStreaming = serviceStreaming::where('videoID', $id)->get();
        return response()->json($oneStreaming);
    }
    public function getServiceSerieStreaming(string $episode,string $id)
    {
        $oneStreaming = serviceStreaming::where('videoID', $id)
                                         ->where('episode', $episode)
                                         ->first();
        return response()->json($oneStreaming);
    }
    /**
     * Update the specified resource in storage.
     */
    public function updateFilmStreaming(Request $request, string $id)
    {
        $request->validate([
            'video' => 'required|mimes:mp4,avi,mov|max:100000000000',
        ]);
        if ($request->hasFile('video')) {

            // Enregistrer la vidéo dans la base de données
            $videoModel = serviceStreaming::where("videoID",$id)->first();
            $videoModel->videoData = $request->file('video')->store('videos/film','public');;
            $videoModel->videoID = $id;
            $videoModel->statut = "Active";
            $videoModel->save();

            return response()->json(['message' => 'Video uploaded successfully'],200);
        }

        return response()->json(['message' => 'No video file found'], 400);

    }
    public function updateStreamingEpisode(Request $request, string $id)
    {
        $request->validate([
            'video' => 'required|mimes:mp4,avi,mov|max:100000000000',
        ]);
        if ($request->hasFile('video')) {

            // Enregistrer la vidéo dans la base de données
            $videoModel = serviceStreaming::where("videoID",$id)->first();
            $videoModel->videoData = $request->file('video')->store('videos/film','public');;
            $videoModel->videoID = $id;
            $videoModel->statut = "Active";
            $videoModel->save();

            return response()->json(['message' => 'Video uploaded successfully'],200);
        }

        return response()->json(['message' => 'No video file found'], 400);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
