<?php

use Livewire\Component;
use Livewire\Attributes\Title;

new #[Title("Login")] class extends Component
{
    public string $email;
    public string $password;

    public function login()
    {
        $this->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (!auth()->attempt(['email' => $this->email, 'password' => $this->password])) {
            session()->flash('error', 'Invalid credentials.');
            $this->reset('password');
            return;
        }
        session()->flash('success', 'You have successfully logged in.');
        return $this->redirectRoute('todos.index', navigate: true);
    }
}
?>

<livewire:live-layout>
    <x-card title="Login" class="max-w-md mb-4">
        <form wire:submit.prevent="login">
            <div class="mb-4">
                <label for="email">Email</label>
                <input type="email" class="input w-full" id="email" wire:model="email" required>
            </div>
            <div class="mb-4">
                <label for="password">Password</label>
                <input type="password" class="input w-full" id="password" wire:model="password" required>
            </div>
            <button class="btn btn-primary" type="submit">Login</button>
        </form>
    </x-card>
    <div class="max-w-md mx-auto">
        <a class="link" href="{{ route('auth.register') }}" wire:navigate>Register</a>
    </div>
</livewire:live-layout>