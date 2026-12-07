<x-layout title="Ideas">
    <section class="mx-auto max-w-3xl">
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-primary">Your idea board</p>
                <h1 class="mt-2 text-3xl font-bold tracking-tight sm:text-4xl">Your ideas</h1>
            </div>
            <a class="btn btn-primary" href="/ideas/create">Create an idea</a>
        </div>
            @if ($ideas->count())
                <ul class="space-y-3">
                    @foreach ($ideas as $idea)
                        <li class="card border border-base-300 bg-base-100 shadow-sm transition hover:border-primary/50 hover:shadow-md">
                            <a class="card-body p-5 text-base-content transition hover:text-primary sm:p-6" href="/ideas/{{ $idea->id }}">
                                <span class="line-clamp-3">{{ $idea->description }}</span>
                                <span class="mt-2 text-sm text-base-content/60">View idea <span aria-hidden="true">→</span></span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="card border border-base-300 bg-base-100 shadow-sm">
                    <div class="card-body items-center py-12 text-center">
                        <h2 class="card-title">Your board is ready</h2>
                        <p class="text-base-content/70">Capture the first idea and build from there.</p>
                        <a href="/ideas/create" class="btn btn-primary mt-3">Create your first idea</a>
                    </div>
                </div>
            @endif
    </section>
</x-layout>
