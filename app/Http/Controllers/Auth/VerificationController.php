<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class VerificationController extends Controller
{
    /**
     * Show the seller verification form
     */
    public function show()
    {
        if (!Auth::check() || !Auth::user()->isSeller()) {
            return redirect()->route('home');
        }

        return view('livewire.auth.seller-verification');
    }

    /**
     * Handle seller verification file uploads
     */
    public function store(Request $request)
    {
        if (!Auth::check() || !Auth::user()->isSeller()) {
            return redirect()->route('home');
        }

        $validated = $request->validate([
            'food_safety_certificate' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'], // 5MB
            'has_halal' => ['nullable', 'boolean'],
            'halal_certificate' => ['required_if:has_halal,1', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'other_certificates' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        $user = Auth::user();
        $penjual = $user->penjual;

        if (!$penjual) {
            return redirect()->route('home')->with('error', 'Seller profile not found');
        }

        // Create directory for this user's certificates
        $userFolder = 'certificates/' . $user->id;

        // Upload Food Safety Certificate
        if ($request->hasFile('food_safety_certificate')) {
            // Delete old file if exists
            if ($penjual->food_safety_certificate && Storage::exists('public/' . $penjual->food_safety_certificate)) {
                Storage::delete('public/' . $penjual->food_safety_certificate);
            }

            $foodSafetyCert = $request->file('food_safety_certificate');
            $foodSafetyPath = $foodSafetyCert->store($userFolder, 'public');
            $penjual->food_safety_certificate = $foodSafetyPath;
        }

        // Handle Halal Certification
        $penjual->has_halal = $request->has('has_halal') && $request->has_halal == '1';

        // Upload Halal Certificate only if has_halal is checked
        if ($penjual->has_halal && $request->hasFile('halal_certificate')) {
            // Delete old file if exists
            if ($penjual->halal_certificate && Storage::exists('public/' . $penjual->halal_certificate)) {
                Storage::delete('public/' . $penjual->halal_certificate);
            }

            $halalCert = $request->file('halal_certificate');
            $halalPath = $halalCert->store($userFolder, 'public');
            $penjual->halal_certificate = $halalPath;
        } elseif (!$penjual->has_halal) {
            // Clear halal certificate if they unchecked has_halal
            if ($penjual->halal_certificate && Storage::exists('public/' . $penjual->halal_certificate)) {
                Storage::delete('public/' . $penjual->halal_certificate);
            }
            $penjual->halal_certificate = null;
        }

        // Upload Other Certificates (Optional)
        if ($request->hasFile('other_certificates')) {
            // Delete old file if exists
            if ($penjual->other_certificates && Storage::exists('public/' . $penjual->other_certificates)) {
                Storage::delete('public/' . $penjual->other_certificates);
            }

            $otherCert = $request->file('other_certificates');
            $otherPath = $otherCert->store($userFolder, 'public');
            $penjual->other_certificates = $otherPath;
        }

        // Update verification status to pending (waiting for admin review)
        $penjual->verification_status = 'pending';
        $penjual->save();

        return redirect()->route('seller.overview')->with('success', 'Certificates uploaded successfully! Your account is pending verification.');
    }
}
