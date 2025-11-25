<?php

namespace App\Livewire;

use App\Models\Review;
use Livewire\Component;
use Livewire\WithPagination;

class ProductReviews extends Component
{
    use WithPagination;

    public $productId;
    public $selectedRating = null;
    public $filterType = 'all'; // all, photo, video

    protected $listeners = ['reviewAdded' => '$refresh'];

    public function mount($productId)
    {
        $this->productId = $productId;
    }

    public function filterByRating($rating)
    {
        $this->selectedRating = $rating;
        $this->resetPage();
    }

    public function filterByType($type)
    {
        $this->filterType = $type;
        $this->resetPage();
    }

    public function clearFilters()
    {
        $this->selectedRating = null;
        $this->filterType = 'all';
        $this->resetPage();
    }

    public function render()
    {
        $query = Review::with('pembeli.akun')
            ->where('id_produk', $this->productId)
            ->orderBy('created_at', 'desc');

        if ($this->selectedRating) {
            $query->where('rating', $this->selectedRating);
        }

        if ($this->filterType === 'photo') {
            $query->whereNotNull('foto_review')
                  ->where('foto_review', '!=', '[]');
        }

        $reviews = $query->paginate(5);

        $averageRating = Review::where('id_produk', $this->productId)->avg('rating');
        $totalReviews = Review::where('id_produk', $this->productId)->count();

        // Get rating counts
        $ratingCounts = [];
        for ($i = 1; $i <= 5; $i++) {
            $ratingCounts[$i] = Review::where('id_produk', $this->productId)
                ->where('rating', $i)
                ->count();
        }

        return view('livewire.product-reviews', [
            'reviews' => $reviews,
            'averageRating' => $averageRating ?? 0,
            'totalReviews' => $totalReviews,
            'ratingCounts' => $ratingCounts,
        ]);
    }
}
