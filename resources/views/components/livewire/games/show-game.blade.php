<div class="max-w-4xl mx-auto p-6 bg-white shadow rounded-lg">
    <div class="flex justify-between items-center mb-4">
        <a href="{{ route('games.index') }}" class="text-blue-600 hover:underline mb-4 inline-block">&larr; Back to Games</a>

        <a href="{{ route('games.edit', $game) }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 mb-6 inline-block">
            Edit Game
        </a>
    </div>
    <div class="flex gap-6 mb-8">
        <img src="{{ asset('storage/' . $game->cover_image) }}" class="w-48 rounded shadow">
        <div>
            <h1 class="text-gray-800 text-3xl font-bold">{{ $game->title }}</h1>
            <div class="flex flex-wrap gap-1 mt-2">
                @foreach($game->genres as $genre)
                    <span class="px-2 py-0.5 bg-gray-100 text-xs font-medium text-gray-600 rounded">
                        {{ $genre->name }}
                    </span>
                @endforeach
            </div>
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
                <span class="text-gray-600 text-sm ml-2">
                    ({{ $game->reviews()->count() }} review(s))
                </span>
            </div>
            <p class="text-gray-600 mt-2"> {{ $game->description }}</p>
        </div>
    </div>

    <hr class="my-6">

    <div class="text-sm font-medium text-center text-body border-b border-gray-200">
        <ul class="flex flex-wrap -mb-px">
            <li class="me-2">
                <a href="#" 
                    wire:click="setTab('reviews')"
                    @if($activeTab == 'reviews') class="text-gray-600 inline-block p-4 bg-blue-100 border-b border-blue-600 rounded-t-base active"  aria-current="page"
                    @else class="text-gray-400 inline-block p-4 border-b border-transparent rounded-t-base hover:text-bg-blue-50 hover:border-blue-500"
                    @endif
                    >
                    Reviews ({{ $game->reviews->count() }})
                </a>
            </li>
            <li class="me-2">
                <a href="#" 
                    wire:click="setTab('comments')"
                    @if($activeTab == 'comments') class="text-gray-600 inline-block p-4 bg-blue-100 border-b border-blue-600 rounded-t-base active"  aria-current="page"
                    @else class="text-gray-400 inline-block p-4 border-b border-transparent rounded-t-base hover:text-bg-blue-50 hover:border-blue-500"
                    @endif
                    >
                    Comments ({{ $game->comments->count() }})
                </a>
            </li>
        </ul>
    </div>
    
    @if($activeTab == 'reviews')
    @auth
    <div class="bg-indigo-50 p-6 rounded-lg border border-indigo-100">
        <h3 class="font-bold text-indigo-900 mb-4">Write a Review</h3>
        <form wire:submit.prevent="addReview" class="space-y-3">
            <select wire:model="rating" class="text-gray-700 rounded border-gray-300">
                @for($i=5; $i>=1; $i--) <option value="{{$i}}">{{$i}} Stars</option> @endfor
            </select>
            <textarea wire:model="reviewContent" class="text-gray-700 w-full rounded border-gray-300" placeholder="What did you think of this game?"></textarea>
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">Post Review</button>
        </form>
    </div>
    @endauth

    <div>
        <h3 class="text-xl font-bold mb-4">Reviews</h3>
        <div class="space-y-6">
            @foreach($reviews as $review)
                <div class="bg-white p-6 rounded-lg shadow-sm border">
                    @if($review->deleted_at)
                        <div class="text-red-500 text-sm italic mb-2">This review has been deleted.</div>
                    @else
                    <div class="flex justify-between">
                        <div>
                            <span class="text-gray-600 font-bold">{{ $review->user->name }}</span>
                            <span class="text-gray-500 text-xs">{{ $review->created_at->diffForHumans() }}</span>
                        </div>
                        <span class="text-yellow-500 font-bold">{{ str_repeat('★', $review->rating) }}</span>
                    </div>
                    <p class="mt-2 text-gray-700">{{ $review->content }}</p>
                    @endif

                    @auth
                    @if(auth()->id() === $review->user_id && !$review->deleted_at)
                    <div class="w-full flex justify-end mt-4">
                        <button 
                            wire:click="deleteReview({{ $review->id }})"
                            wire:confirm="Are you sure you want to delete this review?"
                            class="text-sm text-white bg-red-600 px-2 py-1 rounded hover:underline ml-4">Delete</button>
                    </div>
                    @endif
                    @endauth

                    <div class="mt-4 ml-8 space-y-2 border-l-2 pl-4">
                        @foreach($review->comments as $reply)
                            <div class="text-gray-600 text-sm bg-gray-50 p-2 rounded">
                                <strong>{{ $reply->user->name }}:</strong> {{ $reply->body }}
                                @auth
                                @if(auth()->id() === $reply->user_id)
                                <div class="w-full flex justify-end mt-4">
                                    <button 
                                        wire:click="deleteComment({{ $reply->id }})"
                                        wire:confirm="Are you sure you want to delete this comment?"
                                        class="text-sm text-white bg-red-600 px-2 py-1 rounded hover:underline ml-4">Delete</button>
                                </div>
                                @endif
                                @endauth
                            </div>
                        @endforeach
                        
                        @auth
                        <div class="mt-2 flex gap-2">
                            <input type="text" wire:model="replyBody.{{ $review->id }}" placeholder="Reply to this review..." class="text-gray-700 wtext-sm w-full rounded border-gray-300">
                            <button wire:click="addCommentToReview({{ $review->id }})" class="text-xs bg-blue-600 px-2 py-1 rounded">Reply</button>
                        </div>
                        @error('replyBody.' . $review->id) <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        @endauth
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    @else
    <section class="mt-8">
        @auth
            <form wire:submit.prevent="addComment" class="mb-6">
                <textarea wire:model="newComment" class="text-gray-700 w-full border-gray-300 rounded-lg p-2" placeholder="Write a comment..."></textarea>
                <button type="submit" class="mt-2 bg-blue-600 text-white px-4 py-2 rounded">Post Comment</button>
            </form>
        @else
            <p class="text-gray-600 text-sm text-gray-500 mb-4 italic">Please log in to leave a comment.</p>
        @endauth

        <div class="space-y-4">
            @foreach($game->comments()->latest()->get() as $comment)
                <div class="p-4 bg-gray-50 rounded-lg border">
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-gray-600 font-bold text-sm">{{ $comment->user->name }}</span>
                        <span class="text-xs text-gray-400">{{ $comment->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-gray-700">{{ $comment->body }}</p>
                    
                    @auth
                    @if(auth()->id() === $comment->user->id)
                    <div class="w-full flex justify-end mt-4">
                        <button 
                            wire:click="deleteComment({{ $comment->id }})"
                            wire:confirm="Are you sure you want to delete this comment?"
                            class="text-sm text-white bg-red-600 px-2 py-1 rounded hover:underline ml-4">Delete</button>
                    </div>
                    @endif
                    @endauth
                </div>
            @endforeach
        </div>
    </section>
    @endif
</div>