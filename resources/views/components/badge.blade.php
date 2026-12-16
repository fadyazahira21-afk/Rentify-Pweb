@props(['booking'])
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold ' . $booking->badgeClass()]) }}>
    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
    {{ ucfirst($booking->status) }}
</span>
