<!DOCTYPE html>
<html>
<head>
    <title>새 할일 추가</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        input, textarea { width: 100%; padding: 8px; margin: 5px 0; }
        button { padding: 10px 20px; cursor: pointer; margin: 10px 5px 0 0; }
    </style>
</head>
<body>
    <h1>새 할일 추가</h1>
    
    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf
        
        <label>제목 *</label>
        <input type="text" name="title" required>
        
        <label>설명</label>
        <textarea name="description" rows="5"></textarea>
        
        <button type="submit">저장</button>
        <a href="{{ route('tasks.index') }}"><button type="button">취소</button></a>
    </form>
</body>
</html>
