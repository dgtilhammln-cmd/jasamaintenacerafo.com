<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminMcpController extends Controller
{
    /**
     * Enforce MCP role access (Super Admin or Admin with 'mcp' permission checked).
     */
    private function ensureMcpAccess(): User
    {
        $user = User::find(session('admin_id'));
        if (!$user || !$user->canAccessMcp()) {
            abort(404);
        }
        return $user;
    }

    public function index()
    {
        $currentUser = $this->ensureMcpAccess();

        if ($currentUser->isSuperAdmin()) {
            $authorizedUsers = User::orderBy('id', 'asc')
                ->get()
                ->filter(fn (User $u) => $u->canAccessMcp())
                ->values();
            $oauthConnections = DB::table('mcp_oauth_tokens')
                ->join('users', 'users.id', '=', 'mcp_oauth_tokens.user_id')
                ->whereNull('mcp_oauth_tokens.revoked_at')
                ->select('mcp_oauth_tokens.*', 'users.name as user_name', 'users.email as user_email')
                ->orderByDesc('mcp_oauth_tokens.id')
                ->get();
        } else {
            $authorizedUsers = collect([$currentUser]);
            $oauthConnections = DB::table('mcp_oauth_tokens')
                ->join('users', 'users.id', '=', 'mcp_oauth_tokens.user_id')
                ->where('mcp_oauth_tokens.user_id', $currentUser->id)
                ->whereNull('mcp_oauth_tokens.revoked_at')
                ->select('mcp_oauth_tokens.*', 'users.name as user_name', 'users.email as user_email')
                ->orderByDesc('mcp_oauth_tokens.id')
                ->get();
        }

        return view('admin.mcp.index', [
            'currentUser'      => $currentUser,
            'superadmins'      => $authorizedUsers,
            'oauthConnections' => $oauthConnections,
        ]);
    }

    public function generateToken(Request $request, User $user)
    {
        $currentUser = $this->ensureMcpAccess();

        if (!$currentUser->isSuperAdmin() && $currentUser->id !== $user->id) {
            abort(403);
        }

        if (!$user->canAccessMcp()) {
            return back()->with('error', 'Token MCP hanya dapat dibuat untuk Super Admin atau user yang diceklis hak akses MCP di menu Peran & User.');
        }

        $plainToken = 'mse_mcp_' . bin2hex(random_bytes(24));

        DB::table('users')->where('id', $user->id)->update([
            'mcp_token_hash'       => hash('sha256', $plainToken),
            'mcp_token_created_at' => now(),
        ]);

        return redirect()->route('admin.mcp.index')->with([
            'success'             => "Token MCP baru untuk {$user->name} ({$user->email}) berhasil dibuat.",
            'generated_token'     => $plainToken,
            'generated_for_email' => $user->email,
        ]);
    }

    public function revokeToken(Request $request, User $user)
    {
        $currentUser = $this->ensureMcpAccess();

        if (!$currentUser->isSuperAdmin() && $currentUser->id !== $user->id) {
            abort(403);
        }

        DB::table('users')->where('id', $user->id)->update([
            'mcp_token_hash'       => null,
            'mcp_token_created_at' => null,
        ]);

        return redirect()->route('admin.mcp.index')->with('success', "Token MCP untuk {$user->name} berhasil dicabut.");
    }

    public function revokeOAuthToken(Request $request, int $tokenId)
    {
        $currentUser = $this->ensureMcpAccess();

        $row = DB::table('mcp_oauth_tokens')->where('id', $tokenId)->first();
        if (!$row) {
            return back()->with('error', 'Sesi OAuth AI tidak ditemukan.');
        }

        if (!$currentUser->isSuperAdmin() && (int) $row->user_id !== $currentUser->id) {
            abort(403);
        }

        DB::table('mcp_oauth_tokens')->where('id', $tokenId)->update([
            'revoked_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.mcp.index')->with('success', "Koneksi OAuth AI ({$row->client_name}) berhasil diputuskan.");
    }
}
