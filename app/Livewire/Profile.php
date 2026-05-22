<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class Profile extends Component
{
    use WithFileUploads;

    public $name;
    public $email;
    public $photo;
    public $password;
    public $password_confirmation;

    public function mount()
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->email = $user->email;
    }

    public function updateProfile()
    {
        $user = Auth::user();
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
        ];

        if ($this->photo) {
            $rules['photo'] = 'image|max:2048'; // Max 2MB
        }

        if ($this->password) {
            $rules['password'] = 'required|min:6|confirmed';
        }

        $this->validate($rules);

        $data = [
            'name' => $this->name,
            'email' => $this->email,
        ];

        if ($this->password) {
            $data['password'] = Hash::make($this->password);
        }

        if ($this->photo) {
            // Store the photo
            $path = $this->photo->store('profile-photos', 'public');
            $data['profile_photo'] = $path;
            
            // Delete old photo if exists
            if ($user->profile_photo && file_exists(storage_path('app/public/' . $user->profile_photo))) {
                @unlink(storage_path('app/public/' . $user->profile_photo));
            }
        }

        $userModel = User::find($user->id);
        $userModel->update($data);

        $this->password = '';
        $this->password_confirmation = '';
        $this->photo = null;

        session()->flash('message', 'Profil Anda berhasil diperbarui!');
    }

    public function render()
    {
        return view('livewire.profile');
    }
}
