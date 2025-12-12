<x-app-layout>
    <h1 class="text-2xl font-bold mb-4">Modifica Post</h1>

    <form action="{{ route('posts.update', $post) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block font-semibold mb-1">Titolo</label>
            <input type="text" name="title" class="w-full border p-2 rounded"
                   value="{{ $post->title }}">
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-1">Contenuto</label>
            <textarea
                name="content"
                rows="10"
                class="w-full border rounded p-3"
            >{{ $post->content }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-1">Categoria</label>
            <input type="text" name="category" class="w-full border p-2 rounded"
                   value="{{ $post->category }}">
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-1">Nuova immagine (opzionale)</label>
            <input type="file" name="image">
        </div>

        <button class="bg-blue-600 text-white px-4 py-2 rounded">
            Aggiorna
        </button>
    </form>
</x-app-layout>
