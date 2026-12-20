<?php

use Livewire\Component;
use App\Models\Todo;

new class extends Component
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

<div>
    <h1>Create Todo</h1>
    <form wire:submit.prevent="submit">
        <x-todo-form-fields />
        <button type="submit">Create Todo</button>
    </form>

</div>