<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Models\Message;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index()
    {
        $messages = Message::query()->latest()->limit(50)->get()->reverse()->values();

        return view('chat', compact('messages'));
    }

    public function store(Request $request)
    {
        $message = Message::create([
            'user_name' => $request->string('user_name'),
            'body' => $request->string('body'),
        ]);

        broadcast(new MessageSent($message))->toOthers();

        return response()->json($message, 201);
    }
}
