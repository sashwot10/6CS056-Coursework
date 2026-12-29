<x-layout title="Account">
    <div class="mx-auto max-w-sm">
        <h1 class="font-heading text-4xl font-semibold">Account</h1>
        <p class="mt-2 text-muted">You are logged in as {{ auth()->user()->name }}.</p>

        <form method="POST" action="{{ route('logout') }}" class="mt-6">
            @csrf
            <button type="submit" class="h-12 w-full rounded-lg bg-primary font-medium text-white">Log out</button>
        </form>
    </div>
</x-layout>
