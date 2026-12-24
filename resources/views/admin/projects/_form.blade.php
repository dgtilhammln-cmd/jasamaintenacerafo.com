@php $p = $project; @endphp
<div style="max-width:960px;margin:0 auto;">
  <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:.75rem;margin-bottom:1.25rem;">
    <h1 style="font-size:1.4rem;font-weight:800;color:#0F172A;margin:0;">{{ $p ? 'Edit Proyek' : 'Tambah Proyek Baru' }}</h1>
    <a href="{{ route('admin.projects.index') }}" style="background:#F1F5F9;color:#475569;padding:.55rem 1rem;border-radius:8px;text-decoration:none;font-size:.82rem;font-weight:700;">&larr; Kembali</a>
  </div>

  @if($errors->any())
    <div style="background:#FEF2F2;border:1px solid #FECACA;color:#991B1B;padding:.9rem 1.15rem;border-radius:10px;margin-bottom:1rem;font-size:.84rem;">
      <ul style="margin:0;padding-left:1.2rem;">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
  @endif

  <form method="POST" action="{{ $action }}" enctype="multipart/form-data" style="background:#fff;border:1px solid #E2E8F0;border-radius:14px;padding:1.5rem;display:flex;flex-direction:column;gap:1.1rem;">
    @csrf
    @if($method === 'PUT') @method('PUT') @endif

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:1rem;">
      <div>
        <label style="display:block;font-size:.8rem;font-weight:700;color:#334155;margin-bottom:.35rem;">Judul Proyek *</label>
        <input type="text" name="title" value="{{ old('title', $p?->title) }}" required style="width:100%;border:1.5px solid #CBD5E1;border-radius:8px;padding:.65rem .85rem;font-size:.88rem;">
      </div>
      <div>
        <label style="display:block;font-size:.8rem;font-weight:700;color:#334155;margin-bottom:.35rem;">Slug URL (opsional, auto dari judul)</label>
        <input type="text" name="slug" value="{{ old('slug', $p?->slug) }}" pattern="[a-z0-9\-]*" placeholder="contoh-proyek-trafo" style="width:100%;border:1.5px solid #CBD5E1;border-radius:8px;padding:.65rem .85rem;font-size:.88rem;">
      </div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1rem;">
      <div>
        <label style="display:block;font-size:.8rem;font-weight:700;color:#334155;margin-bottom:.35rem;">Kategori *</label>
        <input type="text" name="category" list="proj-cats" value="{{ old('category', $p?->category ?? 'Maintenance') }}" required style="width:100%;border:1.5px solid #CBD5E1;border-radius:8px;padding:.65rem .85rem;font-size:.88rem;">
        <datalist id="proj-cats">
          @foreach($categories as $c)<option value="{{ $c }}">@endforeach
        </datalist>
      </div>
      <div>
        <label style="display:block;font-size:.8rem;font-weight:700;color:#334155;margin-bottom:.35rem;">Tahun</label>
        <input type="number" name="year" value="{{ old('year', $p?->year ?? date('Y')) }}" min="1970" max="2100" style="width:100%;border:1.5px solid #CBD5E1;border-radius:8px;padding:.65rem .85rem;font-size:.88rem;">
      </div>
      <div>
        <label style="display:block;font-size:.8rem;font-weight:700;color:#334155;margin-bottom:.35rem;">Status</label>
        <input type="text" name="status" value="{{ old('status', $p?->status ?? 'Selesai') }}" style="width:100%;border:1.5px solid #CBD5E1;border-radius:8px;padding:.65rem .85rem;font-size:.88rem;">
      </div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:1rem;">
      <div>
        <label style="display:block;font-size:.8rem;font-weight:700;color:#334155;margin-bottom:.35rem;">Nama Klien</label>
        <input type="text" name="client" value="{{ old('client', $p?->client) }}" placeholder="PT. ..." style="width:100%;border:1.5px solid #CBD5E1;border-radius:8px;padding:.65rem .85rem;font-size:.88rem;">
      </div>
      <div>
        <label style="display:block;font-size:.8rem;font-weight:700;color:#334155;margin-bottom:.35rem;">Lokasi Proyek (GEO)</label>
        <input type="text" name="location" value="{{ old('location', $p?->location) }}" placeholder="Surabaya, Jawa Timur" style="width:100%;border:1.5px solid #CBD5E1;border-radius:8px;padding:.65rem .85rem;font-size:.88rem;">
      </div>
      <div>
        <label style="display:block;font-size:.8rem;font-weight:700;color:#334155;margin-bottom:.35rem;">Periode Pekerjaan</label>
        <input type="text" name="period" value="{{ old('period', $p?->period) }}" placeholder="03 Jun 2026 sampai 07 Jun 2026" style="width:100%;border:1.5px solid #CBD5E1;border-radius:8px;padding:.65rem .85rem;font-size:.88rem;">
      </div>
    </div>

    <div>
      <label style="display:block;font-size:.8rem;font-weight:700;color:#334155;margin-bottom:.35rem;">Ringkasan Proyek</label>
      <textarea name="summary" rows="2" style="width:100%;border:1.5px solid #CBD5E1;border-radius:8px;padding:.65rem .85rem;font-size:.88rem;">{{ old('summary', $p?->summary) }}</textarea>
    </div>

    <div>
      <label style="display:block;font-size:.8rem;font-weight:700;color:#334155;margin-bottom:.35rem;">Deskripsi Lengkap</label>
      <textarea name="description" rows="4" style="width:100%;border:1.5px solid #CBD5E1;border-radius:8px;padding:.65rem .85rem;font-size:.88rem;">{{ old('description', $p?->description) }}</textarea>
    </div>

    <div>
      <label style="display:block;font-size:.8rem;font-weight:700;color:#334155;margin-bottom:.35rem;">Poin Ruang Lingkup / Highlights (1 poin per baris)</label>
      @php $hlText = old('highlights_text', is_array($p?->highlights) ? implode("\n", $p->highlights) : ''); @endphp
      <textarea name="highlights_text" rows="4" placeholder="Pemeliharaan peralatan sesuai jadwal dan spesifikasi pabrik" style="width:100%;border:1.5px solid #CBD5E1;border-radius:8px;padding:.65rem .85rem;font-size:.88rem;">{{ $hlText }}</textarea>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:1rem;">
      <div>
        <label style="display:block;font-size:.8rem;font-weight:700;color:#334155;margin-bottom:.35rem;">Gambar Proyek (Opsional, auto WebP 16:9)</label>
        @if($p?->image)<img src="{{ $p->image_url }}" style="width:160px;aspect-ratio:16/9;object-fit:cover;border-radius:6px;margin-bottom:.5rem;display:block;">@endif
        <input type="file" name="image" accept="image/*">
      </div>
      <div>
        <label style="display:block;font-size:.8rem;font-weight:700;color:#334155;margin-bottom:.35rem;">Urutan (Order)</label>
        <input type="number" name="order" value="{{ old('order', $p?->order ?? 0) }}" min="0" style="width:100%;border:1.5px solid #CBD5E1;border-radius:8px;padding:.65rem .85rem;font-size:.88rem;">
      </div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:1rem;padding-top:.5rem;border-top:1px solid #F1F5F9;">
      <div>
        <label style="display:block;font-size:.8rem;font-weight:700;color:#334155;margin-bottom:.35rem;">SEO Meta Title</label>
        <input type="text" name="meta_title" value="{{ old('meta_title', $p?->meta_title) }}" style="width:100%;border:1.5px solid #CBD5E1;border-radius:8px;padding:.6rem .85rem;font-size:.85rem;">
      </div>
      <div>
        <label style="display:block;font-size:.8rem;font-weight:700;color:#334155;margin-bottom:.35rem;">SEO Meta Keywords</label>
        <input type="text" name="meta_keywords" value="{{ old('meta_keywords', $p?->meta_keywords) }}" style="width:100%;border:1.5px solid #CBD5E1;border-radius:8px;padding:.6rem .85rem;font-size:.85rem;">
      </div>
    </div>
    <div>
      <label style="display:block;font-size:.8rem;font-weight:700;color:#334155;margin-bottom:.35rem;">SEO Meta Description</label>
      <textarea name="meta_desc" rows="2" style="width:100%;border:1.5px solid #CBD5E1;border-radius:8px;padding:.6rem .85rem;font-size:.85rem;">{{ old('meta_desc', $p?->meta_desc) }}</textarea>
    </div>

    <div style="display:flex;gap:1.5rem;flex-wrap:wrap;">
      <label style="display:flex;align-items:center;gap:.45rem;font-size:.86rem;font-weight:700;color:#334155;cursor:pointer;">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $p ? $p->is_active : true) ? 'checked' : '' }} style="width:17px;height:17px;">
        Aktif (Tampil di /projects)
      </label>
      <label style="display:flex;align-items:center;gap:.45rem;font-size:.86rem;font-weight:700;color:#334155;cursor:pointer;">
        <input type="hidden" name="is_featured" value="0">
        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $p?->is_featured) ? 'checked' : '' }} style="width:17px;height:17px;">
        Featured di Beranda
      </label>
    </div>

    <div style="display:flex;justify-content:flex-end;gap:.75rem;padding-top:.75rem;border-top:1px solid #F1F5F9;">
      <a href="{{ route('admin.projects.index') }}" style="background:#F1F5F9;color:#475569;padding:.7rem 1.25rem;border-radius:8px;text-decoration:none;font-weight:700;font-size:.88rem;">Batal</a>
      <button type="submit" style="background:#0F172A;color:#fff;border:none;padding:.7rem 1.5rem;border-radius:8px;font-weight:700;font-size:.88rem;cursor:pointer;">Simpan Proyek</button>
    </div>
  </form>
</div>
