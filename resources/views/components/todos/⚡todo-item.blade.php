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
        //session()->flash('success', 'Todo status updated successfully.');
        $this->flashMessage('success', 'Todo status updated successfully.');
        $this->dispatch('todo-changed');
        //$this->dispatch('flash-refresh', message: 'Todo status updated successfully.')->to('live-layout');
        //$this->dispatch('flash-message', message: ['type' => 'success', 'text' => 'Todo status updated successfully.'])->to('flash-message');
    }


    public function delete()
    {
        $this->todo->delete();
        //session()->flash('success', 'Todo deleted successfully.');
        $this->flashMessage('success', 'Todo deleted successfully.');
        $this->dispatch('todo-changed');
        //$this->dispatch('flash-refresh', message: 'Todo deleted successfully.')->to('live-layout');
        //$this->dispatch('flash-message', message: ['type' => 'success', 'text' => 'Todo deleted successfully.'])->to('flash-message');
    }
};
?>


<div {{ $attributes->class("card bg-base-150 dark:bg-base-300 shadow-sm") }}>
    <div class="card-body">
        <h3 class="card-title">
            <h2 class="card-title">{{ $todo->title }}</h2>
            <p class="card-text">{{ $todo->description }}</p>
            <div class="card-actions justify-end">
                <a class="btn btn-secondary" href="{{ route('todos.show', $todo->id) }}" wire:navigate>View</a>
                <a class="btn btn-primary" href="{{ route('todos.update', $todo->id) }}" wire:navigate>Edit</a>
                <button class="btn btn-primary {{$todo->completed ? 'btn-success' : 'btn-secondary' }}" wire:click="toggleComplete">
                    {{ $todo->completed ? 'Completed' : 'Incomplete' }}
                </button>
                <button class="btn btn-error" wire:click="delete" wire:confirm="Are you sure you want to delete this todo?">
                    Delete
                </button>
            </div>
        </h3>
    </div>
</div>