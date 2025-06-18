<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Shop\Entities\Product;
use Modules\Shop\Repositories\Front\Interfaces\CartRepositoryInterface;
use App\Models\Wishlist;
use App\Models\WishlistItem;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    protected $cartRepository;

    public function __construct(CartRepositoryInterface $cartRepository)
    {
        parent::__construct();
        $this->cartRepository = $cartRepository;
    }

    public function index()
    {
        $user = Auth::user();
        $wishlist = null;
        if ($user) {
            $wishlist = Wishlist::with('items.product')->where('user_id', $user->id)->first();
        }
        $this->data['wishlist'] = $wishlist;
        return $this->loadTheme('wishlist.index', $this->data);
    }

    public function add(Request $request)
    {
        $productId = $request->input('product_id');
        $user = Auth::user();

        if (!$user) {
            return response()->json(['message' => 'User not authenticated'], 401);
        }

        $product = Product::find($productId);
        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        $wishlist = Wishlist::firstOrCreate(['user_id' => $user->id]);

        $existingItem = WishlistItem::where('wishlist_id', $wishlist->id)
                                    ->where('product_id', $productId)
                                    ->first();

        if ($existingItem) {
            return response()->json(['message' => 'Product already in wishlist'], 200);
        }

        WishlistItem::create([
            'wishlist_id' => $wishlist->id,
            'product_id' => $productId,
        ]);

        return response()->json(['message' => 'Product added to wishlist successfully'], 200);
    }

    public function remove(Request $request)
    {
        $wishlistItemId = $request->input('wishlist_item_id');
        $user = Auth::user();

        if (!$user) {
            return response()->json(['message' => 'User not authenticated'], 401);
        }

        $wishlistItem = WishlistItem::where('id', $wishlistItemId)
                                     ->whereHas('wishlist', function ($query) use ($user) {
                                         $query->where('user_id', $user->id);
                                     })->first();

        if (!$wishlistItem) {
            return response()->json(['message' => 'Wishlist item not found'], 404);
        }

        $wishlistItem->delete();

        return response()->json(['message' => 'Product removed from wishlist successfully'], 200);
    }

    public function moveToCart(Request $request)
    {
        $wishlistItemId = $request->input('wishlist_item_id');
        $user = Auth::user();

        if (!$user) {
            return response()->json(['message' => 'User not authenticated'], 401);
        }

        $wishlistItem = WishlistItem::where('id', $wishlistItemId)
                                     ->whereHas('wishlist', function ($query) use ($user) {
                                         $query->where('user_id', $user->id);
                                     })
                                     ->with('product')
                                     ->first();

        if (!$wishlistItem || !$wishlistItem->product) {
            return response()->json(['message' => 'Wishlist item or associated product not found'], 404);
        }

        $qty = 1;
        $itemAddedToCart = $this->cartRepository->addItem($wishlistItem->product, $qty);

        if (!$itemAddedToCart) {
            return response()->json(['message' => 'Failed to add product to cart'], 500);
        }

        $wishlistItem->delete();

        return response()->json(['message' => 'Product moved to cart successfully'], 200);
    }
}
