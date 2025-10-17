@extends('layouts.app')
@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">Posts</h1>

    @foreach ($posts as $post)
        <div class="border p-4 mb-4 rounded">
            <a href="{{ url('/post/'.$post['id']) }}" class="text-xl font-semibold text-blue-600">
                {{ $post['title'] }}
            </a>
            <p>{{ $post['content'] }}</p>
        </div>
    @endforeach
</div>
@endsection
