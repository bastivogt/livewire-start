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

        // Todo::create([
        //     'title' => $this->title,
        //     'description' => $this->description,
        //     'completed' => $this->completed,
        // ]);
        auth()->user()->todos()->create([
            'title' => $this->title,
            'description' => $this->description,
            'completed' => $this->completed,
        ]);
        session()->flash('success', 'Todo created successfully.');
        return $this->redirectRoute('todos.index', navigate: true);
    }
};
?>

<livewire:live-layout>
    <x-card title="Create Todo" class="mb-4">
        <form wire:submit.prevent="submit">
            <x-todo-form-fields />
            <button class="btn btn-primary" type="submit">Create Todo</button>
        </form>
    </x-card>
    <a class="link" href="{{ route('todos.index') }}" wire:navigate>Back to Todos</a>


</livewire:live-layout>