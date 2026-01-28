<!DOCTYPE html>
<html>
<head>
    <title>할일 목록</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .task { border: 1px solid #ddd; padding: 10px; margin: 10px 0; }
        .completed { background-color: #d4edda; }
        button { margin: 5px; padding: 5px 10px; cursor: pointer; }
    </style>
</head>
<body>
    <h1>할일 목록</h1>
    <a href="{{ route('tasks.create') }}"><button>새 할일 추가</button></a>
    
    @foreach($tasks as $task)
        <div class="task {{ $task->completed ? 'completed' : '' }}">
            <h3>{{ $task->title }}</h3>
            <p>{{ $task->description }}</p>
            <p>상태: {{ $task->completed ? '완료' : '미완료' }}</p>
            
            <a href="{{ route('tasks.edit', $task) }}"><button>수정</button></a>
            
            <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit">삭제</button>
            </form>
        </div>
    @endforeach
</body>
</html>
