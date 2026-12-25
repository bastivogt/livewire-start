<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>

<div>
    <x-layouts.base-layout>
        <h1>Todo Details</h1>
        <p>{{ $todo->title }}</p>
        <p>{{ $todo->description }}</p>
        <p>{{ $todo->completed ? 'Completed' : 'Not Completed' }}</p>
    </x-layouts.base-layout>
</div>