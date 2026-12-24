@extends('layouts.admin')
@section('title', 'Karir & Lowongan')
@section('page-title', 'Karir & Lowongan')
@section('content')

<div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;margin-bottom:1.5rem;">
  <div>
    <h1 style="font-size:1.5rem;font-weight:800;color:#1E293B;margin:0 0 .25rem;letter-spacing:-.02em;">Kelola Lowongan Karir</h1>
    <p style="font-size:.875rem;color:#64748B;margin:0;">{{ $items->count() }} posisi terdaftar (sinkron dengan /karir &amp; Schema JobPosting)</p>
  </div>
  <div style="display:flex;gap:.6rem;flex-wrap:wrap;">
    <a href="{{ route('careers.index') }}" target="_blank" style="display:inline-flex;align-items:center;gap:.45rem;background:#F1F5F9;color:#0F172A;font-size:.85rem;font-weight:700;padding:.65rem 1.1rem;border-radius:10px;text-decoration:none;">
      Lihat Halaman /karir
    </a>
    <a href="{{ route('admin.careers.create') }}" style="display:inline-flex;align-items:center;gap:.45rem;background:#0F172A;color:#fff;font-size:.85rem;font-weight:700;padding:.65rem 1.2rem;border-radius:10px;text-decoration:none;">
      + Tambah Lowongan
    </a>
  </div>
</div>

@if(session('success'))
  <div style="background:#ECFDF5;border:1px solid #A7F3D0;color:#065F46;padding:.9rem 1.15rem;border-radius:12px;font-size:.85rem;font-weight:600;margin-bottom:1.25rem;">
    {{ session('success') }}
  </div>
@endif

<div style="background:#fff;border:1px solid #E2E8F0;border-radius:14px;overflow:hidden;">
  <div style="overflow-x:auto;">
    <table style="width:100%;border-collapse:collapse;font-size:.85rem;">
      <thead>
        <tr style="background:#F8FAFC;border-bottom:1px solid #E2E8F0;text-align:left;color:#475569;">
          <th style="padding:.85rem 1rem;">#</th>
          <th style="padding:.85rem 1rem;">Posisi &amp; URL</th>
          <th style="padding:.85rem 1rem;">Divisi &amp; Lokasi</th>
          <th style="padding:.85rem 1rem;">Batas Lamaran</th>
          <th style="padding:.85rem 1rem;">Status</th>
          <th style="padding:.85rem 1rem;text-align:right;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($items as $item)
        <tr style="border-bottom:1px solid #F1F5F9;">
          <td style="padding:.9rem 1rem;color:#64748B;font-weight:700;">{{ $item->order }}</td>
          <td style="padding:.9rem 1rem;">
            <div style="font-weight:700;color:#0F172A;">{{ $item->title }}</div>
            <div style="font-size:.75rem;color:#64748B;">/karir/{{ $item->slug }}</div>
          </td>
          <td style="padding:.9rem 1rem;">
            <div style="font-weight:600;color:#334155;">{{ $item->division ?: '-' }}</div>
            <div style="font-size:.75rem;color:#64748B;">{{ $item->location }}</div>
          </td>
          <td style="padding:.9rem 1rem;color:#475569;">{{ $item->closing_label ?: ($item->closing_date ? $item->closing_date->format('d M Y') : '-') }}</td>
          <td style="padding:.9rem 1rem;">
            @if($item->is_active)
              <span style="background:#ECFDF5;color:#059669;font-size:.72rem;font-weight:700;padding:.2rem .6rem;border-radius:999px;">Dibuka</span>
            @else
              <span style="background:#F1F5F9;color:#64748B;font-size:.72rem;font-weight:700;padding:.2rem .6rem;border-radius:999px;">Tutup</span>
            @endif
          </td>
          <td style="padding:.9rem 1rem;text-align:right;white-space:nowrap;">
            <a href="{{ route('careers.show', $item->slug) }}" target="_blank" style="color:#64748B;text-decoration:none;font-size:.78rem;font-weight:700;margin-right:.5rem;">Lihat</a>
            <a href="{{ route('admin.careers.edit', $item) }}" style="background:#EFF6FF;color:#2563EB;padding:.4rem .75rem;border-radius:8px;text-decoration:none;font-size:.78rem;font-weight:700;margin-right:.35rem;">Edit</a>
            <form method="POST" action="{{ route('admin.careers.destroy', $item) }}" style="display:inline-block;" onsubmit="return confirm('Hapus lowongan ini?')">
              @csrf
              @method('DELETE')
              <button type="submit" style="background:#FEF2F2;color:#DC2626;border:none;padding:.4rem .75rem;border-radius:8px;font-size:.78rem;font-weight:700;cursor:pointer;">Hapus</button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="6" style="padding:2rem;text-align:center;color:#64748B;">Belum ada lowongan.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

@endsection
