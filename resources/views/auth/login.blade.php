<x-layout title="Log in">
    <div class="mx-auto max-w-sm">
        <h1 class="font-heading text-4xl font-semibold">Log in</h1>

        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="email" class="block font-medium">Email</label>
                <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}"
                    @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                    class="mt-1 h-12 w-full rounded-lg border border-field bg-white px-3 aria-invalid:border-error">
                @error('email')
                    <p id="email-error" class="mt-1 text-sm text-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block font-medium">Password</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required
                    @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                    class="mt-1 h-12 w-full rounded-lg border border-field bg-white px-3 aria-invalid:border-error">
                @error('password')
                    <p id="password-error" class="mt-1 text-sm text-error">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="h-12 w-full rounded-lg bg-primary font-medium text-white">Log in</button>
        </form>

        <p class="mt-4 text-muted">
            New here? <a href="{{ route('register') }}" class="font-medium text-primary underline">Create an account</a>
        </p>
    </div>
</x-layout>
