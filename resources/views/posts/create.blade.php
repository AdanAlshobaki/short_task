<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Create Post
        </h2>
    </x-slot>

    <div class="container mx-auto p-4">
        <form action="{{ route('posts.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block font-semibold">Title</label>
                <input type="text" name="title" class="w-full border p-2 rounded" required>
            </div>
            <div>
                <label class="block font-semibold">Body</label>
                <textarea name="body" rows="5" class="w-full border p-2 rounded" required></textarea>
            </div>
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Save</button>
        </form>
    </div>
</x-app-layout>
