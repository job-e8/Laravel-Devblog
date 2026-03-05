@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-white border-[2px] bg-[#7896c9] text-white font-impact focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm']) }}>
