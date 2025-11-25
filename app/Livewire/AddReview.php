<?php

namespace App\Livewire;

use App\Models\Review;
use App\Models\Pembeli;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class AddReview extends Component
{
    use WithFileUploads;

    public $productId;
    public $rating = 5;
    public $deskripsi = '';
    public $photos = [];
    public $uploadedPhotos = [];

    protected $rules = [
        'rating' => 'required|numeric|min:1|max:5',
        'deskripsi' => 'required|min:10|max:1000',
        'photos.*' => 'nullable|image|max:2048', // 2MB max per image
    ];

    protected $messages = [
        'rating.required' => 'Silakan pilih rating.',
        'rating.min' => 'Rating minimal 1 bintang.',
        'rating.max' => 'Rating maksimal 5 bintang.',
        'deskripsi.required' => 'Deskripsi review harus diisi.',
        'deskripsi.min' => 'Deskripsi minimal 10 karakter.',
        'deskripsi.max' => 'Deskripsi maksimal 1000 karakter.',
        'photos.*.image' => 'File harus berupa gambar.',
        'photos.*.max' => 'Ukuran gambar maksimal 2MB.',
    ];

    public function mount($productId)
    {
        $this->productId = $productId;
    }

    public function updatedPhotos()
    {
        $this->validate([
            'photos.*' => 'nullable|image|max:2048',
        ]);
    }

    public function removePhoto($index)
    {
        array_splice($this->photos, $index, 1);
    }

    public function submitReview()
    {
        // Check if user is logged in
        if (!Auth::check()) {
            session()->flash('error', 'Anda harus login untuk memberikan review.');
            return redirect()->route('login');
        }

        // Get pembeli record for current user
        $pembeli = Pembeli::where('id_akun', Auth::id())->first();

        if (!$pembeli) {
            session()->flash('error', 'Profil pembeli tidak ditemukan.');
            return;
        }

        // Check if user already reviewed this product
        $existingReview = Review::where('id_pembeli', $pembeli->id_pembeli)
            ->where('id_produk', $this->productId)
            ->first();

        if ($existingReview) {
            session()->flash('error', 'Anda sudah memberikan review untuk produk ini.');
            return;
        }

        $this->validate();

        // Upload photos
        $photoPaths = [];
        if ($this->photos) {
            foreach ($this->photos as $photo) {
                $path = $photo->store('reviews', 'public');
                $photoPaths[] = $path;
            }
        }

        // Create review
        Review::create([
            'id_pembeli' => $pembeli->id_pembeli,
            'id_produk' => $this->productId,
            'rating' => $this->rating,
            'deskripsi' => $this->deskripsi,
            'foto_review' => $photoPaths,
        ]);

        // Reset form
        $this->reset(['rating', 'deskripsi', 'photos']);
        $this->rating = 5;

        session()->flash('success', 'Review berhasil ditambahkan!');

        // Emit event to refresh reviews list
        $this->dispatch('reviewAdded');
    }

    public function render()
    {
        return view('livewire.add-review');
    }
}
