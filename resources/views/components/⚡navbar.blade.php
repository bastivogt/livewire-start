<?php

use Livewire\Component;
use App\Concerns\InteractsWithFlashMessages;

new class extends Component
{
    use InteractsWithFlashMessages;

    public function logout()
    {
        auth()->logout();
        session()->invalidate();
        session()->regenerateToken();
        $this->flashMessage('success', __('You have been logged out.'), redirect: true);
        return $this->redirectRoute('auth.login', navigate: true);
    }
};
?>

<div class="navbar bg-base-300 shadow-sm items-center">
  <div class="flex flex-1 items-center">
    <a class="btn btn-ghost text-xl" href="{{ route('todos.index') }}" wire:navigate>{{ config('app.name') }}</a>
  </div>
  <div class="flex-none">
    <ul class="menu menu-horizontal items-center px-1">
        <li class="flex items-center"><livewire:theme-switcher /></li>
        @guest
            <li><a href="{{ route('auth.login') }}" wire:navigate>{{ __('Login') }}</a></li>    
        @endguest
        @auth
            <li><a href="#">{{ __('Hello, :name!', ['name' => auth()->user()->name]) }}</a></li>
            <li><a href="#" wire:click.prevent="logout">{{ __('Logout') }}</a></li>
        @endauth

        <li>
          <details>
            <summary>{{ __('Language') }}</summary>
            <ul class="bg-base-200 rounded-t-none p-2">
              <li>
                <a href="{{ route('language.switch', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'font-bold' : '' }}" wire:navigate>
                  {{ __('English') }}
                </a>
              </li>
              <li>
                <a href="{{ route('language.switch', 'de') }}" class="{{ app()->getLocale() === 'de' ? 'font-bold' : '' }}" wire:navigate>
                  {{ __('German') }}
                </a>
              </li>
            </ul>
          </details>
        </li> 
        
    </ul>
  </div>
</div>