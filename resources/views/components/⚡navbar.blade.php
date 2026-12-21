<?php

use Livewire\Component;

new class extends Component
{
    public function logout()
    {
        auth()->logout();
        session()->flash('success', 'You have been logged out.');
        return $this->redirectRoute('auth.login', navigate: true);
    }
};
?>

<div class="navbar bg-base-300 shadow-sm">
  <div class="flex-1">
    <a class="btn btn-ghost text-xl" href="{{ route('todos.index') }}" wire:navigate>daisyUI</a>
  </div>
  <div class="flex-none">
    <ul class="menu menu-horizontal px-1">
        @guest
            <li><a href="{{ route('auth.login') }}" wire:navigate>Login</a></li>    
        @endguest
        @auth
            <li><a href="#">Hello, {{ auth()->user()->name }}!</a></li>
            <li><a href="#" wire:click.prevent="logout">Logout</a></li>
        @endauth
        
    </ul>
  </div>
</div>