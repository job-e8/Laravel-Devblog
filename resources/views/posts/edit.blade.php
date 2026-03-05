<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Post bewerken') }}
        </h2>
    </x-slot>
<main class="bg-[#C7D4E9FF] py-1 mx-0 my-0 h-[auto] min-h-[774px]">
    <div class="max-w-7xl mx-auto bg-[#7896c9] rounded-2xl my-10 p-10">
        <form action="{{ route('posts.update', $post->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            <div>
                <label for="title" class="font-impact text-xl text-white leading-tight">Title</label>
                <div class="mt-2">
                    <input type="text" name="title" id="title" value="{{ $post->title }}" class="block w-full bg-white font-impact rounded-md border-0 py-1.5 text-black shadow-sm ring-1 ring-inset ring-gray-900 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                </div>
            </div>
            <br>

            @error('title')
            {{ $message }}
            @enderror

            <div>
                <label for="body" class="font-impact text-xl text-white leading-tight">Beschrijving</label>
                <div class="mt-2">
                    <textarea type="text" name="body" id="body" class="block w-full white font-impact rounded-md border-0 py-1.5 text-black shadow-sm ring-1 ring-inset ring-gray-900 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">{{ $post->body }}</textarea>
                </div>
            </div>
            <br>

            @error('body')
            {{ $message }}
            @enderror

            <div class="col-span-full">
                <label for="cover-photo" class="block text-sm/6 font-impact text-white">Blog Foto</label>
                <div class="mt-2 flex justify-center rounded-lg border border-dashed border-white/25 px-6 py-10">
                    <div class="text-center">
                        <svg viewBox="0 0 24 24" fill="currentColor" data-slot="icon" aria-hidden="true" class="mx-auto size-12 text-gray-600">
                            <path d="M1.5 6a2.25 2.25 0 0 1 2.25-2.25h16.5A2.25 2.25 0 0 1 22.5 6v12a2.25 2.25 0 0 1-2.25 2.25H3.75A2.25 2.25 0 0 1 1.5 18V6ZM3 16.06V18c0 .414.336.75.75.75h16.5A.75.75 0 0 0 21 18v-1.94l-2.69-2.689a1.5 1.5 0 0 0-2.12 0l-.88.879.97.97a.75.75 0 1 1-1.06 1.06l-5.16-5.159a1.5 1.5 0 0 0-2.12 0L3 16.061Zm10.125-7.81a1.125 1.125 0 1 1 2.25 0 1.125 1.125 0 0 1-2.25 0Z" clip-rule="evenodd" fill-rule="evenodd" />
                        </svg>
                        <div class="mt-4 flex text-sm/6 text-gray-400">
                            <label for="image" class="relative cursor-pointer rounded-md bg-transparent font-impact text-black focus-within:outline-2 focus-within:outline-offset-2 focus-within:outline-indigo-500 hover:text-indigo-300">
                                <span>Upload a file</span>
                                <input id="image" type="file" name="image" class="sr-only" />
                            </label>
                            <p class="pl-1 text-white font-impact">or drag and drop</p>
                        </div>
                        <p class="text-xs/5 text-white font-impact">PNG, JPG, GIF up to 10MB</p>
                        <p class="text-xs/5 text-white font-impact">Image size required to be square</p>
                    </div>
                </div>
            </div>
            <br>

            @error('image')
            {{ $message }}
            @enderror

            <button type="submit" class="rounded-md bg-white px-3 py-2 text-sm font-impact text-black focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">Bewerken</button>
        </form>
    </div>
</main>
</x-app-layout>
