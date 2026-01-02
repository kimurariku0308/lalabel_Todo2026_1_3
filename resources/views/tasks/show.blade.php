@extends('layouts.app')

@section('content')
<h1>{{ $task->title }}</h1>
<p>{{ $task->description }}</p>
<p>完了: {{ $task->is_completed ? 'はい' : 'いいえ' }}</p>
<a href="{{ route('tasks.index') }}">戻る</a>
@endsection
