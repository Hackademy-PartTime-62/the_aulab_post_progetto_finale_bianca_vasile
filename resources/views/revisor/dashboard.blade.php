<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Revisore
        </h2>
        <p class="text-sm text-gray-500">
            Ruolo: {{ Auth::user()->role }}
        </p>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if($posts->isEmpty())
                <p class="text-gray-500">Nessun post da revisionare.</p>
            @endif

            @foreach($posts as $post)
                <div class="border rounded p-4 shadow-sm">
                    <h3 class="text-lg font-semibold">
                        {{ $post->title }}
                    </h3>

                    <p class="text-sm text-gray-500 mb-2">
                        Categoria: {{ $post->category ?? 'Nessuna' }}
                    </p>

                    <p class="mb-4">
                        {{ Str::limit($post->body, 200) }}
                    </p>

                    <div class="flex gap-3">
                        <form method="POST" action="{{ route('revisor.accept', $post) }}">
                            @csrf
                            @method('PATCH')
                            <button class="bg-green-600 text-white px-4 py-2 rounded">
                                Accetta
                            </button>
                        </form>

                        <form method="POST" action="{{ route('revisor.reject', $post) }}">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-600 text-white px-4 py-2 rounded">
                                Rifiuta
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
</x-app-layout>
