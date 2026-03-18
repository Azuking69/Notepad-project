<?php

namespace App\Http\Controllers;

// import
use App\Models\Note;
use Illuminate\Http\Request;

class NotePageController extends Controller
{
    // 메모장 전부 확인 화면 표시
    public function index(Request $request)
    {
        // URL에서 label를 취득
        $label = $request->query('label');

        // label이 있을 때
        if ($label) {
            $notes = \App\Models\Note::where('label', $label)->latest()->get();
        // 없을 때 전부 취득
        } else {
            $notes = \App\Models\Note::latest()->get();
        }

        // DB에 있는 label를 중복되지 않도록 모음
        $labels = Note::whereNotNull('label')
        ->where('label', '!=', '')
        ->select('label')
        ->distinct()
        ->orderBy('label')
        ->pluck('label');

        // 화면에 출력
        return view('notes.index', compact('notes', 'label', 'labels'));
    }

    // 새로운 메모장 작성 화면 표시
    public function store(Request $request)
    {
        // 빈 내용을 오류로 바꾸기
        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'style' => 'required|in:red,blue,yellow,green,pink,paper',
            'label' => 'nullable|max:50',
        ]);

        // 내용을 DB에 저장
        Note::create([
            'title' => $request->title,
            'content' => $request->content,
            'style' => $request->style,
            'label' => $request->label
        ]);

        // 저장후 다시 index에 돌아가기
        return redirect('/notes')->with('success', '저장되었습니다.');
    }

    // 1개 메모장 편집 화면 표시
    public function edit($id)
    {
        // 메모장 1개 가져오기
        $note = Note::findOrFail($id);
        return view('notes.edit', compact('note'));
    }

    // Update 화면 표시
    public function update(Request $request, $id)
    {
        // 
        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'style' => 'required|in:red,blue,yellow,green,pink,paper',
            'label' => 'nullable|max:50',
        ]);

        $note = Note::findOrFail($id);

        // 내용을 DB에 저장
        $note->update([
            'title' => $request->title,
            'content' => $request->content,
            'style' => $request->style,
            'label' => $request->label,
        ]);

        // 저장후 다시 index에 돌아가기
        return redirect('/notes')->with('success', '업데이트했습니다.');
    }

    // 메모장 삭제 화면 표시
    public function destroy($id)
    {
        $note = Note::findOrFail($id);
        $note->delete();

        // 삭제후 다시 index에 돌아가기
        return redirect('/notes')->with('success', '삭제되었습니다.');
    }
}
