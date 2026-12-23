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
        } else {
            $authorizedUsers = collect([$currentUser]);
        }

        return view('admin.mcp.index', [
            'currentUser' => $currentUser,
            'superadmins' => $authorizedUsers,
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
}
