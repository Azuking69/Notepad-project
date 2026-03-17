<?php

namespace App\Http\Controllers;

// import
use App\Models\Note;
use Illuminate\Http\Request;

class NotePageController extends Controller
{
    // 메모장 전부 확인 화면 표시
    public function index()
    {
        // DB에서 note를 다 가져오기
        $notes = Note::latest()->get();
        // 화면에 출력
        return view('notes.index', compact('notes'));
    }

    // 새로운 메모장 작성 화면 표시
    public function store(Request $request)
    {
        // 빈 내용을 오류로 바꾸기
        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
        ]);

        // 내용을 DB에 저장
        Note::create([
            'title' => $request->title,
            'content' => $request->content,
        ]);

        // 저장후 다시 index에 돌아가기
        return redirect('/notes')->with('success', '저장되었습니다.');
    }
}
