<!DOCTYPE html>
<html>
<head>
    <title>할일 수정</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        input, textarea { width: 100%; padding: 8px; margin: 5px 0; }
        button { padding: 10px 20px; cursor: pointer; margin: 10px 5px 0 0; }
    </style>
</head>
<body>
    <h1>할일 수정</h1>
    
    <form action="{{ route('tasks.update', $task) }}" method="POST">
        @csrf
        @method('PUT')
        
        <label>제목 *</label>
        <input type="text" name="title" value="{{ $task->title }}" required>
        
        <label>설명</label>
        <textarea name="description" rows="5">{{ $task->description }}</textarea>
        
        <label>
            <input type="checkbox" name="completed" {{ $task->completed ? 'checked' : '' }}>
            완료
        </label>
        
        <br>
        <button type="submit">수정</button>
        <a href="{{ route('tasks.index') }}"><button type="button">취소</button></a>
    </form>
</body>
</html>
