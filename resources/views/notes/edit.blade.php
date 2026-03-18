<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>메모 편집</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <h1>메모 편집</h1>

    @if($errors->any())
        <div style="color:red; margin-bottom: 20px;">
            <ul>
                @foreach($errors->all() as $error)
                <li>{{$error}}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/notes/{{$note->id}}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>주제</label><br>
            <input type="text" name="title" value="{{$note->title}}">
        </div>

        <div>
            <label>내용</label><br>
            <textarea name="content">{{$note->content}}</textarea>
        </div>

        <div>
            <label class="block mb-1 font-medium">디자인</label>
            <select name="style" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-400">
                <option value="red" {{ $note->style == 'red' ? 'selected' : '' }}>빨간색 메모</option>
                <option value="blue" {{ $note->style == 'blue' ? 'selected' : '' }}>파란색 메모</option>
                <option value="yellow" {{ $note->style == 'yellow' ? 'selected' : '' }}>노란 메모</option>
                <option value="green" {{ $note->style == 'green' ? 'selected' : '' }}>초록색 메모</option>
                <option value="pink" {{ $note->style == 'pink' ? 'selected' : '' }}>핑크 메모</option>
                <option value="paper" {{ $note->style == 'paper' ? 'selected' : '' }}>종이</option>
            </select>
        </div>

        <button type="submit">업데이트</button>
    </form>

    <br>
    <a href="/notes">돌아가기</a>
    
</body>
</html>