<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>메모 편집</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900">
    <div class="max-w-2xl mx-auto px-4 py-10">
        <div class="bg-white rounded-2xl shadow p-6">
            <h1 class="text-3xl font-bold mb-6">메모 편집</h1>

            @if($errors->any())
                <div class="mb-4 rounded-lg bg-red-100 px-4 py-3 text-red-700">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{$error}}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="/notes/{{$note->id}}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block mb-1 font-medium">분류명</label>
                    <input type="text" name="label"
                        value="{{ $note->label }}"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2">
                </div>

                <div>
                    <label class="block mb-1 font-medium">주제</label><br>
                    <input type="text" name="title" value="{{$note->title}}"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-400">
                </div>

                <div>
                    <label class="block mb-1 font-medium">내용</label><br>
                    <textarea name="content" class="w-full rounded-lg border border-gray-300 px-3 py-2 min-h-[140px] focus:outline-none focus:ring-2 focus:ring-gray-400"
                    >{{$note->content}}</textarea>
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

                <div class="flex items-center gap-2">
                    <button type="submit" class="rounded-lg bg-gray-900 px-4 py-2 text-white hover:bg-gray-700">업데이트</button>
                    <a href="/notes" class="inline-block rounded-lg bg-gray-200 px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-300">돌아가기</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>