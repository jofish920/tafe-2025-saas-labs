<x-app-layout>
    <article>
        <header>
            <h3>Chirp #{{ $chirp->id }} (by {{ $chirp->user_id }})</h3>
        </header>
        <p>{{ $chirp->message }}</p>
        <a href="/chirps">List</a>
    </article>
</x-app-layout>
