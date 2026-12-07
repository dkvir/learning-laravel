<x-layout title="Ideas">
    <section class="mx-auto max-w-3xl">
        <a href="/ideas" class="link link-hover text-sm text-base-content/60">← Back to ideas</a>
        <article class="card mt-5 border border-base-300 bg-base-100 shadow-sm">
            <div class="card-body p-6 sm:p-8">
                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-primary">Your idea</p>
                <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">{{ $idea->description }}</h1>
                <div class="card-actions mt-4">
                    <a class="btn btn-primary" href="/ideas/{{ $idea->id }}/edit">Edit idea</a>
                </div>
            </div>
        </article>
    </section>
</x-layout>
