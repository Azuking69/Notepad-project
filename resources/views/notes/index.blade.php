<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notes</title>
</head>
<body>
    <h1>Notes 일람</h1>

    <h2>메모장 작성</h2>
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

    <h2>일람</h2>

    @foreach($notes as $note)
        <div style="margin-bottom: 20px;">
            <h3>{{$note->title}}</h3>
            <p>{{$note->content}}</p>
        </div>
    @endforeach
</body>
</html>