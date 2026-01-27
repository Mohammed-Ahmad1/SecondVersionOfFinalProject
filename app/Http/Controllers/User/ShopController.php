<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Review;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShopController extends Controller
{
    // ===============================
    // SHOP LIST
    // ===============================
 public function index(Request $request)
{
    $query = Book::with(['author', 'category'])
        ->where('status', 'Active');

    // Category filter
    if ($request->filled('category')) {
        $query->where('category_id', $request->category);
    }

    // Search
    if ($request->filled('q')) {
        $search = trim($request->q);
        $query->where(function ($q) use ($search) {
            $q->where('title', 'LIKE', "%$search%")
              ->orWhere('isbn', 'LIKE', "%$search%");
        });
    }

    // ✅ SHOW 8 BOOKS PER PAGE
    $books = $query->paginate(8);
    $categories = Category::all();

    // ✅ Add wishlist status for authenticated users
    if (Auth::check()) {
        $wishlistBookIds = Wishlist::where('user_id', Auth::id())
            ->pluck('book_id')
            ->toArray();
        
        $books->getCollection()->each(function ($book) use ($wishlistBookIds) {
            $book->wishlistedByUser = in_array($book->id, $wishlistBookIds);
        });
    }

    return view('user.shop', compact('books', 'categories'));
}
    // ===============================
    // BOOK DETAILS
    // ===============================
    public function show(Book $book)
    {
        if ($book->status !== 'Active') {
            abort(404);
        }

        $approvedReviews = $book->reviews()
            ->where('is_approved', true)
            ->latest()
            ->get();

        $relatedBooks = Book::where('category_id', $book->category_id)
            ->where('id', '!=', $book->id)
            ->where('status', 'Active')
            ->take(4)
            ->get();

        return view('user.shop-details', compact(
            'book',
            'relatedBooks',
            'approvedReviews'
        ));
    }

    // ===============================
    // REVIEWS
    // ===============================
    public function storeReview(Request $request, Book $book)
    {
        $request->validate([
            'customer_name'  => 'required|string|max:100',
            'customer_email' => 'required|email',
            'rating'         => 'required|integer|min:1|max:5',
            'comment'        => 'required|string|max:1000'
        ]);

        Review::create([
            'book_id' => $book->id,
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'is_approved' => false
        ]);

        return back()->with('success', 'Review submitted for approval.');
    }

    // ===============================
    // CART
    // ===============================
  



public function cart()
{
    $cart = Cart::where('user_id', Auth::id())
        ->with('items.book')
        ->first();

    $total = 0;

    if ($cart) {
        foreach ($cart->items as $item) {
            if ($item->book) {
                // Calculate item price with book discount
                $itemPrice = $item->book->discount_amount > 0 
                    ? ($item->book->discount_type === 'percentage' 
                        ? $item->book->price - ($item->book->price * $item->book->discount_amount / 100)
                        : $item->book->price - $item->book->discount_amount)
                    : $item->book->price;
                $total += $itemPrice * $item->quantity;
            }
        }
    }

    // Calculate final total with coupon discount
    $finalTotal = $total;
    $couponDiscount = session('coupon_discount', 0);

    // Apply coupon discount if valid
    if ($couponDiscount > 0 && $couponDiscount <= $total) {
        $finalTotal = $total - $couponDiscount;
    }

    return view('user.shop-cart', compact('cart', 'total', 'finalTotal'));
}

/**
 * Apply coupon to cart
 */
public function applyCoupon(Request $request)
{
    $request->validate([
        'coupon_code' => 'required|string|exists:coupons,code'
    ]);

    $couponCode = strtoupper(trim($request->coupon_code));
    $coupon = Coupon::where('code', $couponCode)->first();

    if (!$coupon) {
        return back()->with('error', 'Invalid coupon code.');
    }

    // Calculate cart total
    $cart = Cart::where('user_id', Auth::id())->with('items.book')->first();
    $cartTotal = 0;

    if ($cart) {
        foreach ($cart->items as $item) {
            if ($item->book) {
                $itemPrice = $item->book->discount_amount > 0 
                    ? ($item->book->discount_type === 'percentage' 
                        ? $item->book->price - ($item->book->price * $item->book->discount_amount / 100)
                        : $item->book->price - $item->book->discount_amount)
                    : $item->book->price;
                $cartTotal += $itemPrice * $item->quantity;
            }
        }
    }

    // Validate coupon
    if (!$coupon->isValid($cartTotal)) {
        if (!$coupon->is_active) {
            return back()->with('error', 'This coupon is inactive.');
        }
        if ($coupon->expires_at && $coupon->expires_at->isPast()) {
            return back()->with('error', 'This coupon has expired.');
        }
        if ($coupon->usage_limit && $coupon->used_count >= $coupon->usage_limit) {
            return back()->with('error', 'This coupon has reached its usage limit.');
        }
        if ($coupon->min_order_amount && $cartTotal < $coupon->min_order_amount) {
            return back()->with('error', 'Minimum order amount of $' . number_format($coupon->min_order_amount, 2) . ' required.');
        }
        return back()->with('error', 'This coupon is not valid.');
    }

    // Calculate discount
    $discount = $coupon->calculateDiscount($cartTotal);

    // Store in session
    session(['applied_coupon' => [
        'code' => $coupon->code,
        'discount_type' => $coupon->discount_type,
        'discount_value' => $coupon->discount_value,
        'id' => $coupon->id
    ]]);
    session(['coupon_discount' => $discount]);

    return back()->with('success', 'Coupon applied successfully! You saved $' . number_format($discount, 2));
}

/**
 * Remove applied coupon
 */
public function removeCoupon()
{
    session()->forget(['applied_coupon', 'coupon_discount']);
    return back()->with('success', 'Coupon removed successfully.');
}





    public function addToCart(Book $book)
    {
        if ($book->status !== 'Active') {
            abort(404);
        }

        $cart = Cart::firstOrCreate([
            'user_id' => Auth::id()
        ]);

        $item = CartItem::where('cart_id', $cart->id)
            ->where('book_id', $book->id)
            ->first();

        if ($item) {
            $item->increment('quantity');
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'book_id' => $book->id,
                'quantity' => 1
            ]);
        }

        return redirect()->route('user.shop-cart')
            ->with('success', 'Book added to cart.');
    }

    public function updateCart(Request $request)
    {
        foreach ($request->qty as $itemId => $qty) {
            CartItem::where('id', $itemId)
                ->update(['quantity' => max(1, (int)$qty)]);
        }

        return back()->with('success', 'Cart updated.');
    }

    public function removeFromCart($id)
    {
        CartItem::where('id', $id)->delete();
        return back()->with('success', 'Item removed.');
    }

    // ===============================
    // WISHLIST
    // ===============================
    public function wishlist()
    {
        $items = Wishlist::where('user_id', Auth::id())
            ->with('book')
            ->get();

        return view('user.wishlist', compact('items'));
    }

    public function addToWishlist(Book $book)
    {
        Wishlist::firstOrCreate([
            'user_id' => Auth::id(),
            'book_id' => $book->id
        ]);

        return back()->with('success', 'Added to wishlist.');
    }

    public function removeFromWishlist($id)
    {
        Wishlist::where('id', $id)->delete();
        return back()->with('success', 'Removed from wishlist.');
    }
    
}
