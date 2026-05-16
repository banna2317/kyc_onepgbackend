<?php

namespace App\Http\Livewire\Auth;

use Livewire\Component;

use Illuminate\Support\Facades\Auth;

class Login extends Component
{

    public $email;
    public $password;

    protected $rules = [
        'email' => 'required|email',
        'password' => 'required',
    ];

    public function login()
    {
        $this->validate();

        if (Auth::attempt([
            'email' => $this->email,
            'password' => $this->password,
        ])) {
             session()->flash('success', 'Login successful! Redirecting...');
            return redirect()->intended('/admin/dashboard'); // baad me change kar sakte ho
        }

        session()->flash('error', 'Email or password is incorrect.');
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
