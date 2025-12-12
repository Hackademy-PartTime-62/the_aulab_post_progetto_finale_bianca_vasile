<x-app-layout>
    <h1 class="text-2xl font-bold">{{ $post->title }}</h1>
    <p class="text-gray-600">{{ $post->category }}</p>

    @if($post->image)
        <img src="{{ asset('storage/'.$post->image) }}" class="my-4 max-w-md">
    @endif

    <p class="mt-4">{{ $post->content }}</p>

    @if(auth()->id() === $post->user_id)
        <a href="{{ route('posts.edit', $post) }}" class="text-blue-600">Modifica</a>
    @endif
</x-app-layout>
