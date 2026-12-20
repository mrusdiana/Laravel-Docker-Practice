<x-layout title="Register - Hackuliner">
    <form action="{{ route('register') }}" method="POST" class="max-w-md mx-auto bg-white p-6 rounded-xl border border-slate-200 space-y-4">
        @csrf
        <h1 class="text-xl font-bold">Daftar Akun</h1>

        <div>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama" class="w-full rounded-lg border px-3 py-2 text-sm">
            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" class="w-full rounded-lg border px-3 py-2 text-sm">
            @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <input type="password" name="password" placeholder="Password" class="w-full rounded-lg border px-3 py-2 text-sm">
            @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" class="w-full rounded-lg border px-3 py-2 text-sm">
        </div>

        <button type="submit" class="w-full py-2 rounded-lg bg-orange-600 text-white text-sm font-medium">Daftar</button>
    </form>
</x-layout>