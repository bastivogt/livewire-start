<?php

use Livewire\Component;
use App\Models\Todo;
use Livewire\Attributes\Title;
use Livewire\Attributes\On;


new #[Title('Todos')] class extends Component
{

    public $todos;

    public function mount()
    {
        $this->refreshTodos();
    }

    
    protected function allTodos()
    {
        
        return auth()->user()->todos()->orderBy('completed', 'asc')->orderBy('created_at', 'desc')->get();
        //return Todo::orderBy('completed', 'asc')->orderBy('created_at', 'desc')->get();
    }

    #[On('todo-changed')]
    public function refreshTodos()
    {
        $this->todos = $this->allTodos();
        //$this->dispatch('refresh-flash')->to('live-layout');

    }

};
?>

<div>
    <x-layouts.base-layout> 
        <a class="btn btn-success mb-10 btn-xl" href="{{ route('todos.create') }}" wire:navigate>{{ __('Create Todo') }}</a>
        <h1>{{ __('Todos') }}</h1>
        @if(!$todos->isEmpty())
            <ul>
                @foreach($todos as $todo)
                    <livewire:todos.todo-item :todo="$todo" wire:key="todo-{{ $todo->id }}" class="mb-4" />
                @endforeach
            </ul>
        @else
            <p>{{ __('No todos found.') }}</p>
        @endif

    </x-layouts.base-layout>
</div>