<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Game List</h2>
        <a href="/games/create" wire:navigate class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">
            + Add New Game
        </a>
    </div>

    <div class="mb-6">
        <input 
            type="text" 
            wire:model.live.debounce.300ms="search" 
            placeholder="Search games by title..." 
            class="w-full md:w-1/3 border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
        >
    </div>

    @if (session()->has('message'))
        <div class="p-4 mb-4 text-green-700 bg-green-100 rounded-lg">
            {{ session('message') }}
        </div>
    @endif
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($games as $game)
            <div class="relative bg-gray-100 border rounded-xl overflow-hidden shadow-sm flex flex-col">
                <a href="/games/{{ $game->id }}" wire:navigate class="absolute inset-0 z-10">
                    <span class="sr-only">View {{ $game->title }}</span>
                </a>
                @if($game->cover_image)
                    <img src="{{ asset('storage/' . $game->cover_image) }}" alt="{{ $game->title }}" class="h-48 w-full object-cover">
                @else
                    <div class="h-48 w-full bg-gray-200 flex items-center justify-center text-gray-400">
                        No Image
                    </div>
                @endif

                <div class="p-4 flex-1">
                    <div class="flex justify-between items-center mb-2">
                        <h3 class="text-lg font-bold text-gray-900">{{ $game->title }}</h3>
                        <div class="flex items-center mt-4">
                            @php
                                $avg = round($game->reviews()->avg('rating'));
                            @endphp

                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= $avg)
                                    <span class="text-yellow-500 font-bold text-lg">★</span>
                                @else
                                    <span class="text-gray-300 font-bold text-lg">★</span>
                                @endif
                            @endfor

                            <span class="text-yellow-500 font-bold text-lg ml-2">
                                {{ number_format($game->reviews()->avg('rating'), 1) }}
                            </span>
                            <span class="text-gray-600 text-sm ml-2 ">
                                ({{ $game->reviews()->count() }} review(s))
                            </span>
                        </div>
                    </div>
                    
                    <div class="flex flex-wrap gap-1 mt-2">
                        @foreach($game->genres as $genre)
                            <span class="px-2 py-0.5 bg-gray-100 text-xs font-medium text-gray-600 rounded">
                                {{ $genre->name }}
                            </span>
                        @endforeach
                    </div>

                    <p class="text-gray-600 text-sm mt-3 line-clamp-2">
                        {{ $game->description }}
                    </p>
                </div>

                <div class="p-4 border-t bg-gray-50 flex justify-between relative z-10">
                    <a href="/games/{{ $game->id }}/edit" wire:navigate  class="text-indigo-600 hover:underline text-sm font-medium">Edit</a>
                    <button 
                        wire:click="delete({{ $game->id }})" 
                        wire:confirm="Are you sure you want to delete this game?"
                        class="text-red-600 hover:underline text-sm font-medium"
                    >
                        Delete
                    </button>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12 text-gray-500">
                No games found matching your search.
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $games->links() }}
    </div>
</div>