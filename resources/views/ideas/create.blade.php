<x-layout title="Ideas">
    <div class="mx-auto max-w-2xl">
        <div class="mb-8">
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-primary">Create a new idea</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight sm:text-4xl">Get it out of your head.</h1>
            <p class="mt-3 text-base-content/70">Capture an idea while it’s fresh. You can refine it later.</p>
        </div>

        <form method="POST" action="/ideas" class="card border border-base-300 bg-base-100 shadow-sm">
            @csrf
            <div class="card-body p-5 sm:p-8">
                <label for="description" class="mb-2 block text-sm font-semibold">What’s your idea?</label>
                <textarea
                    name="description"
                    id="description"
                    rows="6"
                    placeholder="Start with a few words…"
                    class="textarea textarea-bordered min-h-36 w-full resize-y bg-base-200 leading-6 placeholder:text-base-content/40 focus:border-primary"
                ></textarea>

                <x-forms.error name='description' />
                <div class="mt-5 flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-sm text-base-content/60">A rough note is a great start.</p>
                    <button type="submit" class="btn btn-primary">Save idea</button>
                </div>
            </div>
        </form>
    </div>
</x-layout>
