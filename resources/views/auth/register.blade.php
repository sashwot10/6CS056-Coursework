<x-layout title="Create account">
    <div class="mx-auto max-w-sm">
        <h1 class="font-heading text-4xl font-semibold">Create account</h1>

        <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="name" class="block font-medium">Name</label>
                <input id="name" name="name" type="text" autocomplete="name" required value="{{ old('name') }}"
                    @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
                    class="mt-1 h-12 w-full rounded-lg border border-field bg-white px-3 aria-invalid:border-error">
                @error('name')
                    <p id="name-error" class="mt-1 text-sm text-error">{{ $message }}</p>
                @enderror
            </div>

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
                <label for="password" class="block font-medium">Password (at least 8 characters)</label>
                <input id="password" name="password" type="password" autocomplete="new-password" required
                    @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                    class="mt-1 h-12 w-full rounded-lg border border-field bg-white px-3 aria-invalid:border-error">
                @error('password')
                    <p id="password-error" class="mt-1 text-sm text-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block font-medium">Confirm password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required
                    @error('password_confirmation') aria-invalid="true" aria-describedby="password_confirmation-error" @enderror
                    class="mt-1 h-12 w-full rounded-lg border border-field bg-white px-3 aria-invalid:border-error">
                @error('password_confirmation')
                    <p id="password_confirmation-error" class="mt-1 text-sm text-error">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="h-12 w-full rounded-lg bg-primary font-medium text-white">Create account</button>
        </form>

        <p class="mt-4 text-muted">
            Already have an account? <a href="{{ route('login') }}" class="font-medium text-primary underline">Log in</a>
        </p>
    </div>
</x-layout>
