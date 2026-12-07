<x-layout title="Ideas">
    <section>
        <div class="mx-auto max-w-2xl">
            <div class="mb-8">
                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-primary">Edit your idea</p>
            </div>

            <form method="POST" action="/ideas/{{ $idea->id }}" class="card border border-base-300 bg-base-100 shadow-sm">
                @csrf
                @method('PATCH')
                <div class="card-body p-5 sm:p-8">
                    <label for="description" class="mb-2 block text-sm font-semibold">Edit your idea</label>
                    <textarea
                        name="description"
                        id="description"
                        rows="6"
                        placeholder="Start with a few words…"
                        class="textarea textarea-bordered min-h-36 w-full resize-y bg-base-200 leading-6 placeholder:text-base-content/40 focus:border-primary"
                    >{{ $idea->description }}</textarea>
                    <x-forms.error name='description' />
                    <div class="mt-5 flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-sm text-base-content/60">A rough note is a great start.</p>
                        <button type="submit" class="btn btn-primary">
                            Update idea
                        </button>

                        <button form="delete-idea-form" type="submit" class="btn btn-error">
                            Delete
                        </button>
                    </div>
                </div>
            </form>

            <form id="delete-idea-form" method="POST" action="/ideas/{{$idea -> id}}">
                @csrf
                @method('DELETE')
            </form>
        </div>
    </section>
</x-layout>
