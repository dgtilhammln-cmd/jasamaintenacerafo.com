@extends('layouts.admin')
@section('title', 'Track Record Proyek')
@section('page-title', 'Track Record Proyek')
@section('content')

<div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;margin-bottom:1.5rem;">
  <div>
    <h1 style="font-size:1.5rem;font-weight:800;color:#1E293B;margin:0 0 .25rem;letter-spacing:-.02em;">Kelola Track Record Proyek</h1>
    <p style="font-size:.875rem;color:#64748B;margin:0;">{{ number_format($stats['total']) }} proyek tercatat (sinkron dengan /projects &amp; Sitemap SEO)</p>
  </div>
  <div style="display:flex;gap:.6rem;flex-wrap:wrap;">
    <a href="{{ route('projects.index') }}" target="_blank" style="display:inline-flex;align-items:center;gap:.45rem;background:#F1F5F9;color:#0F172A;font-size:.85rem;font-weight:700;padding:.65rem 1.1rem;border-radius:10px;text-decoration:none;">
      Lihat Halaman Publik
    </a>
    <a href="{{ route('admin.projects.create') }}" style="display:inline-flex;align-items:center;gap:.45rem;background:#0F172A;color:#fff;font-size:.85rem;font-weight:700;padding:.65rem 1.2rem;border-radius:10px;text-decoration:none;">
      + Tambah Proyek
    </a>
  </div>
</div>

@if(session('success'))
  <div style="background:#ECFDF5;border:1px solid #A7F3D0;color:#065F46;padding:.9rem 1.15rem;border-radius:12px;font-size:.85rem;font-weight:600;margin-bottom:1.25rem;">
    {{ session('success') }}
  </div>
@endif

{{-- Stats --}}
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:1rem;margin-bottom:1.5rem;">
  <div style="background:#fff;border-radius:14px;padding:1.1rem 1.25rem;border:1px solid #E2E8F0;">
    <div style="font-size:1.5rem;font-weight:800;color:#0F172A;">{{ number_format($stats['total']) }}</div>
    <div style="font-size:.75rem;color:#64748B;font-weight:600;">Total Proyek</div>
  </div>
  <div style="background:#fff;border-radius:14px;padding:1.1rem 1.25rem;border:1px solid #E2E8F0;">
    <div style="font-size:1.5rem;font-weight:800;color:#059669;">{{ number_format($stats['active']) }}</div>
    <div style="font-size:.75rem;color:#64748B;font-weight:600;">Aktif Publik</div>
  </div>
  <div style="background:#fff;border-radius:14px;padding:1.1rem 1.25rem;border:1px solid #E2E8F0;">
    <div style="font-size:1.5rem;font-weight:800;color:#64748B;">{{ number_format($stats['archived']) }}</div>
    <div style="font-size:.75rem;color:#64748B;font-weight:600;">Diarsipkan</div>
  </div>
  <div style="background:#fff;border-radius:14px;padding:1.1rem 1.25rem;border:1px solid #E2E8F0;">
    <div style="font-size:1.5rem;font-weight:800;color:#D97706;">{{ number_format($stats['featured']) }}</div>
    <div style="font-size:.75rem;color:#64748B;font-weight:600;">Featured (Beranda)</div>
  </div>
  <div style="background:#fff;border-radius:14px;padding:1.1rem 1.25rem;border:1px solid #E2E8F0;">
    <div style="font-size:1.5rem;font-weight:800;color:#2563EB;">{{ $stats['latest'] }}</div>
    <div style="font-size:.75rem;color:#64748B;font-weight:600;">Tahun Terbaru</div>
  </div>
</div>

{{-- Filter --}}
<form method="GET" action="{{ route('admin.projects.index') }}" style="background:#fff;border:1px solid #E2E8F0;border-radius:14px;padding:1rem;margin-bottom:1.25rem;display:flex;gap:.75rem;flex-wrap:wrap;align-items:center;">
  <input type="text" name="q" value="{{ $search }}" placeholder="Cari judul, klien, lokasi..." style="flex:1;min-width:200px;border:1.5px solid #CBD5E1;border-radius:8px;padding:.55rem .85rem;font-size:.85rem;">
  <select name="category" style="border:1.5px solid #CBD5E1;border-radius:8px;padding:.55rem .85rem;font-size:.85rem;">
    <option value="">Semua Kategori</option>
    @foreach($categories as $c)
      <option value="{{ $c }}" {{ $category === $c ? 'selected' : '' }}>{{ $c }}</option>
    @endforeach
  </select>
  <select name="year" style="border:1.5px solid #CBD5E1;border-radius:8px;padding:.55rem .85rem;font-size:.85rem;">
    <option value="">Semua Tahun</option>
    @foreach($years as $y)
      <option value="{{ $y }}" {{ (string) $year === (string) $y ? 'selected' : '' }}>{{ $y }}</option>
    @endforeach
  </select>
  <select name="status" style="border:1.5px solid #CBD5E1;border-radius:8px;padding:.55rem .85rem;font-size:.85rem;">
    <option value="">Semua Status</option>
    <option value="active" {{ ($status ?? '') === 'active' ? 'selected' : '' }}>Aktif Publik</option>
    <option value="archived" {{ ($status ?? '') === 'archived' ? 'selected' : '' }}>Diarsipkan</option>
  </select>
  <button type="submit" style="background:#0F172A;color:#fff;border:none;border-radius:8px;padding:.6rem 1.1rem;font-size:.85rem;font-weight:700;cursor:pointer;">Filter</button>
  @if($search || $category || $year || ($status ?? ''))
    <a href="{{ route('admin.projects.index') }}" style="font-size:.8rem;color:#64748B;text-decoration:none;padding:.5rem .75rem;">Reset</a>
  @endif
</form>

{{-- Table --}}
<div style="background:#fff;border:1px solid #E2E8F0;border-radius:14px;overflow:hidden;">
  <div style="overflow-x:auto;">
    <table style="width:100%;border-collapse:collapse;font-size:.84rem;">
      <thead>
        <tr style="background:#F8FAFC;border-bottom:1px solid #E2E8F0;text-align:left;color:#475569;">
          <th style="padding:.85rem 1rem;">Tahun</th>
          <th style="padding:.85rem 1rem;">Judul Proyek &amp; Slug</th>
          <th style="padding:.85rem 1rem;">Kategori</th>
          <th style="padding:.85rem 1rem;">Klien &amp; Lokasi</th>
          <th style="padding:.85rem 1rem;">Status</th>
          <th style="padding:.85rem 1rem;text-align:right;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($items as $item)
        <tr style="border-bottom:1px solid #F1F5F9;">
          <td style="padding:.85rem 1rem;font-weight:800;color:#DC2626;white-space:nowrap;">{{ $item->year ?: '-' }}</td>
          <td style="padding:.85rem 1rem;min-width:240px;">
            <div style="font-weight:700;color:#0F172A;">{{ $item->title }}</div>
            <div style="font-size:.74rem;color:#64748B;">/projects/{{ $item->slug }} @if($item->is_featured)<span style="color:#D97706;font-weight:700;">• Featured</span>@endif</div>
          </td>
          <td style="padding:.85rem 1rem;white-space:nowrap;">
            <span style="background:#F1F5F9;color:#334155;font-size:.74rem;font-weight:700;padding:.2rem .55rem;border-radius:6px;">{{ $item->category }}</span>
          </td>
          <td style="padding:.85rem 1rem;min-width:200px;">
            <div style="font-weight:600;color:#334155;">{{ $item->client ?: '-' }}</div>
            <div style="font-size:.74rem;color:#64748B;">{{ $item->location ?: '-' }}</div>
          </td>
          <td style="padding:.85rem 1rem;white-space:nowrap;">
            @if($item->is_active)
              <span style="background:#ECFDF5;color:#059669;font-size:.72rem;font-weight:700;padding:.2rem .55rem;border-radius:999px;">Aktif</span>
            @else
              <span style="background:#FEF3C7;color:#B45309;font-size:.72rem;font-weight:700;padding:.2rem .55rem;border-radius:999px;">Diarsipkan</span>
            @endif
          </td>
          <td style="padding:.85rem 1rem;text-align:right;white-space:nowrap;">
            @if($item->is_active)
              <a href="{{ route('projects.show', $item->slug) }}" target="_blank" style="color:#64748B;text-decoration:none;font-size:.78rem;font-weight:700;margin-right:.5rem;">Lihat</a>
            @endif
            <form method="POST" action="{{ route('admin.projects.toggle', $item) }}" style="display:inline-block;margin-right:.35rem;">
              @csrf
              <button type="submit" style="background:{{ $item->is_active ? '#FEF3C7' : '#ECFDF5' }};color:{{ $item->is_active ? '#B45309' : '#059669' }};border:none;padding:.4rem .65rem;border-radius:8px;font-size:.76rem;font-weight:700;cursor:pointer;">
                {{ $item->is_active ? 'Arsipkan' : 'Aktifkan' }}
              </button>
            </form>
            <a href="{{ route('admin.projects.edit', $item) }}" style="background:#EFF6FF;color:#2563EB;padding:.4rem .75rem;border-radius:8px;text-decoration:none;font-size:.78rem;font-weight:700;margin-right:.35rem;">Edit</a>
            <form method="POST" action="{{ route('admin.projects.destroy', $item) }}" style="display:inline-block;" onsubmit="return confirm('Hapus proyek ini?')">
              @csrf
              @method('DELETE')
              <button type="submit" style="background:#FEF2F2;color:#DC2626;border:none;padding:.4rem .75rem;border-radius:8px;font-size:.78rem;font-weight:700;cursor:pointer;">Hapus</button>
            </form>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="6" style="padding:2rem;text-align:center;color:#64748B;">Belum ada proyek yang cocok.</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<div style="margin-top:1.25rem;">
  {{ $items->links() }}
</div>

@endsection
