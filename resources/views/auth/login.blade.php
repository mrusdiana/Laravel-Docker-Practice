<x-layout title="Login - Hackuliner">
    <form action="{{ route('login') }}" method="POST" class="max-w-md mx-auto bg-white p-6 rounded-xl border border-slate-200 space-y-4">
        @csrf
        <h1 class="text-xl font-bold">Login</h1>

        <div>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" class="w-full rounded-lg border px-3 py-2 text-sm">
            @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <input type="password" name="password" placeholder="Password" class="w-full rounded-lg border px-3 py-2 text-sm">
        </div>

        <label class="flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox" name="remember"> Ingat saya
        </label>

        <button type="submit" class="w-full py-2 rounded-lg bg-orange-600 text-white text-sm font-medium">Login</button>
    </form>
</x-layout>