<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Otorisasi Koneksi AI (MCP) — PT. Mardika Sarana Engineering</title>
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    background: #0F172A;
    color: #0F172A;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 1.25rem;
  }
  .card {
    background: #FFFFFF;
    width: 100%;
    max-width: 460px;
    border-radius: 18px;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.45);
    overflow: hidden;
  }
  .head {
    background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%);
    color: #FFFFFF;
    padding: 1.5rem;
    border-bottom: 3px solid #D32F2F;
  }
  .badge {
    display: inline-block;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    background: rgba(211, 47, 47, 0.22);
    color: #FCA5A5;
    border: 1px solid rgba(248, 113, 113, 0.35);
    padding: 0.25rem 0.65rem;
    border-radius: 999px;
    margin-bottom: 0.75rem;
  }
  .head h1 { font-size: 1.2rem; font-weight: 800; margin-bottom: 0.25rem; }
  .head p { font-size: 0.82rem; color: #CBD5E1; line-height: 1.45; }
  .body { padding: 1.5rem; }
  .info-box {
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 0.9rem 1rem;
    margin-bottom: 1.1rem;
    font-size: 0.82rem;
    color: #334155;
    line-height: 1.5;
  }
  .info-box strong { color: #0F172A; }
  .scope-list {
    display: flex;
    gap: 0.45rem;
    flex-wrap: wrap;
    margin-top: 0.5rem;
  }
  .scope-pill {
    font-size: 0.72rem;
    font-weight: 700;
    color: #1D4ED8;
    background: #EFF6FF;
    border: 1px solid #BFDBFE;
    padding: 0.2rem 0.55rem;
    border-radius: 6px;
  }
  .alert-err {
    background: #FEF2F2;
    border: 1px solid #FECACA;
    color: #991B1B;
    border-radius: 10px;
    padding: 0.85rem 1rem;
    font-size: 0.82rem;
    font-weight: 600;
    margin-bottom: 1rem;
    line-height: 1.45;
  }
  .field { margin-bottom: 0.95rem; }
  .field label {
    display: block;
    font-size: 0.78rem;
    font-weight: 700;
    color: #334155;
    margin-bottom: 0.35rem;
  }
  .field input {
    width: 100%;
    border: 1.5px solid #CBD5E1;
    border-radius: 10px;
    padding: 0.7rem 0.9rem;
    font-size: 0.9rem;
    outline: none;
  }
  .field input:focus { border-color: #2563EB; box-shadow: 0 0 0 3px rgba(37,99,235,0.12); }
  .btn-row { display: flex; gap: 0.65rem; margin-top: 1.15rem; }
  .btn {
    flex: 1;
    padding: 0.78rem 1rem;
    border-radius: 10px;
    font-size: 0.88rem;
    font-weight: 700;
    cursor: pointer;
    border: none;
  }
  .btn-primary { background: #0F172A; color: #FFFFFF; }
  .btn-primary:hover { background: #1E293B; }
  .btn-cancel { background: #F1F5F9; color: #475569; }
  .btn-cancel:hover { background: #E2E8F0; }
  .session-box {
    background: #ECFDF5;
    border: 1px solid #A7F3D0;
    border-radius: 12px;
    padding: 1rem;
    margin-bottom: 1rem;
    font-size: 0.84rem;
    color: #065F46;
  }
  .foot-note {
    margin-top: 1rem;
    font-size: 0.74rem;
    color: #64748B;
    text-align: center;
    line-height: 1.45;
  }
</style>
</head>
<body>
<div class="card">
  <div class="head">
    <span class="badge">OAuth 2.1 • MCP Authorization</span>
    <h1>Hubungkan AI ke CMS Website</h1>
    <p><strong>{{ $clientName }}</strong> meminta akses untuk membaca dan mengelola konten <strong>jasamaintenancetrafo.com</strong>.</p>
  </div>

  <div class="body">
    @if($fatalError)
      <div class="alert-err">{{ $fatalError }}</div>
      <div class="foot-note">Silakan tutup jendela ini dan ulangi koneksi dari aplikasi AI Anda.</div>
    @else
      <div class="info-box">
        <div><strong>Aplikasi:</strong> {{ $clientName }}</div>
        @if($redirectHost)
          <div><strong>Redirect Tujuan:</strong> {{ $redirectHost }}</div>
        @endif
        <div class="scope-list">
          <span class="scope-pill">Baca &amp; Kelola Artikel</span>
          <span class="scope-pill">Produk &amp; Kategori</span>
          <span class="scope-pill">Equipment, Galeri, Klien, Leads, Settings</span>
        </div>
      </div>

      @if(session('oauth_error'))
        <div class="alert-err">{{ session('oauth_error') }}</div>
      @endif

      @if($loggedInAdmin)
        <form method="POST" action="{{ url('/mcp/oauth/authorize') }}">
          @csrf
          @foreach($oauthParams as $k => $v)
            @if(!is_null($v) && $v !== '')
              <input type="hidden" name="{{ $k }}" value="{{ $v }}">
            @endif
          @endforeach
          <input type="hidden" name="use_current_session" value="1">
          <div class="session-box">
            Anda sedang login sebagai <strong>{{ $loggedInAdmin->name }}</strong> ({{ $loggedInAdmin->email }}) • Role: <strong>{{ strtoupper($loggedInAdmin->role) }}</strong>.
          </div>
          <div class="btn-row">
            <button type="submit" name="action" value="deny" class="btn btn-cancel">Tolak</button>
            <button type="submit" name="action" value="approve" class="btn btn-primary">Izinkan Koneksi AI</button>
          </div>
        </form>
        <hr style="border:none;border-top:1px solid #E2E8F0;margin:1.2rem 0;">
        <div style="font-size:0.78rem;font-weight:700;color:#475569;margin-bottom:0.65rem;">Atau login dengan akun Super Admin / MCP lain:</div>
      @endif

      <form method="POST" action="{{ url('/mcp/oauth/authorize') }}">
        @csrf
        @foreach($oauthParams as $k => $v)
          @if(!is_null($v) && $v !== '')
            <input type="hidden" name="{{ $k }}" value="{{ $v }}">
          @endif
        @endforeach
        <div class="field">
          <label>Email Akun Admin / Superadmin</label>
          <input type="email" name="email" value="{{ old('email') }}" placeholder="admin@jasamaintenancetrafo.com" required>
        </div>
        <div class="field">
          <label>Password</label>
          <input type="password" name="password" placeholder="Masukkan password Anda" required>
        </div>
        <div class="btn-row">
          @if(!$loggedInAdmin)
            <button type="submit" name="action" value="deny" formnovalidate class="btn btn-cancel">Batal</button>
          @endif
          <button type="submit" name="action" value="approve" class="btn btn-primary">Login &amp; Izinkan</button>
        </div>
      </form>

      <div class="foot-note">
        Hanya <strong>Super Admin</strong> atau akun <strong>Admin</strong> yang diceklis izin <strong>MCP Server</strong> di Peran &amp; User yang dapat memberikan otorisasi.
      </div>
    @endif
  </div>
</div>
</body>
</html>
