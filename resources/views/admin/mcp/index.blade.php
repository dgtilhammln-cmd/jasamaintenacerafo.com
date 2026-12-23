@extends('layouts.admin')
@section('title', 'MCP Server (Super Admin Only)')
@section('page-title', 'MCP Server Access')
@section('content')
<div style="max-width:1100px;margin:0 auto;display:flex;flex-direction:column;gap:1.5rem;font-family:'Montserrat',sans-serif;">

    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;">
        <div>
            <h1 style="font-size:1.5rem;font-weight:800;color:#1E293B;margin:0 0 .25rem;letter-spacing:-.02em;">
                MCP Server & Super Admin Token
            </h1>
            <p style="font-size:.875rem;color:#64748B;margin:0;">
                Model Context Protocol endpoint untuk CRUD Artikel, Produk, Kategori, Equipment, Galeri, Testimoni, Klien, Leads &amp; Pengaturan.
            </p>
        </div>
        <span style="display:inline-flex;align-items:center;gap:0.4rem;font-size:0.75rem;font-weight:800;color:#059669;background:#ECFDF5;border:1px solid #A7F3D0;padding:0.45rem 0.9rem;border-radius:999px;">
            Super Admin / Role MCP Aktif
        </span>
    </div>

    @if(session('success'))
    <div style="background:#ECFDF5;border:1px solid #A7F3D0;color:#065F46;padding:1rem 1.25rem;border-radius:12px;font-size:0.875rem;font-weight:600;">
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div style="background:#FEF2F2;border:1px solid #FCA5A5;color:#991B1B;padding:1rem 1.25rem;border-radius:12px;font-size:0.875rem;font-weight:600;">
        {{ session('error') }}
    </div>
    @endif

    @if(session('generated_token'))
    <div style="background:#0F172A;color:#F8FAFC;padding:1.25rem 1.5rem;border-radius:14px;border:1px solid #334155;">
        <div style="font-size:0.85rem;font-weight:800;color:#34D399;margin-bottom:0.5rem;">
            Token Baru (Hanya Ditampilkan Sekali — Simpan Sekarang)
        </div>
        <div style="font-size:0.78rem;color:#CBD5E1;margin-bottom:0.75rem;">
            Akun Super Admin: <strong>{{ session('generated_for_email') }}</strong>
        </div>
        <div style="display:flex;gap:0.5rem;align-items:center;flex-wrap:wrap;">
            <code id="mcp-new-token" style="background:#1E293B;color:#FDE047;padding:0.65rem 0.9rem;border-radius:8px;font-size:0.82rem;word-break:break-all;flex:1;">{{ session('generated_token') }}</code>
            <button type="button" onclick="navigator.clipboard.writeText(document.getElementById('mcp-new-token').innerText)" style="background:#3B82F6;color:#FFF;border:none;border-radius:8px;padding:0.65rem 1rem;font-weight:700;cursor:pointer;font-size:0.8rem;">
                Salin Token
            </button>
        </div>
    </div>
    @endif

    {{-- Endpoint Info Card --}}
    <div style="background:#FFFFFF;border:1px solid #E2E8F0;border-radius:14px;padding:1.25rem 1.5rem;display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:1rem;">
        <div>
            <div style="font-size:0.72rem;font-weight:800;color:#64748B;text-transform:uppercase;margin-bottom:0.3rem;">MCP JSON-RPC Endpoint</div>
            <code style="font-size:0.82rem;color:#0F172A;background:#F1F5F9;padding:0.35rem 0.6rem;border-radius:6px;display:inline-block;">POST {{ url('/mcp') }}</code>
        </div>
        <div>
            <div style="font-size:0.72rem;font-weight:800;color:#64748B;text-transform:uppercase;margin-bottom:0.3rem;">Super Admin Login Endpoint</div>
            <code style="font-size:0.82rem;color:#0F172A;background:#F1F5F9;padding:0.35rem 0.6rem;border-radius:6px;display:inline-block;">POST {{ url('/mcp/auth') }}</code>
        </div>
        <div>
            <div style="font-size:0.72rem;font-weight:800;color:#64748B;text-transform:uppercase;margin-bottom:0.3rem;">Kebijakan Akses (OAuth 2.1 + Bearer)</div>
            <div style="font-size:0.82rem;color:#0F172A;font-weight:600;">Mendukung <strong>OAuth 2.1 + PKCE</strong> (Gemini, Claude Web, ChatGPT) &amp; Bearer Token. Hanya <code style="background:#ECFDF5;color:#065F46;padding:0.1rem 0.35rem;border-radius:4px;">Superadmin</code> atau user yang diceklis <strong>MCP Server</strong> di <a href="{{ route('admin.roles.index') }}" style="color:#2563EB;text-decoration:underline;">Peran &amp; User</a>.</div>
        </div>
    </div>

    {{-- Connected OAuth AI Apps --}}
    <div style="background:#FFFFFF;border:1px solid #E2E8F0;border-radius:14px;overflow:hidden;box-shadow:0 1px 3px rgba(0,0,0,0.04);">
        <div style="padding:1.15rem 1.5rem;border-bottom:1px solid #F1F5F9;display:flex;justify-content:space-between;align-items:center;">
            <div style="font-size:1rem;font-weight:800;color:#0F172A;">Aplikasi AI Terhubung via OAuth 2.1 ({{ $oauthConnections->count() }})</div>
            <div style="font-size:0.75rem;color:#64748B;">Gemini, Claude.ai, ChatGPT yang diotorisasi</div>
        </div>
        <div style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;font-size:0.84rem;">
                <thead>
                    <tr style="background:#F8FAFC;border-bottom:1px solid #E2E8F0;text-align:left;color:#475569;">
                        <th style="padding:0.8rem 1.25rem;">Aplikasi AI</th>
                        <th style="padding:0.8rem 1.25rem;">Akun Pemberi Izin</th>
                        <th style="padding:0.8rem 1.25rem;">Terakhir Dipakai</th>
                        <th style="padding:0.8rem 1.25rem;text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($oauthConnections as $conn)
                    <tr style="border-bottom:1px solid #F1F5F9;">
                        <td style="padding:0.9rem 1.25rem;font-weight:700;color:#0F172A;">{{ $conn->client_name ?: $conn->client_id }}</td>
                        <td style="padding:0.9rem 1.25rem;">{{ $conn->user_name }} <span style="color:#64748B;">({{ $conn->user_email }})</span></td>
                        <td style="padding:0.9rem 1.25rem;color:#475569;">{{ $conn->last_used_at ? \Carbon\Carbon::parse($conn->last_used_at)->format('d M Y H:i') : 'Belum dipakai' }}</td>
                        <td style="padding:0.9rem 1.25rem;text-align:right;">
                            <form method="POST" action="{{ route('admin.mcp.oauth.revoke', $conn->id) }}" style="display:inline-block;" onsubmit="return confirm('Putuskan koneksi AI ini?')">
                                @csrf
                                <button type="submit" style="background:#FEF2F2;color:#DC2626;border:1px solid #FECACA;border-radius:8px;padding:0.45rem 0.85rem;font-size:0.76rem;font-weight:700;cursor:pointer;">Putuskan</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="padding:1.1rem 1.25rem;color:#64748B;text-align:center;">Belum ada aplikasi AI yang terhubung lewat OAuth 2.1.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Authorized Users Tokens Table --}}
    <div style="background:#FFFFFF;border:1px solid #E2E8F0;border-radius:14px;overflow:hidden;box-shadow:0 1px 3px rgba(0,0,0,0.04);">
        <div style="padding:1.15rem 1.5rem;border-bottom:1px solid #F1F5F9;display:flex;justify-content:space-between;align-items:center;">
            <div style="font-size:1rem;font-weight:800;color:#0F172A;">Akun dengan Akses MCP ({{ $superadmins->count() }})</div>
            <div style="font-size:0.75rem;color:#64748B;">Superadmin &amp; Admin yang diceklis izin MCP</div>
        </div>
        <div style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;font-size:0.85rem;">
                <thead>
                    <tr style="background:#F8FAFC;border-bottom:1px solid #E2E8F0;text-align:left;color:#475569;">
                        <th style="padding:0.85rem 1.25rem;">Super Admin</th>
                        <th style="padding:0.85rem 1.25rem;">Status Token MCP</th>
                        <th style="padding:0.85rem 1.25rem;">Dibuat / Terakhir Dipakai</th>
                        <th style="padding:0.85rem 1.25rem;text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($superadmins as $u)
                    <tr style="border-bottom:1px solid #F1F5F9;">
                        <td style="padding:1rem 1.25rem;">
                            <div style="font-weight:700;color:#0F172A;">{{ $u->name }}</div>
                            <div style="font-size:0.75rem;color:#3B82F6;">{{ $u->email }}</div>
                        </td>
                        <td style="padding:1rem 1.25rem;">
                            @if(!$u->is_active)
                                <span style="font-size:0.72rem;font-weight:700;color:#EF4444;background:#FEF2F2;padding:0.25rem 0.6rem;border-radius:999px;">Akun Nonaktif</span>
                            @elseif($u->mcp_token_hash)
                                <span style="font-size:0.72rem;font-weight:700;color:#059669;background:#ECFDF5;padding:0.25rem 0.6rem;border-radius:999px;">Token Aktif (Terenkripsi SHA-256)</span>
                            @else
                                <span style="font-size:0.72rem;font-weight:700;color:#64748B;background:#F1F5F9;padding:0.25rem 0.6rem;border-radius:999px;">Belum Ada Token</span>
                            @endif
                        </td>
                        <td style="padding:1rem 1.25rem;font-size:0.78rem;color:#475569;">
                            <div>Dibuat: {{ $u->mcp_token_created_at ? $u->mcp_token_created_at->format('d M Y H:i') : '-' }}</div>
                            <div>Dipakai: {{ $u->mcp_token_last_used_at ? $u->mcp_token_last_used_at->format('d M Y H:i') : '-' }}</div>
                        </td>
                        <td style="padding:1rem 1.25rem;text-align:right;white-space:nowrap;">
                            @if($u->is_active)
                            <form method="POST" action="{{ route('admin.mcp.generate', $u) }}" style="display:inline-block;">
                                @csrf
                                <button type="submit" style="background:#0F172A;color:#FFF;border:none;border-radius:8px;padding:0.5rem 0.9rem;font-size:0.78rem;font-weight:700;cursor:pointer;">
                                    {{ $u->mcp_token_hash ? 'Regenerate Token' : 'Generate Token' }}
                                </button>
                            </form>
                            @if($u->mcp_token_hash)
                            <form method="POST" action="{{ route('admin.mcp.revoke', $u) }}" style="display:inline-block;margin-left:0.35rem;" onsubmit="return confirm('Cabut token MCP untuk {{ $u->name }}? Client yang memakai token lama akan langsung ditolak.')">
                                @csrf
                                <button type="submit" style="background:#FEF2F2;color:#DC2626;border:1px solid #FECACA;border-radius:8px;padding:0.5rem 0.9rem;font-size:0.78rem;font-weight:700;cursor:pointer;">
                                    Cabut Token
                                </button>
                            </form>
                            @endif
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Multi-AI Client Connection Guide --}}
    <div style="background:#FFFFFF;border:1px solid #E2E8F0;border-radius:14px;padding:1.25rem 1.5rem;">
        <div style="font-size:0.95rem;font-weight:800;color:#0F172A;margin-bottom:0.35rem;">Cara Menghubungkan ke Claude, ChatGPT, Gemini, Antigravity &amp; Cursor</div>
        <p style="font-size:0.78rem;color:#64748B;margin-bottom:0.9rem;">Server MCP menggunakan standar <strong>Streamable HTTP ({{ url('/mcp') }})</strong> + CORS + Bearer Auth sehingga kompatibel lintas model AI:</p>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:0.85rem;font-size:0.78rem;">
            <div style="background:#F8FAFC;padding:0.9rem;border-radius:10px;border:1px solid #E2E8F0;">
                <div style="font-weight:800;color:#0F172A;margin-bottom:0.35rem;">1. Claude (Web / Desktop / Code)</div>
                <div style="color:#475569;line-height:1.5;"><strong>Claude.ai Custom Connector:</strong> URL <code style="background:#E2E8F0;padding:0.1rem 0.3rem;border-radius:4px;">{{ url('/mcp') }}</code>, Header <code style="background:#E2E8F0;padding:0.1rem 0.3rem;border-radius:4px;">Authorization: Bearer &lt;TOKEN&gt;</code>.<br><strong>Claude Code CLI:</strong> <code style="background:#E2E8F0;padding:0.1rem 0.3rem;border-radius:4px;">claude mcp add --transport http mse {{ url('/mcp') }} --header "Authorization: Bearer &lt;TOKEN&gt;"</code></div>
            </div>
            <div style="background:#F8FAFC;padding:0.9rem;border-radius:10px;border:1px solid #E2E8F0;">
                <div style="font-weight:800;color:#0F172A;margin-bottom:0.35rem;">2. ChatGPT (Connectors / Developer Mode)</div>
                <div style="color:#475569;line-height:1.5;">Pilih <strong>Create Connector / MCP Server</strong>, masukkan URL <code style="background:#E2E8F0;padding:0.1rem 0.3rem;border-radius:4px;">{{ url('/mcp') }}</code>, Authentication: <strong>Bearer Token / Custom Header</strong> (<code style="background:#E2E8F0;padding:0.1rem 0.3rem;border-radius:4px;">Authorization: Bearer &lt;TOKEN&gt;</code>).</div>
            </div>
            <div style="background:#F8FAFC;padding:0.9rem;border-radius:10px;border:1px solid #E2E8F0;">
                <div style="font-weight:800;color:#0F172A;margin-bottom:0.35rem;">3. Gemini CLI / Antigravity / Cursor</div>
                <div style="color:#475569;line-height:1.5;">Gunakan <code style="background:#E2E8F0;padding:0.1rem 0.3rem;border-radius:4px;">httpUrl: "{{ url('/mcp') }}"</code> + header Bearer Token, atau gunakan stdio bridge <code style="background:#E2E8F0;padding:0.1rem 0.3rem;border-radius:4px;">scripts/mcp-bridge.mjs</code> dengan <code style="background:#E2E8F0;padding:0.1rem 0.3rem;border-radius:4px;">MCP_TOKEN</code> / <code style="background:#E2E8F0;padding:0.1rem 0.3rem;border-radius:4px;">MCP_EMAIL</code>+<code style="background:#E2E8F0;padding:0.1rem 0.3rem;border-radius:4px;">MCP_PASSWORD</code>.</div>
            </div>
        </div>
    </div>

    {{-- Supported Tools Overview --}}
    <div style="background:#FFFFFF;border:1px solid #E2E8F0;border-radius:14px;padding:1.25rem 1.5rem;">
        <div style="font-size:0.95rem;font-weight:800;color:#0F172A;margin-bottom:0.75rem;">Daftar Tools MCP Tersedia (CRUD Lengkap)</div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:0.75rem;font-size:0.8rem;color:#334155;">
            <div style="background:#F8FAFC;padding:0.75rem;border-radius:8px;border:1px solid #E2E8F0;"><strong>Artikel:</strong><br>articles_list, article_get, article_create, article_update, article_delete</div>
            <div style="background:#F8FAFC;padding:0.75rem;border-radius:8px;border:1px solid #E2E8F0;"><strong>Produk / Layanan:</strong><br>services_list, service_get, service_create, service_update, service_delete</div>
            <div style="background:#F8FAFC;padding:0.75rem;border-radius:8px;border:1px solid #E2E8F0;"><strong>Kategori:</strong><br>categories_list, category_get, category_create, category_update, category_delete</div>
            <div style="background:#F8FAFC;padding:0.75rem;border-radius:8px;border:1px solid #E2E8F0;"><strong>Equipment &amp; Galeri:</strong><br>equipment_*, gallery_*</div>
            <div style="background:#F8FAFC;padding:0.75rem;border-radius:8px;border:1px solid #E2E8F0;"><strong>Testimoni &amp; Klien:</strong><br>testimonial_*, client_*</div>
            <div style="background:#F8FAFC;padding:0.75rem;border-radius:8px;border:1px solid #E2E8F0;"><strong>Leads, Settings &amp; Auth:</strong><br>leads_list, lead_update, lead_delete, settings_get, settings_set, whoami</div>
        </div>
    </div>

</div>
@endsection
