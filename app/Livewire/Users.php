<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Hash;


class Users extends Component
{
    //Defiisni validate livewire

    #[Validate('required|min:3')]
    public $name = '';

    #[Validate('required|email:dns|unique:users')]
    public $email = '';

    #[Validate('required|min:3')]
    public $password = '';

    public function newuser()
    {
        //menjalankna semua tugas validate
        $this->validate();

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password)
        ]); 

        //meriset semua setelah di input sama user
        $this->reset();
        
        //memberikan notif pop up alert setelah user berhasil di buat
        @session()->flash('done' , 'User new successfully created!');
    }
    public function render()
    {
        return view('livewire.users' , [
            'title' => 'User Components',
            'data' => User::all()
        ]);
    }
}
