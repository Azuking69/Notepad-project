<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>메모장</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900">
    <div class="max-w-4xl mx-auto px-4 py-10">
        <div class="bg-white rounded-2xl shadow p-6 mb-8">
            <h1 class="text-3xl font-bold mb-6">메모장 작성</h1>

            <!-- 저장 성공하면 -->
            @if (session('success'))
                <div class="mb-4 rounded-lg bg-green-100 px-4 py-3 text-green-700">
                    {{ session('success') }}
                </div>
            @endif
            <!-- 실수하면 -->
            @if ($errors->any())
                <div class="mb-4 rounded-lg bg-red-100 px-4 py-3 text-red-700">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="/notes" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block mb-1 font-medium">분류명</label>
                    <input type="text" name="label"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2">
                </div>
                <div>
                    <label class="block mb-1 font-medium">주제</label><br>
                    <input type="text" name="title" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-400">
                </div>
                <div>
                    <label class="block mb-1 font-medium">내용</label><br>
                    <textarea name="content" class="w-full rounded-lg border border-gray-300 px-3 py-2 min-h-[120px] focus:outline-none focus:ring-2 focus:ring-gray-400"></textarea>
                </div>
                <div>
                    <label class="block mb-1 font-medium">디자인</label>
                    <select name="style" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-400">
                        <option value="red">빨간색 메모</option>
                        <option value="blue">파란색 메모</option>
                        <option value="yellow">노란 메모</option>
                        <option value="green">초록색 메모</option>
                        <option value="pink">핑크 메모</option>
                        <option value="paper">종이 메모</option>
                    </select>
                </div>

                <button type="submit" class="rounded-lg bg-gray-900 px-4 py-2 text-white hover:bg-gray-700">저장</button>
            </form>

            <hr>

            <h1 class="text-3xl font-bold mb-6">일람</h1>
            <!-- Controller에서 선택한 분류를 보내기 -->
            <div class="mb-4 flex flex-wrap gap-2">
                <a href="/notes"
                class="rounded-lg px-3 py-1 text-sm {{ empty($label) ? 'bg-gray-900 text-white' : 'bg-gray-200 text-gray-900' }}">
                    전체
                </a>

                @foreach ($labels as $item)
                    <a href="/notes?label={{ urlencode($item) }}"
                    class="rounded-lg px-3 py-1 text-sm {{ $label === $item ? 'bg-gray-900 text-white' : 'bg-gray-200 text-gray-900' }}">
                        {{ $item }}
                    </a>
                @endforeach
            </div>

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($notes as $note)
                @php
                    $styleClass = match($note->style) {
                        'red' => 'bg-red-100 rotate-1',
                        'blue' => 'bg-blue-100 -rotate-1',
                        'green' => 'bg-green-100 rotate-1',
                        'pink' => 'bg-pink-100 -rotate-1',
                        'paper' => 'bg-yellow-50 border-2 border-dashed border-yellow-300',
                        default => 'bg-yellow-100 rotate-1',
                    };
                @endphp

                <div class="rounded-2xl p-4 shadow-md border border-gray-200 {{ $styleClass }}">
                    <div class="mx-auto mb-3 h-3 w-12 rounded bg-gray-300"></div>

                        @if($note->label)
                            <div class="text-xs mb-2 font-bold text-gray-600">
                                # {{ $note->label }}
                            </div>
                        @endif

                        <h3 class="text-xl font-bold mb-2 break-words">{{$note->title}}</h3>
                        <p class="text-gray-800 whitespace-pre-line break-words min-h-[80px]">{{$note->content}}</p>

                        <div class="mt-4 flex items-center gap-2">
                            <a href="/notes/{{$note->id}}/edit" class="inline-block rounded-lg bg-gray-200 px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-300">편집</a>

                            <form action="/notes/{{$note->id}}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg bg-red-500 px-4 py-2 text-sm font-medium text-white hover:bg-red-600">삭제</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</body>
</html>