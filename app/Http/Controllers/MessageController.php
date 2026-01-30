<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\projet;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Notifications\NewMessageNotification;

class MessageController extends Controller
{
  // Affiche la conversation entre utilisateur connecté et $user (étudiant ou enseignant)
    public function show(User $user)
    {
        $authUser = Auth::user();
        // Filtrer pour que enseignant ne parle qu'à étudiant et inversement
        if ($authUser->role == 'freelancer' && $user->role != 'client') {
            abort(403, 'Les freelancers ne peuvent parler qu\'aux client.');
        }

        if ($authUser->role == 'client' && $user->role != 'freelancer') {
            abort(403, 'Les clients ne peuvent parler qu\'aux freelancer.');
        }

        // Récupérer messages entre les deux
        $messages = Message::where(function($q) use ($authUser, $user) {
            $q->where('sender_id', $authUser->id)
              ->where('receiver_id', $user->id);
        })->orWhere(function($q) use ($authUser, $user) {
            $q->where('sender_id', $user->id)
              ->where('receiver_id', $authUser->id);
        })->orderBy('created_at', 'asc')->get();

        return view('messages.show', compact('messages', 'user'));
    }

    // Envoyer un message
    public function store(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message' => 'required|string|max:1000',
        ]);

        $authUser = Auth::user();
        $receiver = User::findOrFail($request->receiver_id);

        // Validation des rôles (comme dans show)
        if ($authUser->role == 'freelancer' && $receiver->role != 'client') {
            abort(403, 'Les freelancers ne peuvent parler qu\'aux client.');
        }

        if ($authUser->role == 'client' && $receiver->role != 'freelancer') {
            abort(403, 'Les clients ne peuvent parler qu\'aux freelancer.');
        }

     $message = Message::create([
    'sender_id' => $authUser->id,
    'receiver_id' => $receiver->id,
    'message' => $request->message,
]);

// Maintenant $message existe, on peut envoyer la notification
$receiver->notify(new NewMessageNotification($message, $authUser));

        return redirect()->route('messages.show', $receiver->id)->with('success', 'Message envoyé avec succès.');
    }


    public function checkNew($id)
{
    $lastMessage = message::where('receiver_id', $id)
                          ->where('is_read', false)
                          ->latest()
                          ->first();

    if ($lastMessage) {
        return response()->json([
            'new' => true,
            'message' => $lastMessage->message,
            'sender' => $lastMessage->sender->name,
            'created_at' => $lastMessage->created_at->format('H:i'),
        ]);
    }

    return response()->json(['new' => false]);
}
}
