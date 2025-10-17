<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $post->title }}
        </h2>
    </x-slot>

    <div class="container mx-auto p-4">
        <p>{{ $post->body }}</p>

        <div class="mt-4">
            <a href="{{ route('posts.edit', $post->id) }}" class="bg-green-500 text-white px-4 py-2 rounded">Edit</a>
            <a href="{{ route('posts.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Back</a>
        </div>
    </div>
</x-app-layout>
