<?php

use Livewire\Component;
use App\Concerns\InteractsWithFlashMessages;


new class extends Component
{
    use InteractsWithFlashMessages;
    
    public $todo;

    public function mount($todo)
    {
        $this->todo = $todo;
    }
    public function toggleComplete()
    {
        $this->todo->completed = !$this->todo->completed;
        $this->todo->save();
        $this->flashMessage('success', 'Todo status updated successfully.');
        $this->dispatch('todo-changed');
    }


    public function delete()
    {
        $this->todo->delete();
        $this->flashMessage('success', 'Todo deleted successfully.');
        $this->dispatch('todo-changed');
    }
};
?>


<div {{ $attributes->class("card bg-base-150 dark:bg-base-300 shadow-sm") }}>
    <div class="card-body">
        <h3 class="card-title">
            <h2 class="card-title">{{ $todo->title }}</h2>
            <p class="card-text">{{ $todo->description }}</p>
            <div class="card-actions justify-end">
                <a class="btn btn-secondary" href="{{ route('todos.show', $todo->id) }}" wire:navigate>{{ __('View') }}</a>
                <a class="btn btn-primary" href="{{ route('todos.update', $todo->id) }}" wire:navigate>{{ __('Edit') }}</a>
                <button class="btn btn-primary {{$todo->completed ? 'btn-success' : 'btn-secondary' }}" wire:click="toggleComplete">
                    {{ $todo->completed ? __('Completed') : __('Incomplete') }}
                </button>
                <button class="btn btn-error" wire:click="delete" wire:confirm="{{ __('Are you sure you want to delete this todo?') }}">
                    {{ __('Delete') }}
                </button>
            </div>
        </h3>
    </div>
</div>