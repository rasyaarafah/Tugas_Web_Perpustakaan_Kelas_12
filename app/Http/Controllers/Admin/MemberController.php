<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $members = User::where('role', 'anggota')
            ->withCount([
                'loans',
                'loans as active_loans_count' => fn ($q) => $q->where('status_peminjaman', 'dipinjam'),
            ])
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$s}%")
                ->orWhere('email', 'like', "%{$s}%")))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.members.index', compact('members'));
    }

    public function toggle(User $user)
    {
        abort_if($user->isAdmin(), 403);

        $user->update(['is_active' => !$user->is_active]);

        return back()->with('success', 'Status anggota diperbarui.');
    }
}