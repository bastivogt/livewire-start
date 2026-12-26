<?php

use Livewire\Component;
use App\Models\Todo;
use Livewire\Attributes\Title;
use App\Concerns\InteractsWithFlashMessages;

new #[Title("Create Todo")] class extends Component
{
    use InteractsWithFlashMessages;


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
        //session()->flash('success', 'Todo created successfully.');
        $this->flashMessage('success', __('Todo created successfully.'), redirect: true);
        return $this->redirectRoute('todos.index', navigate: true);
    }
};
?>

<div>
    <x-layouts.base-layout>
        <x-card title="{{ __('Create Todo') }}" class="mb-4">
            <form wire:submit.prevent="submit">
                <x-todos.todo-form-fields />
                <button class="btn btn-primary" type="submit">{{ __('Create Todo') }}</button>
            </form>
        </x-card>
        <a class="link" href="{{ route('todos.index') }}" wire:navigate>{{ __('Back to Todos') }}</a>

    </x-layouts.base-layout>
</div>