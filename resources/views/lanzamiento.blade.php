<x-layout.app>
    <x-slot:title>
        Lanzamiento
    </x-slot>
    {{-- <x-lanzamiento :release-date="$releaseDate" :message="$message" /> --}}
    <x-lanzamiento :$releaseDate :$message />
</x-layout.app>