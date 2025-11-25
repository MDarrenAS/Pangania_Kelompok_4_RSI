# Product Card Component

## Features

### Flexible Product Cards
- **Responsive Grid**: Automatically adapts from 1 column (mobile) to 4 columns (desktop)
- **Hover Effects**: 
  - Dark gradient overlay slides up from bottom
  - Image scales up smoothly
  - Price fades out, "Add to Cart" button fades in
- **Ratings Display**: Shows star ratings with half-star support
- **Favorite Button**: Heart icon in top-right corner
- **Seller Info**: Displays seller name and avatar

### Product Detail Page
- Full product information
- Large product image
- Seller information card
- Rating and reviews section (placeholder)
- Quantity selector
- Add to cart & wishlist buttons
- Stock and category information
- Breadcrumb navigation

## Usage

### In Blade Templates

```blade
<!-- Single Product Card -->
<x-product-card :product="$product" />

<!-- Grid of Products -->
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
    @foreach($products as $product)
        <x-product-card :product="$product" />
    @endforeach
</div>
```

### Routes

- `/products` - Product catalogue page
- `/product/{id}` - Individual product detail page

## Grid Breakpoints

- **Mobile (< 640px)**: 1 column
- **Small (640px - 768px)**: 2 columns  
- **Medium (768px - 1024px)**: 3 columns
- **Large (1024px+)**: 4 columns

You can customize the grid by changing the Tailwind classes:
- `grid-cols-1` - Mobile
- `sm:grid-cols-2` - Small screens
- `md:grid-cols-3` - Medium screens
- `lg:grid-cols-4` - Large screens
- `xl:grid-cols-5` - Extra large (optional)

## Customization

### Change Grid Layout
```blade
<!-- 2 columns on mobile, 6 on desktop -->
<div class="grid grid-cols-2 lg:grid-cols-6 gap-4">

<!-- Equal width cards that wrap -->
<div class="flex flex-wrap gap-6">
    <div class="w-full sm:w-[calc(50%-12px)] lg:w-[calc(33.333%-16px)]">
```

### Adjust Card Aspect Ratio
In `product-card.blade.php`, change `aspect-[4/3]` to:
- `aspect-square` - 1:1 ratio
- `aspect-[3/4]` - Portrait 
- `aspect-[16/9]` - Wide

## JavaScript Functions

- `toggleFavorite(productId)` - Handle favorite/wishlist
- `addToCart(productId)` - Add product to cart
- `incrementQty()` - Increase quantity
- `decrementQty()` - Decrease quantity

Implement these functions as needed for your cart system.
