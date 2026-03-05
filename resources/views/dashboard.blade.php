<x-app-layout>
    <x-slot name="header">
        <h2 class="font-impact text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-[#9FB6E3] h-[auto] min-h-[761px]">
        <div class="max-w-7xl mx-auto bg-[#7896c9] sm:px-6 lg:px-8 rounded-[10px]">
            <div class="overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-white dark:text-white font-impact">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
