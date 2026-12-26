<div class="mb-4">
    <label for="title">{{ __('Title') }}</label>
    <input type="text" 
        @class([
            'input w-full',
            'input-error' => $errors->has('title')
        ])
        id="title" 
        wire:model="title"
        >
    @error('title') 
        <span class="text-sm text-error">{{ $message }}</span> 
    @enderror
</div>
<div class="mb-4">
    <label for="description">{{ __('Description') }}</label>
    <textarea class="textarea w-full" id="description" wire:model="description"></textarea>
    @error('description') 
        <span class="text-sm text-error">{{ $message }}</span> 
    @enderror
</div>
<div class="mb-4">
    
    {{-- <input type="hidden" wire:model="completed" value="0"> --}}
    <input type="checkbox" class="checkbox checkbox-primary" id="completed" wire:model="completed">
    <label for="completed">{{ __('Completed') }}</label>
    @error('completed') 
        <span class="text-sm text-error">{{ $message }}</span> 
    @enderror
</div>