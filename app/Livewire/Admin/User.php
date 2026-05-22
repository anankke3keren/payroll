<?php

namespace App\Livewire\Admin;

use App\Models\User as ModelsUser; 
use Livewire\Component;

class User extends Component
{

    public $name;
    public $email;
    public $password;
    public $role;
    public $admin_id;
    public $editCheck = false;
    public $idEdit;
    public $keyword;

    public function render()
    {
        $users = ModelsUser::where('name','like','%'. $this->keyword.'%')->orWhere('email','like','%'. $this->keyword.'%')->get();
        $admins = ModelsUser::where('role', 'admin')->get();
        return view('livewire.admin.user', compact('users', 'admins'));

    }

    public function store(){
        $validate = $this->validate([
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required',
            'role' =>'required',
            'admin_id' => 'nullable|exists:users,id'
        ]);

        ModelsUser::create($validate);
        $this->dispatch('swal:success', [
            'title' => 'Berhasil!',
            'text' => 'User berhasil ditambahkan',
            'icon' => 'success'
        ]);
    }
     public function destroy($id){
        $user = ModelsUser::find($id);
        $user->delete();
        $this->dispatch('swal:success', [
            'title' => 'Berhasil!',
            'text' => 'User berhasil dihapus',
            'icon' => 'success'
        ]);
    }

    
    public function edit($id){
        $user = ModelsUser::find($id);
        $this->name = $user->name;
        $this->email = $user->email;
        $this->password = $user->password;
        $this->admin_id = $user->admin_id;
        $this->idEdit = $user->id;
        $this->editCheck = true;
    }
    

    public function clear(){
        $this->name = '';
        $this->email = '';
        $this->password = '';
        $this->admin_id = '';
        $this->idEdit = '';
        $this->editCheck = false;
    }

    public function update($id){
        $validate = $this->validate([
            'name'=>'required',
            'email'=>'required|email',
            'password' => 'required',
            'admin_id' => 'nullable|exists:users,id'
        ]);

        $position = ModelsUser::find($id);
        $position->update($validate);
        $this->dispatch('swal:success', [
            'title' => 'Berhasil!',
            'text' => 'User berhasil diupdate',
            'icon' => 'success'
        ]);
        $this->clear();
    }

}
