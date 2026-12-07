<x-layout title="Ideas">
    <section class="min-h-screen bg-slate-50 px-4 py-12 sm:px-6 sm:py-20">
        <div class="ideas px-4 mt-10">
            <h2 class="ideas  text-3xl font-bold">Your idea</h2>
            <div class="item mt-2">{{ $idea->description }}</div>
            <a class="mt-6 inline-block rounded-md px-3 py-2 bg-indigo-500" href="/ideas/{{$idea-> id }}/edit">edit</a>
        </div>

    </section>
    <section>

</x-layout>
