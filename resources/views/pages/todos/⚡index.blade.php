<?php

use Livewire\Component;
use App\Models\Todo;

new class extends Component
{
    public $todos;

    public function mount()
    {
        $this->todos = $this->allTodos();
    }

    
    protected function allTodos()
    {
        return Todo::orderBy('completed', 'asc')->orderBy('created_at', 'desc')->get();
    }

    public function delete(Todo $todo)
    {
        $todo->delete();
        $this->todos = $this->allTodos();
        session()->now('message', 'Todo deleted successfully.');
    }

    public function toggleCompleted(Todo $todo)
    {
        $todo->update(['completed' => !$todo->completed]);
        $this->todos = $this->allTodos();
        session()->now('message', 'Todo status updated successfully.');
    }
};
?>

<div>
    @if(session()->has('message'))
    <div
        wire:key="message-{{ \Illuminate\Support\Str::uuid() }}"
        x-data="{ visible: true }"
        x-init="setTimeout(() => visible = false, 3000)"
        x-show="visible"
        x-transition
        role="status"
        class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative"
    >
        {{ session('message') }}
    </div>
    @endif
    <h1>Todos</h1>
    <a class="link" href="{{ route('todos.create') }}">Create Todo</a>
    @if(!$todos->isEmpty())
        <ul>
            @foreach($todos as $todo)
                <li wire:key="todo-{{ $todo->id }}">
                    {{ $todo->title }} - {{ $todo->description }} - {{ $todo->completed ? 'Completed' : 'Not Completed' }}
                    <a class="link" href="{{ route('todos.update', $todo->id) }}">Edit</a>
                    <a class="link" wire:click="delete({{ $todo->id }})" wire:confirm="Are you sure you want to delete this todo?" href="#">Delete</a>
                    <a class="link" wire:click="toggleCompleted({{ $todo->id }})" href="#">
                        {{ $todo->completed ? 'Mark as Not Completed' : 'Mark as Completed' }}
                    </a>
                </li>
            @endforeach
        </ul>
    @else
        <p>No todos found.</p>
    @endif

</div>