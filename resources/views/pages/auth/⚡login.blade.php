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
            session()->flash('error', __('Invalid credentials.'));
            $this->reset('password');
            return;
        }
        session()->flash('success', __('You have successfully logged in.'));
        return $this->redirectRoute('todos.index', navigate: true);
    }
}
?>

<x-layouts.base-layout>
    <x-card title="{{ __('Login') }}" class="max-w-md mb-4">
        <form wire:submit.prevent="login">
            <div class="mb-4">
                <label for="email">{{ __('Email') }}</label>
                <input type="email" class="input w-full" id="email" wire:model="email" required>
            </div>
            <div class="mb-4">
                <label for="password">{{ __('Password') }}</label>
                <input type="password" class="input w-full" id="password" wire:model="password" required>
            </div>
            <button class="btn btn-primary" type="submit">{{ __('Login') }}</button>
        </form>
    </x-card>
    <div class="max-w-md mx-auto">
        <a class="link" href="{{ route('auth.register') }}" wire:navigate>{{ __('Register') }}</a>
    </div>
</x-layouts.base-layout>