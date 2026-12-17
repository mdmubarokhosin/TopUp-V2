<?php

namespace App\Http\Controllers;

use App\Constants\Status;
use App\Models\Page;
use App\Models\Popup;
use App\Models\Product;
use App\Models\Slider;
use App\Models\Order;
use App\Models\Categorie;
use App\Models\FlashSaleItem;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function home()
    {
        // 🔥 Flash Sale: শুধু Enable করা এবং মেয়াদ শেষ হয়নি এমন আইটেম গুলো নিয়ে আসা হচ্ছে
        $flashSaleItems = FlashSaleItem::with('product.media')
            ->activeOnly()
            ->orderBy('order_column')
            ->get()
            ->filter(fn (FlashSaleItem $item) => $item->product !== null)
            ->values();

        // যেসব প্রোডাক্ট Flash Sale এ দেখানো হচ্ছে, সেগুলো নিচের প্রোডাক্ট গ্রিডে আর দেখানো হবে না
        $flashSaleProductIds = $flashSaleItems->pluck('product_id')->all();

        $sliders = Slider::with('media')
            ->where(['status' => Status::ACTIVE])
            ->orderBy('order_column')
            ->get();
        $products = Product::with('media')
            ->where(['status' => Status::ACTIVE])
            ->whereNotIn('id', $flashSaleProductIds)
            ->orderBy('order_column')
            ->get();
        $orders = Order::with(['user', 'variation'])
            ->latest()
            ->take(5)
            ->get();
        $categories = Categorie::where('status', 1)->orderBy('slot', 'asc')->get();

        return view('home', compact('sliders', 'products', 'orders', 'categories', 'flashSaleItems'));
    }

    public function page(string $slug)
    {
        $page = Page::where(['slug' => $slug, 'status' => Status::ACTIVE])->first();
        if (!$page) {
            abort(404);
        }
        return view('page', compact('page'));
    }

    public function topup(string $slug)
    {
        $product = Product::with(['variations.vouchers' => function ($query) {
            $query->where('status', Status::AVAILABLE);
        }])->where('status', Status::ACTIVE)->where(['slug' => $slug])->first();

        if (!$product) {
            abort(404);
        }

        // 👑 Premium Product System: লগইন করা ইউজারের মোট খরচ ও আনলক স্ট্যাটাস চেক করা হচ্ছে
        $userTotalSpent = auth()->check() ? (float) (auth()->user()->total_spent ?? 0) : 0;
        $premiumUnlocked = $product->isPremiumUnlockedFor(auth()->user());

        return view('topup.checkout', compact('product', 'userTotalSpent', 'premiumUnlocked'));
    }

    public function getPopups(Collection $collection, Request $request)
    {
        $popupQuery = Popup::query();
            $firstVisitPopups = $popupQuery->where('status', Status::ACTIVE)
                ->get();
            $collection = $collection->merge($firstVisitPopups);
            return response()->json(['popups' => $collection]);

        return response()->json(['popups' => $collection]);
    }
}
