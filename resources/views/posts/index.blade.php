<x-app-layout>

    <x-slot name="header">
        <h2 class="font-impact text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Post overzicht') }}
        </h2>
    </x-slot>
<main class="bg-[#C7D4E9FF] py-10">
<body class="">
    <div class="max-w-7xl mx-auto bg-[#7896c9] rounded-2xl py-10 p-10">

        <a href="{{ route('posts.create') }}" class="rounded-md bg-green-500 px-3 py-2 text-sm font-impact text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-500">Aanmaken</a>
        <br><br>
            @if (session('success'))
                <div class="">
                    <div class="inline-block rounded-md bg-red-500 px-3 py-1 text-sm font-impact text-white">
                        {{ session('success') }}
                    </div>
                </div>
            @endif
        <div class="max-w-4xl mx-auto bg-[#5586C2] rounded-2xl my-10 p-10 justify-center">
                @foreach($posts as $post)
                    <img src="{{ asset('storage/' . $post->image) }}" alt="" class="rounded-md max-w-[350px] max-h-[350px]">

                    <div class="font-impact text-white text-2xl">
                        {{ $post->title }}
                    </div>
                    <div class="font-impact text-gray-300 text-1xl">
                        {{ $post->body }}
                    </div>
                    <br>
                    <div class="flex flex-row gap-4">
                        <a href="{{ route('posts.edit', $post->id) }}" class="rounded-md bg-white/10 px-3 py-2 text-sm font-impact text-white inset-ring inset-ring-white/5 hover:bg-white/20">Bewerken</a>

                        <form action="{{ route('posts.destroy', $post->id) }}" method="post">
                            @csrf
                            @method('delete')
                            <button class="rounded-md bg-white/10 px-3 py-2 text-sm font-impact text-white inset-ring inset-ring-white/5 hover:bg-white/20">Verwijderen</button>
                        </form>
                    </div>
                    <br>
                @endforeach
        </div>
    </div>
</body>
</main>
</x-app-layout>
