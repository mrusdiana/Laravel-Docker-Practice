<nav class="bg-white border-b border-slate-200 sticky top-0 z-10">
    <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
        <a href="{{ route('recipes.index') }}" class="text-xl font-bold text-orange-600">
            Hackuliner
        </a>

        <div class="flex items-center gap-4 text-sm font-medium text-slate-600">
            <a href="{{ route('recipes.index') }}" class="hover:text-orange-600">Home</a>
            <a href="{{route('recipes.create')}}" class="bg-orange-600 text-white px-4 py-2 rounded-lg hover:bg-orange-700">
                + Add Recipe
            </a>
        </div>
    </div>
</nav>