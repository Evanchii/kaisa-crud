<?php

namespace App\Livewire\Games;

use App\Models\Game;
use Livewire\Component;
use Livewire\WithPagination;

class GameList extends Component {
    use WithPagination;

    public $search = '';

    //reset page when search update
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function delete($id)
    {
        $game = Game::findOrFail($id);
        $game->delete();
        session()->flash('message', 'Game deleted successfully.');
    }

    public function with()
    {
        return [
            'games' => Game::where('title', 'like', '%' . $this->search . '%')
                ->with('genres')
                ->latest()
                ->paginate(10),
        ];
    }

    public function render()
    {
        return view('livewire.games.game-list');
    }
};