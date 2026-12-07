<x-layout title="Ideas">
    <section class="min-h-screen bg-slate-50 px-4 py-12 sm:px-6 sm:py-20">
        <div class="mx-auto max-w-2xl">
            <div class="mb-8">
                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-indigo-600">Your ideas</p>
                <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Get it out of your head.</h1>
                <p class="mt-3 text-base leading-7 text-slate-600">Capture an idea while it’s fresh. You can refine it later.</p>
            </div>

            <form method="POST" action="/ideas" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
                @csrf
                <label for="idea" class="mb-2 block text-sm font-semibold text-slate-800">What’s your idea?</label>
                <textarea
                    name="idea"
                    id="idea"
                    rows="6"
                    placeholder="Start with a few words…"
                    class="block w-full resize-y rounded-xl border border-slate-300 bg-white px-4 py-3 text-base leading-6 text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100"
                ></textarea>
                <div class="mt-5 flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-sm text-slate-500">A rough note is a great start.</p>
                    <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-200">
                        Save idea
                    </button>
                </div>
            </form>
        </div>
        <div class="ideas px-4 mt-10">
            <h2 class="ideas  text-3xl font-bold">Your ideas</h2>
            @if ($ideas->count())
                <ul class="list">
                    @foreach ($ideas as $idea)
                        <li class="item">{{ $idea->description }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>
    <section>

</x-layout>
