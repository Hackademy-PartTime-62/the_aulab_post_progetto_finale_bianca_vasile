<x-layout>
    <div class="container py-5">

        <h1 class="mb-4">Post da revisionare</h1>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @forelse($posts as $post)
            <div class="card mb-3">
                <div class="card-body">
                    <h5>{{ $post->title }}</h5>
                    <p>{{ Str::limit($post->content, 100) }}</p>

                    <form action="{{ route('revisor.posts.accept', $post) }}" method="POST" class="d-inline">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-success">Accetta</button>
                    </form>

                    <form action="{{ route('revisor.posts.reject', $post) }}" method="POST" class="d-inline">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-danger">Rifiuta</button>
                    </form>
                </div>
            </div>
        @empty
            <p>Nessun post da revisionare.</p>
        @endforelse

    </div>
</x-layout>
