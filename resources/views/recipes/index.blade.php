<x-layout title="Hackuliner - Kumpulan Resep">
    <div class="mb-6">
        <h1 class="text-2xl font-bold">Koleksi Resep Nusantara</h1>
        <p class="text-slate-500 text-sm">Temukan berbagai masakan khas dari seluruh Indonesia.</p>
    </div>

    @if ($recipes->isEmpty())
        <p class="text-slate-500">Belum ada resep yang ditambahkan.</p>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($recipes as $recipe)
                <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition">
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
                </div>
            @endforeach
        </div>
    @endif
</x-layout>