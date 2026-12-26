<?php

use Livewire\Component;
use Livewire\Attributes\Title;
use App\Concerns\InteractsWithFlashMessages;

new #[Title("Register")] class extends Component
{
    public string $name;
    public string $email;
    public string $password;

    public function register()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
        ]);

        \App\Models\User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => bcrypt($this->password),
        ]);

        $this->flashMessage('success', __('Registration successful.'), redirect: true);
        return redirectRoute('auth.login', navigate: true);
    }
};
?>

<x-layouts.base-layout>
    <x-card title="{{ __('Register') }}" class="max-w-md mb-4">
        <form wire:submit.prevent="register">
            <div class="mb-4">
                <label for="name">{{ __('Name') }}</label>
                <input type="text" class="input w-full" id="name" wire:model="name" required>
            </div>
            <div class="mb-4">
                <label for="email">{{ __('Email') }}</label>
                <input type="email" class="input w-full" id="email" wire:model="email" required>
            </div>
            <div class="mb-4">
                <label for="password">{{ __('Password') }}</label>
                <input type="password" class="input w-full" id="password" wire:model="password" required>
            </div>
            <button class="btn btn-primary" type="submit">{{ __('Register') }}</button>
        </form>
    </x-card>
    <div class="max-w-md mx-auto">
        <a href="{{ route('auth.login') }}" class="link">{{ __('Already have an account? Login') }}</a>
    </div>
</x-layouts.base-layout>