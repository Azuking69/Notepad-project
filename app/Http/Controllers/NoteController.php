<?php

namespace App\Http\Controllers;

// import
use Illuminate\Http\Request;
use App\Models\Note;

class NoteController extends Controller
{
    // note table의 데이터 취득
    public function index()
    {
        $notes = Note::all();
        return response()->json($notes, 200, [], JSON_UNESCAPED_UNICODE);
    }

    // create notepad
    public function store(Request $request)
    {
        $note = Note::create([
            'title' => $request->title,
            'content' => $request->content
        ]);

        return response()->json($note, 201);
    }
}
