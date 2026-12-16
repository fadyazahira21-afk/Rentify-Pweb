<div {{ $attributes->merge(['class' => 'card p-6 text-sm']) }}>
    <h2 class="mb-3 flex items-center gap-2 font-bold text-slate-900"><x-icon name="alert" /> Aturan Sewa</h2>
    <ul class="list-disc space-y-1.5 pl-5 leading-relaxed text-slate-600">
        <li>Lama sewa dihitung termasuk hari mulai dan hari selesai.</li>
        <li>Sewa disetujui setelah pembayaran diverifikasi admin.</li>
        <li>Ambil barang di toko dengan menunjukkan kode sewa.</li>
        <li>Terlambat mengembalikan dikenai denda <strong>Rp {{ number_format(\App\Http\Controllers\ManageBookingController::DENDA_PER_HARI, 0, ',', '.') }} per hari</strong>.</li>
        <li>Kerusakan barang dikenai denda sesuai penilaian toko.</li>
    </ul>
</div>
