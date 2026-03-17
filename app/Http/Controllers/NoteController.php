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
        // DB notes 안에 내용 전부 가져오기
        $notes = Note::all();
        // unicode로 변환 내용을 보내기
        return response()->json($notes, 200, [], JSON_UNESCAPED_UNICODE);
    }

    // 새로운 메모장 작성
    public function store(Request $request)
    {
        // DB notes 안에 []의 내용을 만들기
        $note = Note::create([
            'title' => $request->title,
            'content' => $request->content
        ]);

        // 내용을 json현태로 보내기
        return response()->json($note, 201);
    }

    // 1개 메모장 취득
    public function show($id)
    {
        // 입력된 id 숫자의 내용을 보내기
        return Note::find($id);
    }

    // Update
    public function update(Request $request, $id)
    {
        // 입력된 id 숫자를 찾기
        $note = Note::find($id);

        // 그 id의 내용을 업데이트
        $note->update([
            'title' => $request->title,
            'content' => $request->content
        ]);

        // 내용을 DB notes에 보내기
        return $note;
    }

    // 메모장 삭제
    public function destroy($id)
    {
        // 입력된 id의 숫자를 찾기
        $note = Note::find($id);

        // 찾은 id의 내용을 삭제
        $note->delete();

        // 삭제된 결과를 화면에 json로 출력
        return response()->json(['message' => 'deleted']);
    }
}
