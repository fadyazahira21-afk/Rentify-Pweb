@props(['text'])
<div class="flex flex-col items-center px-6 py-12 text-center">
    <span class="grid h-14 w-14 place-items-center rounded-2xl bg-brand-50 text-brand-500">
        <x-icon name="box" class="h-7 w-7" />
    </span>
    <p class="mt-3 text-sm text-slate-500">{{ $text }}</p>
    {{ $slot }}
</div>
