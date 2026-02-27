@props([
    'sidebar' => false,
])

@if($sidebar)
    <flux:sidebar.brand name="Game Review CRUD" {{ $attributes }}>
    </flux:sidebar.brand>
@else
    <flux:brand name="Game Review CRUD" {{ $attributes }}>
    </flux:brand>
@endif
