<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tutti i Post
        </h2>

        @auth
            <p class="text-sm text-gray-500">
                Ruolo: {{ Auth::user()->role }}
            </p>
        @endauth
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if($posts->isEmpty())
                <p class="text-gray-500">Nessun post trovato.</p>
            @endif

            @foreach($posts as $post)
                <div class="border rounded p-4 shadow-sm">
                    <h3 class="text-lg font-semibold">
                        {{ $post->title }}
                    </h3>

                    <p class="text-sm text-gray-500 mb-2">
                        Categoria: {{ $post->category ?? 'Nessuna' }}
                    </p>

                    <p class="text-gray-700">
                        {{ Str::limit($post->body, 150) }}
                    </p>

                    <a href="{{ route('posts.show', $post) }}"
                       class="text-blue-600 hover:underline">
                        Leggi →
                    </a>
                </div>
            @endforeach

        </div>
    </div>
</x-app-layout>
