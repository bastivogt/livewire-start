<?php

use Livewire\Component;
use App\Models\Todo;
use Livewire\Attributes\Title;

new #[Title("Create Todo")] class extends Component
{
    public $title;
    public $description;
    public $completed = false;

    public function submit()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'completed' => 'boolean',
        ]);

        Todo::create([
            'title' => $this->title,
            'description' => $this->description,
            'completed' => $this->completed,
        ]);
        session()->flash('message', 'Todo created successfully.');
        return $this->redirectRoute('todos.index');
    }
};
?>

<x-base-layout>
    <h1>Create Todo</h1>
    <form wire:submit.prevent="submit">
        <x-todo-form-fields />
        <button class="btn btn-primary" type="submit">Create Todo</button>
    </form>

</x-base-layout>