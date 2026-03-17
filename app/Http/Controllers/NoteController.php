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

    // 새로운 메모장 작성
    public function store(Request $request)
    {
        $note = Note::create([
            'title' => $request->title,
            'content' => $request->content
        ]);

        return response()->json($note, 201);
    }

    // 1개 메모장 취득
    public function show($id)
    {
        return Note::find($id);
    }

    // Update
    public function update(Request $request, $id)
    {
        $note = Note::find($id);

        $note->update([
            'title' => $request->title,
            'content' => $request->content
        ]);

        return $note;
    }
}
