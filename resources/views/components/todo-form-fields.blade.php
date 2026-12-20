<div>
    <label for="title">Title</label>
    <input type="text" id="title" wire:model="title">
    @error('title') 
        <span>{{ $message }}</span> 
    @enderror
</div>
<div>
    <label for="description">Description</label>
    <textarea id="description" wire:model="description"></textarea>
    @error('description') 
        <span>{{ $message }}</span> 
    @enderror
</div>
<div>
    <label for="completed">Completed</label>
    <input type="hidden" wire:model="completed" value="0">
    <input type="checkbox" id="completed" wire:model="completed">
    @error('completed') 
        <span>{{ $message }}</span> 
    @enderror
</div>