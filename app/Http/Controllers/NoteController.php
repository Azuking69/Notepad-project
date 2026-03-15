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
        return $notes;
    }
}
