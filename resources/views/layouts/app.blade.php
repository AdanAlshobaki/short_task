<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Posts
        </h2>
    </x-slot>

    <div class="container mx-auto p-4">
        <h1 class="text-2xl font-bold mb-4">Posts</h1>

        @foreach ($posts as $post)
            <div class="border p-4 mb-4 rounded">
                <h2 class="text-xl font-semibold">{{ $post->title }}</h2>
                <p>{{ $post->body }}</p>
                <p class="text-sm text-gray-500">By: {{ $post->user->name }} | {{ $post->created_at->diffForHumans() }}</p>

                @auth
                    <a href="{{ route('posts.edit', $post->id) }}" class="text-blue-500 mr-2">Edit</a>

                    <form action="{{ route('posts.destroy', $post->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-500">Delete</button>
                    </form>
                @endauth

                <div class="mt-4 ml-4 border-t pt-2">
                    <h3 class="font-semibold">Comments</h3>

                    @foreach ($post->comments as $comment)
                        <div class="mb-2">
                            <p>{{ $comment->body }}</p>
                            <p class="text-sm text-gray-500">By: {{ $comment->user->name }}</p>
                        </div>
                    @endforeach

                    @auth
                        <form action="{{ route('comments.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="post_id" value="{{ $post->id }}">
                            <textarea name="body" rows="2" class="w-full border rounded p-2" placeholder="Add a comment"></textarea>
                            <button type="submit" class="bg-blue-500 text-white px-3 py-1 mt-1 rounded">Comment</button>
                        </form>
                    @endauth
                </div>
            </div>
        @endforeach
    </div>
</x-app-layout>
