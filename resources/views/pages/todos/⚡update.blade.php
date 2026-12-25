<?php

use Livewire\Component;
use App\Models\Todo;

new class extends Component
{
    public string $title;
    public string $description;
    public bool $completed = false;  

    public Todo $todo;

    public function mount(Todo $todo)
    {
        $this->todo = $todo;
        $this->title = $todo->title;
        $this->description = $todo->description;
        $this->completed = $todo->completed;
    }   
    public function submit()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'completed' => 'boolean',
        ]);

        // $this->todo->update([
        //     'title' => $this->title,
        //     'description' => $this->description,
        //     'completed' => $this->completed,
        // ]);

        auth()->user()->todos()->where('id', $this->todo->id)->update([
            'title' => $this->title,
            'description' => $this->description,
            'completed' => $this->completed,
        ]);
        //$this->dispatch('flash-message', message: ['type' => 'success', 'text' => 'Todo updated successfully.']);
        $this->dispatch('flash-message', message: ['type' => 'success', 'text' => 'Todo updated successfully.']);
        return $this->redirectRoute('todos.index', navigate: true);
    }

    public function render()
    {
        return $this->view()->title($this->todo->title);
    }
};
?>
<div>  
    <x-layouts.base-layout>
        <x-card title="Update Todo" class="mb-4">
            <form wire:submit.prevent="submit">
                <x-todos.todo-form-fields />
                <button type="submit" class="btn btn-primary">Update Todo</button>
            </form>
        </x-card>
        <a class="link" href="{{ route('todos.index') }}" wire:navigate>Back to Todos</a>
    </x-layouts.base-layout>
</div>