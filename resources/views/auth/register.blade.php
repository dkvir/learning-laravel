<x-layout>
    <section class="mx-auto max-w-md">
        <div class="mb-8 text-center">
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-primary">Create your account</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight">Register</h1>
            <p class="mt-3 text-base-content/70">Sign up to start saving your ideas.</p>
        </div>

        <form method="POST" action="/register" class="card border border-base-300 bg-base-100 shadow-sm">
            @csrf
            <div class="card-body gap-5 p-5 sm:p-8">

                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold">Username</label>
                    <input
                        type="name"
                        name="name"
                        id="name"
                        value="{{ old('name') }}"
                        autocomplete="name"
                        required
                        autofocus
                        class="input input-bordered w-full bg-base-200"
                        placeholder="John Doe"
                    >
                    <x-forms.error name="name" />
                </div>

                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold">Email address</label>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        value="{{ old('email') }}"
                        autocomplete="email"
                        required
                        autofocus
                        class="input input-bordered w-full bg-base-200"
                        placeholder="you@example.com"
                    >
                    <x-forms.error name="email" />
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold">Password</label>
                    <input
                        type="password"
                        name="password"
                        id="password"
                        autocomplete="new-password"
                        required
                        class="input input-bordered w-full bg-base-200"
                        placeholder="Create a password"
                    >
                    <x-forms.error name="password" />
                </div>

                <button type="submit" class="btn btn-primary mt-1 w-full" data-test="register-button">Create account</button>
            </div>
        </form>
    </section>
</x-layout>
