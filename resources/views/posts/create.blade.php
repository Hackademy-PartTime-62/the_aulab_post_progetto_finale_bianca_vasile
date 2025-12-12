<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Nuovo Post
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('posts.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="mb-4">
                    <label class="block font-semibold">Titolo</label>
                    <input type="text" name="title" class="w-full border rounded p-2" required>
                </div>

                <div class="mb-4">
                    <label class="block font-semibold">Contenuto</label>
                    <textarea
                        name="content"
                        rows="10"
                        class="w-full border rounded p-2"
                        placeholder="Scrivi qui il testo dell’articolo..."
                        required
                    ></textarea>
                </div>

                <div class="mb-4">
                    <label class="block font-semibold">Categoria</label>
                    <input type="text" name="category" class="w-full border rounded p-2" required>
                </div>

                <div class="mb-4">
                    <label class="block font-semibold">Immagine</label>
                    <input type="file" name="image">
                </div>

                <button class="bg-green-600 text-white px-4 py-2 rounded">
                    Salva
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
