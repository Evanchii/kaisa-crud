<?php

namespace App\Livewire\Games;

use App\Models\Game;
use App\Models\Genre;
use Livewire\Component;
use Livewire\WithFileUploads;

class CreateGame extends Component
{
    use WithFileUploads;

    // Form Fields
    public $title;
    public $description;
    public $cover_image;
    public $selectedGenres = []; // For Many-to-Many

    protected $rules = [
        'title' => 'required|min:3',
        'description' => 'required',
        'cover_image' => 'image|max:2048', // 2MB Max
        'selectedGenres' => 'required|array',
    ];

    public function save()
    {
        $this->validate();

        // 1. Handle Image Upload (Requirement: Image Upload)
        $imagePath = $this->cover_image->store('covers', 'public');

        // 2. Create the Game
        $game = Game::create([
            'title' => $this->title,
            'description' => $this->description,
            'cover_image' => $imagePath,
        ]);

        // 3. Sync Many-to-Many Relationship (Requirement: Many-to-Many)
        $game->genres()->attach($this->selectedGenres);

        session()->flash('message', 'Game successfully created!');
        return redirect()->to('/games');
    }

    public function render()
    {
        return view('livewire.games.create-game', [
            'genres' => Genre::all()
        ]);
    }

    public function cancel()
    {
        return redirect()->to('/games');
    }
}