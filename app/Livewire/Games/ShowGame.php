<?php

namespace App\Livewire\Games;

use App\Models\Game;
use App\Models\Review;
use App\Models\Comment;
use Livewire\Component;

class ShowGame extends Component
{
    public Game $game;

    public $rating = 5;
    public $reviewContent = '';

    public $newComment = '';
    public $replyBody = [];

    public $activeTab = 'reviews';

    public function setTab($tab)
    {
        $this->activeTab = $tab;
    }

    public function addReview()
    {
        $this->validate([
            'rating' => 'required|integer|min:1|max:5',
            'reviewContent' => 'required|min:5',
        ]);

        $this->game->reviews()->create([
            'user_id' => auth()->user()->id,
            'rating' => $this->rating,
            'content' => $this->reviewContent,
        ]);

        $this->reset(['rating', 'reviewContent']);
    }

    public function deleteReview($reviewId) {
        $review = Review::find($reviewId);
        $review->delete();
        session()->flash('message', 'Review deleted successfully.');
    }

    public function addCommentToReview($reviewId)
    {
        $review = Review::find($reviewId);

        $this->validate([
            "replyBody.{$reviewId}" => 'required|min:3'
        ], [
            "replyBody.{$reviewId}.required" => 'The reply cannot be empty.',
        ]);

        $review->comments()->create([
            'user_id' => auth()->user()->id,
            'body' => $this->replyBody[$reviewId] ?? '',
        ]);

        $this->replyBody[$reviewId] = '';
    }

    public function addComment()
    {
        $this->validate([
            'newComment' => 'required|min:3',
        ]);

        $this->game->comments()->create([
            'user_id' => auth()->user()->id,
            'body' => $this->newComment,
        ]);

        $this->newComment = '';
    }

    public function deleteComment($commentId)
    {
        $comment = Comment::find($commentId);

        if ($comment->user_id != auth()->user()->id) {
            return;
        }

        if ($comment) {
            $comment->delete();
            session()->flash('message', 'Comment deleted successfully.');
        }
    }

    public function render()
    {
        return view('livewire.games.show-game', [
            'reviews' => Review::withTrashed()->where('game_id', $this->game->id)->with('user', 'comments.user')->latest()->get(),
            'comments' => $this->game->comments()->with('user')->latest()->get(),
        ]);
    }
};
