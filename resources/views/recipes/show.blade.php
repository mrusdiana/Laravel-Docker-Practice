<x-layout :title="$recipe->name . ' - Hackuliner'">
    <div class="max-w-3xl mx-auto">
        @if (session('success'))
            <div class="mb-6 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700">
                {{ session('success') }}
            </div>
        @endif
        <a href="{{ route('recipes.index') }}" class="inline-block mb-6 text-sm text-slate-600 hover:text-orange-600">
            &larr; Kembali ke Koleksi Resep
        </a>

        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
            <img src="{{ $recipe->image }}" alt="{{ $recipe->name }}" class="w-full h-72 sm:h-96 object-cover">

            <div class="p-6 sm:p-8">
                <div class="flex items-center gap-3 mb-3">
                    <span class="text-xs font-semibold px-3 py-1 rounded-full bg-orange-100 text-orange-700">
                        {{ $recipe->category }}
                    </span>
                    <span class="text-sm text-slate-500">
                        {{ $recipe->origin }}
                    </span>
                </div>

                <h1 class="text-3xl font-bold text-slate-900 mb-4">{{ $recipe->name }}</h1>
                <p class="text-slate-600 leading-relaxed whitespace-pre-line">
                    {{ $recipe->description }}
                </p>
                <div class="mt-8 pt-6 border-t border-slate-200 flex justify-end gap-3">
                    @can('update', $recipe)
                        <a href="{{ route('recipes.edit', $recipe) }}"
                            class="px-4 py-2 text-sm font-medium rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50 transition">
                            Edit Resep
                        </a>
                    @endcan

                    @can('delete', $recipe)
                        <form action="{{ route('recipes.destroy', $recipe) }}" method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus resep {{ $recipe->name }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="px-4 py-2 text-sm font-medium rounded-lg bg-red-600 text-white hover:bg-red-700 transition">
                                Hapus Resep
                            </button>
                        </form>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</x-layout>
