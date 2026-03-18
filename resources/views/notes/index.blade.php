<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notes</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <h1>메모장 작성</h1>

    <!-- 저장 성공하면 -->
    @if (session('success'))
        <div style="color: green;">
            {{ session('success') }}
        </div>
    @endif
    <!-- 실수하면 -->
    @if ($errors->any())
        <div style="color: red; margin-bottom: 20px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/notes" method="POST">
        @csrf
        <div>
            <label>주제</label><br>
            <input type="text" name="title">
        </div>
        <div>
            <label>내용</label><br>
            <textarea name="content"></textarea>
        </div>
        <button type="submit">저장</button>
    </form>

    <hr>

    <h1>일람</h1>

    @foreach($notes as $note)
        <div style="margin-bottom: 20px;">
            <h3>{{$note->title}}</h3>
            <p>{{$note->content}}</p>

            <a href="/notes/{{$note->id}}/edit">편집</a>

            <form action="/notes/{{$note->id}}" method="POST" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit">삭제</button>
            </form>
        </div>
    @endforeach
</body>
</html>