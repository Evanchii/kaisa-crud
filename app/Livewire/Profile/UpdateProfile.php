<?php 

namespace App\Livewire\Profile;
use App\Models\Profile;
use Livewire\Component;
use Livewire\WithFileUploads;

class UpdateProfile extends Component
{
    use WithFileUploads;

    public Profile $profile;

    // Form Fields
    public $nickname;
    public $bio;
    public $favorite_platform;
    public $profile_photo;

    public function mount()
    {
        $this->profile = auth()->user()->profile;
        $this->nickname = $this->profile->nickname;
        $this->bio = $this->profile->bio;
        $this->favorite_platform = $this->profile->favorite_platform;
        $this->profile_photo = $this->profile->avatar;
    }

    public function save()
    {
        $this->validate([
            'profile_photo' => 'image|max:2048', // 2MB Max
            'nickname' => 'required|min:3',
            'bio' => 'required',
        ]);

        if ($this->profile_photo) {
            $imagePath = $this->profile_photo->store('avatars', 'public');
            $this->profile->avatar = $imagePath;
        }

        $this->profile->nickname = $this->nickname;
        $this->profile->bio = $this->bio;
        $this->profile->favorite_platform = $this->favorite_platform;
        $this->profile->save();

        session()->flash('message', 'Profile successfully updated!');
        return redirect()->to('/profile/' . $this->profile->id);
    }

    public function render()
    {
        return view('livewire.profile.update-profile', []);
    }

    public function cancel()
    {
        return redirect()->to('/profile/' . $this->profile->id);
    }
}