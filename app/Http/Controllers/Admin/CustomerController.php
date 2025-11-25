<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Pembeli;
use App\Models\Penjual;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with(['pembeli', 'penjual'])
            ->whereIn('role', ['buyer', 'seller']);

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        // Filter by role
        if ($request->has('role') && $request->role != '') {
            $query->where('role', $request->role);
        }

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status_akun', $request->status);
        }

        // Sort functionality
        $sortBy = $request->get('sort', 'latest');
        switch ($sortBy) {
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            case 'email_asc':
                $query->orderBy('email', 'asc');
                break;
            case 'email_desc':
                $query->orderBy('email', 'desc');
                break;
            default:
                $query->latest();
        }

        $customers = $query->paginate(10)->withQueryString();

        return view('admin.customers', compact('customers'));
    }

    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);

        // Toggle between active and suspended
        $user->status_akun = $user->status_akun === User::STATUS_ACTIVE ? User::STATUS_SUSPENDED : User::STATUS_ACTIVE;
        $user->save();

        $status = $user->status_akun === User::STATUS_ACTIVE ? 'activated' : 'suspended';
        return redirect()->route('admin.customers')->with('success', "User has been {$status} successfully!");
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Prevent deleting admin users
        if ($user->isAdmin()) {
            return redirect()->route('admin.customers')->with('error', 'Cannot delete admin users!');
        }

        $userName = $user->name;
        $user->delete();

        return redirect()->route('admin.customers')->with('success', "User '{$userName}' has been deleted successfully!");
    }
}
