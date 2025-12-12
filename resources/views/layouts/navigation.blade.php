<nav class="bg-white border-b border-gray-200 p-4 flex justify-between">
    <div class="font-bold">
        <a href="{{ route('posts.index') }}">The Aulab Post</a>
    </div>

    <div class="flex gap-4 items-center">
        <a href="{{ route('posts.index') }}">Post</a>

        @auth
            <a href="{{ route('posts.create') }}">Nuovo Post</a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="text-red-600">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Registrati</a>
        @endauth
    </div>
</nav>

