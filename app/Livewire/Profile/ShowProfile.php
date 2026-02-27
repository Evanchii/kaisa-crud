<?php

namespace App\Livewire\Profile;

use App\Models\Profile;
use App\Models\Review;
use App\Models\User;
use App\Models\Game;
use App\Models\Comment;
use Livewire\Component;

class ShowProfile extends Component
{
    public Profile $profile;

    public function render()
    {
        return view('livewire.profile.show-profile', [
            'reviews' => Review::where('user_id', $this->profile->user_id)->with('game')->latest()->get(),
        ]);
    }
}