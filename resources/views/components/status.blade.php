@props(['active'])
<span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">
    {{ $active ? 'Aktif' : 'Nonaktif' }}
</span>
