<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\video;
use App\Models\transaction;
use App\Models\notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class notificationController extends Controller
{
    //

 public function markNotificationAsRead(string $id_notifi, string $id_user) {

        $notification = Notification::where('id', $id_notifi)->where('user_id', $id_user)->firstOrFail();
        if ($notification->read_at === null) {
            $notification->update(['read_at' => now()]);
        }

        return response()->json(['message' => 'Notification marked as read']);
    }
 public function getUnreadNotifications(string $id) {

        $notifications = notification::where('user_id',$id)->whereNull('read_at')->get(); // Récupère les notifications non lues
        return response()->json($notifications);
    }


    public function sendNotification(Request $request){
        $transactionUsers = transaction::where('video_id',$request->videoID)->get();
        $video = video::where('id',$request->videoID)->first();
        foreach($transactionUsers as $transactionUser){

            $user = User::find($transactionUser->utilisateur_id);
            $notification = new notification();
            $notification->user_id = $user->id;
            $notification->type = "alert";
            $notification->data = "Vous avez une nouvelle episode de votre serie ".$video->titre;
            $notification->save();
            //$user->notify(new \App\Notifications\CustomNotification($notification->data));
        }
        // Récupère un utilisateur


    }
}
