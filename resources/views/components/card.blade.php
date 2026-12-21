@props(
    [
        'title' => '',
    ]
)
<div {{ $attributes->class(['card w-full bg-base-150 dark:bg-base-200 shadow-sm mx-auto mb-4']) }}>
    <div class="card-body">
        <h2 class="card-title">{{ $title }}</h2>
        {{ $slot }}
    </div>
</div>