<x-layout title="Hackuliner - Kumpulan Resep">
    <div class="mb-6">
        <h1 class="text-2xl font-bold">Koleksi Resep Nusantara</h1>
        <p class="text-slate-500 text-sm">Temukan berbagai masakan khas dari seluruh Indonesia.</p>
    </div>

    @if ($recipes->isEmpty())
        <p class="text-slate-500">Belum ada resep yang ditambahkan.</p>
    @else
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('recipes.index', ['search' => $search]) }}"
                    class="px-3 py-1.5 text-sm rounded-full border transition {{ !$category ? 'bg-orange-600 text-white border-orange-600' : 'bg-white text-slate-600 border-slate-300 hover:bg-slate-50' }}">
                    Semua
                </a>
                @foreach ($categories as $cat)
                    <a href="{{ route('recipes.index', ['category' => $cat, 'search' => $search]) }}"
                        class="px-3 py-1.5 text-sm rounded-full border transition {{ $category === $cat ? 'bg-orange-600 text-white border-orange-600' : 'bg-white text-slate-600 border-slate-300 hover:bg-slate-50' }}">
                        {{ $cat }}
                    </a>
                @endforeach
            </div>

            <form action="{{ route('recipes.index') }}" method="GET" class="flex gap-2">
                @if ($category)
                    <input type="hidden" name="category" value="{{ $category }}">
                @endif
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari resep..."
                    class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500">
                <button type="submit"
                    class="px-4 py-1.5 text-sm rounded-lg bg-slate-800 text-white hover:bg-slate-900">
                    Cari
                </button>
            </form>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($recipes as $recipe)
                <a href="{{ route('recipes.show', $recipe) }}"
                    class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition">
                    <img src="{{ $recipe->image }}" alt="{{ $recipe->name }}" class="w-full h-48 object-cover">

                    <div class="p-4">
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-orange-100 text-orange-700">
                                {{ $recipe->category }}
                            </span>
                            <span class="text-xs text-slate-500">
                                {{ $recipe->origin }}
                            </span>
                        </div>

                        <h2 class="text-lg font-bold mb-1">{{ $recipe->name }}</h2>
                        <p class="text-sm text-slate-600 line-clamp-2">
                            {{ $recipe->description }}
                        </p>
                    </div>
                </a>
            @endforeach
        </div>
        <div class="mt-8">
            {{ $recipes->links() }}
        </div>  
    @endif
</x-layout>
