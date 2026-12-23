<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminMcpController extends Controller
{
    /**
     * Strictly enforce Super Admin role on all MCP management actions.
     */
    private function ensureSuperAdmin(): User
    {
        $user = User::find(session('admin_id'));
        if (!$user || !$user->isSuperAdmin()) {
            abort(404);
        }
        return $user;
    }

    public function index()
    {
        $currentUser = $this->ensureSuperAdmin();
        $superadmins = User::whereRaw("LOWER(role) = 'superadmin'")
            ->orderBy('id', 'asc')
            ->get();

        return view('admin.mcp.index', compact('currentUser', 'superadmins'));
    }

    public function generateToken(Request $request, User $user)
    {
        $this->ensureSuperAdmin();

        if (!$user->isSuperAdmin()) {
            return back()->with('error', 'Token MCP hanya dapat dibuat untuk user aktif dengan role Superadmin.');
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
        $this->ensureSuperAdmin();

        DB::table('users')->where('id', $user->id)->update([
            'mcp_token_hash'       => null,
            'mcp_token_created_at' => null,
        ]);

        return redirect()->route('admin.mcp.index')->with('success', "Token MCP untuk {$user->name} berhasil dicabut.");
    }
}
