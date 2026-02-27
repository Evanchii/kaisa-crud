<div class="bg-gray-100 p-6 rounded-lg shadow">
    <form wire:submit.prevent="save" enctype="multipart/form-data">
        <div class="items-center justify-center w-full h-auto mb-4">
            <label class="text-gray-700 block font-bold">Profile Photo</label>
            <label for="dropzone-file" class="flex flex-col items-center justify-center w-full min-h-64 bg-neutral-secondary-medium border border-dashed border-default-strong rounded-base cursor-pointer hover:bg-neutral-tertiary-medium py-2">
                <div class="flex flex-col items-center justify-center text-body pt-5 pb-6">
                    <svg class="w-8 h-8 mb-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="#555" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h3a3 3 0 0 0 0-6h-.025a5.56 5.56 0 0 0 .025-.5A5.5 5.5 0 0 0 7.207 9.021C7.137 9.017 7.071 9 7 9a4 4 0 1 0 0 8h2.167M12 19v-9m0 0-2 2m2-2 2 2"/></svg>
                    <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">Click to upload</span> or drag and drop</p>
                    <p class="text-xs text-gray-500">SVG, PNG, JPG or GIF (MAX. 800x400px)</p>
                </div>
                <input id="dropzone-file" type="file" wire:model="profile_photo" accept="image/*" class="hidden" />

                @if ($profile_photo) 
                <div class="mt-2">
                    <p class="text-xs text-gray-400 text-center">Preview:</p>
                    <img src="{{ $profile_photo->temporaryUrl() }}" class="h-40 w-auto rounded shadow">
                </div>
                @elseif ($profile->avatar)
                <div class="mt-2">
                    <p class="text-xs text-gray-400 text-center">Preview:</p>
                    <img src="{{ asset('storage/' . $profile->avatar) }}" class="h-40 w-auto rounded shadow">
                </div>
                @endif
                @error('profile_photo') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </label>
        </div> 

        <div class="mb-4">
            <label class="text-gray-700 block font-bold">Nickname</label>
            <input type="text" name="nickname" wire:model="nickname" class="text-gray-700 w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
            @error('nickname') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label class="text-gray-700 block font-bold">Bio</label>
            <textarea name="bio" wire:model="bio" class="text-gray-700 w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600"></textarea>
            @error('bio') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="text-gray-700 block font-bold">Favorite Platform</label>
            <input type="text" name="favorite_platform" wire:model="favorite_platform" class="text-gray-700 w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
            @error('favorite_platform') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Save Profile
        </button>

        <button type="button" wire:click="cancel" class="ml-2 bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
            Cancel
        </button>
    </form>
</div>