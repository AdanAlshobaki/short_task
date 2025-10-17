<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Post
        </h2>
    </x-slot>

    <div class="container mx-auto p-4">
        <form action="{{ route('posts.update', $post->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block font-semibold">Title</label>
                <input type="text" name="title" value="{{ $post->title }}" class="w-full border p-2 rounded" required>
            </div>
            <div>
                <label class="block font-semibold">Body</label>
                <textarea name="body" rows="5" class="w-full border p-2 rounded" required>{{ $post->body }}</textarea>
            </div>
            <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Update</button>
        </form>
    </div>
</x-app-layout>
