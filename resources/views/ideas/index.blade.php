<x-layout title="Ideas">
    <section class="min-h-screen bg-slate-50 px-4 py-12 sm:px-6 sm:py-20">
        <div class="ideas px-4 mt-10">
            <h2 class="ideas  text-3xl font-bold">Your ideas</h2>
            @if ($ideas->count())
                <ul class="list">
                    @foreach ($ideas as $idea)
                        <li class="item">
                            <a href="/ideas/{{$idea->id}}">{{ $idea->description }}</a>
                        </li>
                    @endforeach
                </ul>
                <a class="underline" href="/ideas/create">Create a new One</a>
            @else
                <p>no ideas yer. <a href="/ideas/create" class="underline">Create a new One</a></p>
            @endif
        </div>
    </section>
    <section>
</x-layout>
