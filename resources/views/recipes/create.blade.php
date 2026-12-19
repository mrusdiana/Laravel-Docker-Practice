<x-layout title="Tambah Resep - Hackuliner">
    <div class="max-w-2xl mx-auto">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold">Tambah Resep Baru</h1>
                <p class="text-slate-500 text-sm">Lengkapi detail masakan khas yang ingin ditambahkan.</p>
            </div>
            <a href="{{ route('recipes.index')}}" class="text-sm text-slate-600 hover:text-orange-600">
                &larr; Kembali
            </a>
        </div>

        <form action="{{ route('recipes.store') }}" method="POST"
            class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-5">
            @csrf
            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nama Resep</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}"
                    placeholder="Contoh: Nasi Goreng Kampung"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500">
                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="origin" class="block text-sm font-medium text-slate-700 mb-1">Daerah Asal</label>
                    <input type="text" name="origin" id="origin" value="{{ old('origin') }}"
                        placeholder="Contoh: Jawa Barat"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500">
                    @error('origin')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="category" class="block text-sm font-medium text-slate-700 mb-1">Kategori</label>
                    <select name="category" id="category" value="{{ old('category') }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500 bg-white">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach (['Makanan Utama', 'Jajanan', 'Minuman', 'Sambal', 'Kue'] as $cat)
                            <option value="{{ $cat }}" {{ old('category') === $cat ? 'selected' : '' }}>
                                {{ $cat }} </option>
                        @endforeach
                    </select>
                    @error('category')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="image" class="block text-sm font-medium text-slate-700 mb-1">URL Gambar</label>
                <input type="url" name="image" id="image" value="{{ old('image') }}"
                    placeholder="https://images.unsplash.com/..."
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500">
                @error('image')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Deskripsi</label>
                <textarea name="description" id="description" rows="4"
                    placeholder="Ceritakan cita rasa dan bahan utama resep ini..." 
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route(('recipes.index'))}}"
                    class="px-4 py-2 text-sm rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit"
                    class="px-5 py-2 text-sm font-medium rounded-lg bg-orange-600 text-white hover:bg-orange-700">
                    Simpan Resep
                </button>
            </div>
        </form>
    </div>
</x-layout>
