<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Apply for Accommodation') }}
        </h2>
    </x-slot>

    @livewire('application-form')
</x-app-layout>