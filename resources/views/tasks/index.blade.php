@extends('layouts.app')

@section('content')
<h1>タスク一覧</h1>
@if (session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif
<a href="{{ route('tasks.create') }}">新規作成</a>
<ul>
    @forelse ($tasks as $task)
        <li>
            {{ $task->title }}
            <a href="{{ route('tasks.edit', $task) }}">編集</a>
            <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('削除しますか？');">削除</button>
            </form>
        </li>
    @empty
        <li>タスクはありません</li>
    @endforelse
</ul>
@endsection
