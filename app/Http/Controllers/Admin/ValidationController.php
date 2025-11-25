<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penjual;
use App\Models\User;
use Illuminate\Http\Request;

class ValidationController extends Controller
{
    /**
     * Display a listing of pending seller validations
     */
    public function index(Request $request)
    {
        $status = $request->get('status', 'pending');

        $query = Penjual::with('user')
            ->where('verification_status', $status);

        // Search functionality
        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_usaha', 'like', "%{$search}%")
                  ->orWhere('nib', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $sellers = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.validation.index', compact('sellers', 'status'));
    }

    /**
     * Show detailed view of a seller for validation
     */
    public function show($id)
    {
        $penjual = Penjual::with('user')->findOrFail($id);

        return view('admin.validation.show', compact('penjual'));
    }

    /**
     * Approve a seller
     */
    public function approve($id)
    {
        $penjual = Penjual::with('user')->findOrFail($id);

        $penjual->verification_status = 'approved';
        $penjual->verification_notes = null; // Clear any previous rejection notes
        $penjual->save();

        // Activate the user account
        $user = $penjual->user;
        if ($user) {
            $user->status_akun = User::STATUS_ACTIVE;
            $user->save();
        }

        return redirect()->route('admin.validation.index')
            ->with('success', "Seller '{$penjual->nama_usaha}' has been approved successfully.");
    }

    /**
     * Reject a seller
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'rejection_notes' => ['required', 'string', 'max:1000'],
        ]);

        $penjual = Penjual::with('user')->findOrFail($id);

        $penjual->verification_status = 'rejected';
        $penjual->verification_notes = $request->rejection_notes;
        $penjual->save();

        // Suspend the user account so they can't login
        $user = $penjual->user;
        if ($user) {
            $user->status_akun = User::STATUS_SUSPENDED;
            $user->save();
        }

        return redirect()->route('admin.validation.index')
            ->with('success', "Seller '{$penjual->nama_usaha}' has been rejected.");
    }
}
