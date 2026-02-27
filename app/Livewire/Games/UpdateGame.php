<?php

namespace App\Livewire\Games;

use App\Models\Game;
use App\Models\Genre;
use Livewire\Component;
use Livewire\WithFileUploads;

class UpdateGame extends Component
{
    use WithFileUploads;
    public Game $game;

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

    public function update()
    {
        $this->validate();

        // 1. Handle Image Upload (Requirement: Image Upload)
        $imagePath = $this->cover_image->store('covers', 'public');

        // 2. Update the Game
        $this->game->update([
            'title' => $this->title,
            'description' => $this->description,
            'cover_image' => $imagePath,
        ]);

        // 3. Sync Many-to-Many Relationship (Requirement: Many-to-Many)
        $this->game->genres()->sync($this->selectedGenres);

        session()->flash('message', 'Game successfully updated!');
        return redirect()->to('/games');
    }

    public function render()
    {
        return view('livewire.games.update-game', [
            'genres' => Genre::all()
        ]);
    }

    public function cancel()
    {
        return redirect()->to('/games/' . $this->game->id);
    }

    public function mount(Game $game)
    {
        $this->game = $game;
        $this->title = $game->title;
        $this->description = $game->description;
        $this->selectedGenres = $game->genres()->pluck('id')->toArray();
    }
}