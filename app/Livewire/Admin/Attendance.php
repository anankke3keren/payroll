<?php

namespace App\Livewire\Admin;

use App\Models\Attendance as ModelsAttendance;
use App\Models\User;
use Livewire\Component;

class Attendance extends Component
{
    public $user_id;
    public $date;
    public $status;
    public $editCheck = false;
    public $idEdit;

    public function render()
    {
        $users = User::all();
        $attendances = ModelsAttendance::with('user')->orderBy('date', 'desc')->get();
        return view('livewire.admin.attendance', compact('users', 'attendances'));
    }

    public function store()
    {
        $validate = $this->validate([
            'user_id' => 'required',
            'date' => 'required|date',
            'status' => 'required|in:present,absent,sick,permit'
        ]);

        ModelsAttendance::create($validate);
        session()->flash('message', 'Berhasil menambahkan data kehadiran');
        $this->clear();
    }

    public function destroy($id)
    {
        ModelsAttendance::destroy($id);
        session()->flash('message', 'Data kehadiran berhasil dihapus.');
    }

    public function edit($id)
    {
        $attendance = ModelsAttendance::find($id);
        $this->user_id = $attendance->user_id;
        $this->date = $attendance->date;
        $this->status = $attendance->status;
        $this->editCheck = true;
        $this->idEdit = $attendance->id;
    }

    public function clear()
    {
        $this->user_id = '';
        $this->date = '';
        $this->status = '';
        $this->editCheck = false;
        $this->idEdit = '';
    }

    public function update($id)
    {
        $validate = $this->validate([
            'user_id' => 'required',
            'date' => 'required|date',
            'status' => 'required|in:present,absent,sick,permit'
        ]);

        $attendance = ModelsAttendance::find($id);
        $attendance->update($validate);
        session()->flash('message', 'Berhasil mengubah data kehadiran');
        $this->clear();
    }
}


