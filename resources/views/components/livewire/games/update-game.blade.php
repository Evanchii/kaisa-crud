<div class="bg-gray-100 p-6 rounded-lg shadow">
    <form wire:submit.prevent="save" enctype="multipart/form-data">
        <div class="mb-4">
            <label class="text-gray-700 block font-bold">Game Title</label>
            <input type="text" wire:model="title" class="text-gray-700 w-full border-gray-400 rounded shadow-sm">
            @error('title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="text-gray-700 block font-bold">Description</label>
            <textarea wire:model="description" class="text-gray-700 w-full border-gray-400 rounded shadow-sm"></textarea>
            @error('description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="text-gray-700 block font-bold">Genres</label>
            <div class="grid grid-cols-3 gap-2 mt-2">
                @foreach($genres as $genre)
                    <label class="inline-flex items-center">
                        <input type="checkbox" wire:model="selectedGenres" value="{{ $genre->id }}" class="rounded text-indigo-600">
                        <span class="ml-2 text-sm text-gray-700">{{ $genre->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="items-center justify-center w-full h-auto mb-4">
            <label for="dropzone-file" class="flex flex-col items-center justify-center w-full min-h-64 bg-neutral-secondary-medium border border-dashed border-default-strong rounded-base cursor-pointer hover:bg-neutral-tertiary-medium py-2">
                <div class="flex flex-col items-center justify-center text-body pt-5 pb-6">
                    <svg class="w-8 h-8 mb-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="#555" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h3a3 3 0 0 0 0-6h-.025a5.56 5.56 0 0 0 .025-.5A5.5 5.5 0 0 0 7.207 9.021C7.137 9.017 7.071 9 7 9a4 4 0 1 0 0 8h2.167M12 19v-9m0 0-2 2m2-2 2 2"/></svg>
                    <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">Click to upload</span> or drag and drop</p>
                    <p class="text-xs text-gray-500">SVG, PNG, JPG or GIF (MAX. 800x400px)</p>
                </div>
                <input id="dropzone-file" type="file" wire:model="cover_image" accept="image/*" class="hidden" />

                @if ($cover_image) 
                <div class="mt-2">
                    <p class="text-xs text-gray-400 text-center">Preview:</p>
                    <img src="{{ $cover_image->temporaryUrl() }}" class="h-40 w-auto rounded shadow">
                </div>
                @elseif ($game->cover_image)
                <div class="mt-2">
                    <p class="text-xs text-gray-400 text-center">Preview:</p>
                    <img src="{{ asset('storage/' . $game->cover_image) }}" class="h-40 w-auto rounded shadow">
                </div>
                @endif
                @error('cover_image') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </label>
        </div> 

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Save Game
        </button>

        <button type="button" wire:click="cancel" class="ml-2 bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
            Cancel
        </button>
    </form>
</div>