<?php

namespace App\Concerns;

use InvalidArgumentException;
use Livewire\Component;

/** @mixin Component */
trait InteractsWithFlashMessages
{
    protected function flashMessage(string $type, string $text, bool $redirect = false): void
    {
        if (! in_array($type, ['success', 'error'], true)) {
            throw new InvalidArgumentException("Unbekannter Nachrichtentyp: {$type}");
        }

        if ($redirect) {
            session()->flash($type, $text);

            return;
        }

        $this->dispatch(
            'flash-message',
            message: ['type' => $type, 'text' => $text],
        )->to('flash-message');
    }
}