<?php

use Livewire\Component;
use App\Models\Todo;
use Livewire\Attributes\Title;

new #[Title('Todos')] class extends Component
{
    public $todos;

    public function mount()
    {
        $this->todos = $this->allTodos();
    }

    
    protected function allTodos()
    {
        
        return auth()->user()->todos()->orderBy('completed', 'asc')->orderBy('created_at', 'desc')->get();
        //return Todo::orderBy('completed', 'asc')->orderBy('created_at', 'desc')->get();
    }

    public function delete(Todo $todo)
    {
        $todo->delete();
        $this->todos = $this->allTodos();
        session()->now('success', 'Todo deleted successfully.');
    }

    public function toggleCompleted(Todo $todo)
    {
        $todo->update(['completed' => !$todo->completed]);
        $this->todos = $this->allTodos();
        session()->now('success', 'Todo status updated successfully.');
    }
};
?>

<livewire:live-layout> 
    <h1>Todos</h1>
    <a class="btn btn-primary" href="{{ route('todos.create') }}" wire:navigate>Create Todo</a>
    @if(!$todos->isEmpty())
        <ul>
            @foreach($todos as $todo)
                <li wire:key="todo-{{ $todo->id }}">
                    {{ $todo->title }} - {{ $todo->description }} - {{ $todo->completed ? 'Completed' : 'Not Completed' }}
                    <a class="link" href="{{ route('todos.update', $todo->id) }}" wire:navigate>Edit</a>
                    <a class="link" wire:click.prevent="delete({{ $todo->id }})" wire:confirm="Are you sure you want to delete this todo?" href="#">Delete</a>
                    <a class="link" wire:click.prevent="toggleCompleted({{ $todo->id }})" href="#">
                        {{ $todo->completed ? 'Mark as Not Completed' : 'Mark as Completed' }}
                    </a>
                </li>
            @endforeach
        </ul>
    @else
        <p>No todos found.</p>
    @endif

</livewire:live-layout>