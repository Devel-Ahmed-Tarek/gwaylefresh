<?php
namespace App\Http\Controllers;

use App\Models\Box;
use App\Models\Category;
use App\Models\DeliveryZone;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    /**
     * Display the homepage with featured products and categories.
     */
    public function index()
    {
        // Cache frequently accessed data for better performance
        $featuredProducts = Cache::remember('featured_products', 3600, function () {
            return Product::with('category')
                ->active()
                ->featured()
                ->inStock()
                ->orderBy('sort_order')
                ->limit(10)
                ->get();
        });

        $categories = Cache::remember('active_categories', 3600, function () {
            return Category::active()
                ->ordered()
                ->limit(8)
                ->get();
        });

        $featuredBoxes = Cache::remember('featured_boxes', 3600, function () {
            return Box::active()
                ->featured()
                ->orderBy('sort_order')
                ->limit(3)
                ->get();
        });

        $deliveryZones = Cache::remember('active_delivery_zones', 3600, function () {
            return DeliveryZone::active()
                ->get();
        });

        return view('home', compact(
            'featuredProducts',
            'categories',
            'featuredBoxes',
            'deliveryZones'
        ));
    }

    /**
     * Display the about us page.
     */
    public function about()
    {
        return view('about');
    }

    /**
     * Display the contact us page.
     */
    public function contact()
    {
        return view('contact');
    }

    /**
     * Display the delivery zones page.
     */
    public function deliveryZones()
    {
        $zones = DeliveryZone::active()
            ->orderBy('name_ar')
            ->get();

        return view('delivery-zones', compact('zones'));
    }

    /**
     * Get delivery zones for a specific area (AJAX).
     */
    public function getDeliveryZones(Request $request)
    {
        $area = $request->input('area');

        if (! $area) {
            return response()->json(['zones' => []]);
        }

        $zones = DeliveryZone::active()
            ->whereJsonContains('areas', $area)
            ->get();

        return response()->json(['zones' => $zones]);
    }
}
