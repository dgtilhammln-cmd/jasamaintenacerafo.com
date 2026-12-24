@php $c = $career; @endphp
<div style="max-width:920px;margin:0 auto;">
  <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:.75rem;margin-bottom:1.25rem;">
    <h1 style="font-size:1.4rem;font-weight:800;color:#0F172A;margin:0;">{{ $c ? 'Edit Lowongan' : 'Tambah Lowongan Karir' }}</h1>
    <a href="{{ route('admin.careers.index') }}" style="background:#F1F5F9;color:#475569;padding:.55rem 1rem;border-radius:8px;text-decoration:none;font-size:.82rem;font-weight:700;">&larr; Kembali</a>
  </div>

  @if($errors->any())
    <div style="background:#FEF2F2;border:1px solid #FECACA;color:#991B1B;padding:.9rem 1.15rem;border-radius:10px;margin-bottom:1rem;font-size:.84rem;">
      <ul style="margin:0;padding-left:1.2rem;">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
  @endif

  <form method="POST" action="{{ $action }}" style="background:#fff;border:1px solid #E2E8F0;border-radius:14px;padding:1.5rem;display:flex;flex-direction:column;gap:1.1rem;">
    @csrf
    @if($method === 'PUT') @method('PUT') @endif

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:1rem;">
      <div>
        <label style="display:block;font-size:.8rem;font-weight:700;color:#334155;margin-bottom:.35rem;">Nama Posisi *</label>
        <input type="text" name="title" value="{{ old('title', $c?->title) }}" required style="width:100%;border:1.5px solid #CBD5E1;border-radius:8px;padding:.65rem .85rem;font-size:.88rem;">
      </div>
      <div>
        <label style="display:block;font-size:.8rem;font-weight:700;color:#334155;margin-bottom:.35rem;">Slug URL</label>
        <input type="text" name="slug" value="{{ old('slug', $c?->slug) }}" pattern="[a-z0-9\-]*" placeholder="auto-dari-judul" style="width:100%;border:1.5px solid #CBD5E1;border-radius:8px;padding:.65rem .85rem;font-size:.88rem;">
      </div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1rem;">
      <div>
        <label style="display:block;font-size:.8rem;font-weight:700;color:#334155;margin-bottom:.35rem;">Divisi</label>
        <input type="text" name="division" value="{{ old('division', $c?->division ?? 'Teknik & Proyek') }}" style="width:100%;border:1.5px solid #CBD5E1;border-radius:8px;padding:.65rem .85rem;font-size:.88rem;">
      </div>
      <div>
        <label style="display:block;font-size:.8rem;font-weight:700;color:#334155;margin-bottom:.35rem;">Lokasi Penempatan *</label>
        <input type="text" name="location" value="{{ old('location', $c?->location ?? 'Surabaya, Jawa Timur') }}" required style="width:100%;border:1.5px solid #CBD5E1;border-radius:8px;padding:.65rem .85rem;font-size:.88rem;">
      </div>
      <div>
        <label style="display:block;font-size:.8rem;font-weight:700;color:#334155;margin-bottom:.35rem;">Email Tujuan Lamaran</label>
        <input type="email" name="apply_email" value="{{ old('apply_email', $c?->apply_email ?? 'office@mse.co.id') }}" style="width:100%;border:1.5px solid #CBD5E1;border-radius:8px;padding:.65rem .85rem;font-size:.88rem;">
      </div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1rem;">
      <div>
        <label style="display:block;font-size:.8rem;font-weight:700;color:#334155;margin-bottom:.35rem;">Tanggal Tutup (ISO)</label>
        <input type="date" name="closing_date" value="{{ old('closing_date', $c?->closing_date?->format('Y-m-d') ?? '2027-01-31') }}" style="width:100%;border:1.5px solid #CBD5E1;border-radius:8px;padding:.65rem .85rem;font-size:.88rem;">
      </div>
      <div>
        <label style="display:block;font-size:.8rem;font-weight:700;color:#334155;margin-bottom:.35rem;">Label Tutup (mis. 31 Januari 2027)</label>
        <input type="text" name="closing_label" value="{{ old('closing_label', $c?->closing_label ?? '31 Januari 2027') }}" style="width:100%;border:1.5px solid #CBD5E1;border-radius:8px;padding:.65rem .85rem;font-size:.88rem;">
      </div>
      <div>
        <label style="display:block;font-size:.8rem;font-weight:700;color:#334155;margin-bottom:.35rem;">Urutan</label>
        <input type="number" name="order" value="{{ old('order', $c?->order ?? 0) }}" min="0" style="width:100%;border:1.5px solid #CBD5E1;border-radius:8px;padding:.65rem .85rem;font-size:.88rem;">
      </div>
    </div>

    <div>
      <label style="display:block;font-size:.8rem;font-weight:700;color:#334155;margin-bottom:.35rem;">Ringkasan Posisi</label>
      <textarea name="summary" rows="2" style="width:100%;border:1.5px solid #CBD5E1;border-radius:8px;padding:.65rem .85rem;font-size:.88rem;">{{ old('summary', $c?->summary) }}</textarea>
    </div>

    <div>
      <label style="display:block;font-size:.8rem;font-weight:700;color:#334155;margin-bottom:.35rem;">Tugas (1 poin per baris)</label>
      @php $resText = old('responsibilities_text', is_array($c?->responsibilities) ? implode("\n", $c->responsibilities) : ''); @endphp
      <textarea name="responsibilities_text" rows="5" style="width:100%;border:1.5px solid #CBD5E1;border-radius:8px;padding:.65rem .85rem;font-size:.88rem;">{{ $resText }}</textarea>
    </div>

    <div>
      <label style="display:block;font-size:.8rem;font-weight:700;color:#334155;margin-bottom:.35rem;">Syarat (1 poin per baris)</label>
      @php $reqText = old('requirements_text', is_array($c?->requirements) ? implode("\n", $c->requirements) : ''); @endphp
      <textarea name="requirements_text" rows="5" style="width:100%;border:1.5px solid #CBD5E1;border-radius:8px;padding:.65rem .85rem;font-size:.88rem;">{{ $reqText }}</textarea>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:1rem;padding-top:.5rem;border-top:1px solid #F1F5F9;">
      <div>
        <label style="display:block;font-size:.8rem;font-weight:700;color:#334155;margin-bottom:.35rem;">SEO Meta Title</label>
        <input type="text" name="meta_title" value="{{ old('meta_title', $c?->meta_title) }}" style="width:100%;border:1.5px solid #CBD5E1;border-radius:8px;padding:.6rem .85rem;font-size:.85rem;">
      </div>
      <div>
        <label style="display:block;font-size:.8rem;font-weight:700;color:#334155;margin-bottom:.35rem;">SEO Meta Keywords</label>
        <input type="text" name="meta_keywords" value="{{ old('meta_keywords', $c?->meta_keywords) }}" style="width:100%;border:1.5px solid #CBD5E1;border-radius:8px;padding:.6rem .85rem;font-size:.85rem;">
      </div>
    </div>
    <div>
      <label style="display:block;font-size:.8rem;font-weight:700;color:#334155;margin-bottom:.35rem;">SEO Meta Description</label>
      <textarea name="meta_desc" rows="2" style="width:100%;border:1.5px solid #CBD5E1;border-radius:8px;padding:.6rem .85rem;font-size:.85rem;">{{ old('meta_desc', $c?->meta_desc) }}</textarea>
    </div>

    <label style="display:flex;align-items:center;gap:.45rem;font-size:.86rem;font-weight:700;color:#334155;cursor:pointer;">
      <input type="hidden" name="is_active" value="0">
      <input type="checkbox" name="is_active" value="1" {{ old('is_active', $c ? $c->is_active : true) ? 'checked' : '' }} style="width:17px;height:17px;">
      Aktif / Lowongan Dibuka
    </label>

    <div style="display:flex;justify-content:flex-end;gap:.75rem;padding-top:.75rem;border-top:1px solid #F1F5F9;">
      <a href="{{ route('admin.careers.index') }}" style="background:#F1F5F9;color:#475569;padding:.7rem 1.25rem;border-radius:8px;text-decoration:none;font-weight:700;font-size:.88rem;">Batal</a>
      <button type="submit" style="background:#0F172A;color:#fff;border:none;padding:.7rem 1.5rem;border-radius:8px;font-weight:700;font-size:.88rem;cursor:pointer;">Simpan Lowongan</button>
    </div>
  </form>
</div>
