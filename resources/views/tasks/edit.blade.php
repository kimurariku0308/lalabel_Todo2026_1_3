@extends('layouts.app')

@section('content')
<h1>タスクの編集</h1>
@if ($errors->any())
    <ul style="color: red;">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    @ul>
@endif
<form action="{{ route('tasks.update', $task) }}" method="POST">
    @csrf
    @method('PUT')
    <p>
        タイトル<br>
        <input type="text" name="title" value="{{ old('title', $task->title) }}">
    </p>
    <p>
        詳細<br>
        <textarea name="description">{{ old('description', $task->description) }}</textarea>
    </p>
    <p>
        完了<br>
        <input type="checkbox" name="is_completed" value="1" {{ $task->is_completed ? 'checked' : '' }}>
    </p>
    <button type="submit">更新</button>
</form>
@endsection
