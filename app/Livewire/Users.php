<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Hash;

class Users extends Component
{
    //Menggunakan fitur upload file livewire and pagination
    use withFileUploads , WithPagination;

    //Defiisni validate livewire
    #[Validate('required|min:3')]
    public $name = '';

    #[Validate('required|email:dns|unique:users')]
    public $email = '';

    #[Validate('required|min:3')]
    public $password = '';

    #[Validate('image|max:5000')] //maksimal 5MB
    public $profile = "";

    public function newuser()
    {
        //menjalankna semua tugas validate
       $validated = $this->validate();

       if($this->profile) {
        $validated['profile'] = $this->profile->store('profile', 'public');
       }

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'profile' => $validated['profile']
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
            'data'  => User::latest()->paginate(5),
        ]);
    }
}
