@extends('layouts.app')

@section('content')
    <h1>タスクの新規作成</h1>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf

        <p>
            タイトル<br>
            <input type="text" name="title" value="{{ old('title') }}">
        </p>

        <p>
            詳細<br>
            <textarea name="description">{{ old('description') }}</textarea>
        </p>

        <button type="submit">保存</button>
    </form>

    <p><a href="{{ route('tasks.index') }}">一覧に戻る</a></p>
@endsection
