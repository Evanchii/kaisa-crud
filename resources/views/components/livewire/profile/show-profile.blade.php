<div class="max-w-4xl mx-auto p-6 bg-white shadow rounded-lg">
    <div class="flex gap-6 mb-8">
        <div class="w-32 h-32 rounded-full overflow-hidden mb-4">
            @if($profile->avatar)
                <img src="{{ asset('storage/' . $profile->avatar) }}" alt="{{ $profile->nickname }}'s profile image" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full flex items-center justify-center bg-gray-200 text-gray-600 text-xl font-bold">
                    {{ strtoupper(substr($profile->nickname, 0, 2)) }}
                </div>
            @endif
        </div>

        <div class="flex-1">
            <div class="flex w-full justify-between">
                <h1 class="text-gray-800 text-3xl font-bold mb-2">{{ $profile->nickname }}</h1>
                

                @auth
                @if(auth()->user()->id === $profile->user_id)
                    <div class="flex gap-4 mb-6">
                        <a href="{{ route('profile.edit') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">Edit Profile</a>
                    </div>
                @endif
                @endauth
            </div>

            <div class="flex flex-wrap gap-1">
                <span class="text-gray-500 text-sm">Joined {{ $profile->created_at->format('M d, Y') }}</span>
            </div>

            @if($profile->favorite_platform )
                <p class="text-gray-600 mt-4">Favorite Platform: {{ $profile->favorite_platform }}</p>
            @endif

            <p class="text-gray-600 mt-2">{{ $profile->bio }}</p>
        </div>
    </div>

    <hr class="my-6">

    <section>
        <h3 class="text-gray-800 text-xl font-bold mb-4">Review(s):</h3>
        <div class="space-y-6">
            @foreach($reviews as $review)
                <div class="bg-white p-6 rounded-lg">
                    <div class="flex justify-between">
                        <div>
                            <span class="text-gray-600 font-bold">{{ $review->game->title }}</span>
                            <span class="text-gray-500 text-xs">{{ $review->created_at->diffForHumans() }}</span>
                        </div>
                        <span class="text-yellow-500 font-bold">{{ str_repeat('★', $review->rating) }}</span>
                    </div>
                    <p class="mt-2 text-gray-700">{{ $review->content }}</p>
                </div>
                <hr class="mb-2"/>
            @endforeach
        </div>
    </section>
</div>