{{--
    Brand shown in the app's navigation (sidebar and header layouts): the
    full horizontal Hexágono logo, with a light-text variant for dark mode.
--}}
@props([
    'sidebar' => false,
])

@if($sidebar)
    <flux:sidebar.brand {{ $attributes }}>
        <x-slot name="logo" class="h-8 overflow-visible rounded-none">
            <img src="{{ asset('images/brand/hexagono-logo.png') }}" alt="Hexágono Communication Intelligence" class="h-8 w-auto dark:hidden">
            <img src="{{ asset('images/brand/hexagono-logo-claro.png') }}" alt="Hexágono Communication Intelligence" class="hidden h-8 w-auto dark:block">
        </x-slot>
    </flux:sidebar.brand>
@else
    <flux:brand {{ $attributes }}>
        <x-slot name="logo" class="h-8 overflow-visible rounded-none">
            <img src="{{ asset('images/brand/hexagono-logo.png') }}" alt="Hexágono Communication Intelligence" class="h-8 w-auto dark:hidden">
            <img src="{{ asset('images/brand/hexagono-logo-claro.png') }}" alt="Hexágono Communication Intelligence" class="hidden h-8 w-auto dark:block">
        </x-slot>
    </flux:brand>
@endif
