<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeliveryZone;
use Illuminate\Http\Request;

class DeliveryZoneController extends Controller
{
    /**
     * Display a listing of delivery zones
     */
    public function index(Request $request)
    {
        $query = DeliveryZone::query();

        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name_ar', 'like', "%{$search}%")
                    ->orWhere('name_en', 'like', "%{$search}%")
                    ->orWhere('description_ar', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('is_active') && $request->is_active !== '') {
            $query->where('is_active', $request->is_active);
        }

        $deliveryZones = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('admin.delivery-zones.index', compact('deliveryZones'));
    }

    /**
     * Show the form for creating a new delivery zone
     */
    public function create()
    {
        return view('admin.delivery-zones.create');
    }

    /**
     * Store a newly created delivery zone
     */
    public function store(Request $request)
    {
        $request->validate([
            'name_ar'               => 'required|string|max:255',
            'name_en'               => 'required|string|max:255',
            'description_ar'        => 'nullable|string',
            'description_en'        => 'nullable|string',
            'delivery_fee'          => 'required|numeric|min:0',
            'min_order_amount'      => 'nullable|numeric|min:0',
            'delivery_time_minutes' => 'nullable|integer|min:1',
            'delivery_type'         => 'required|in:instant,scheduled',
            'is_active'             => 'boolean',
        ]);

        $data                  = $request->all();
        $data['areas']         = $data['areas'] ?? [];
        $data['delivery_days'] = $data['delivery_days'] ?? [];
        $data['delivery_type'] = $data['delivery_type'] ?? 'instant';

        DeliveryZone::create($data);

        return redirect()->route('admin.delivery-zones.index')
            ->with('success', 'تم إنشاء منطقة التوصيل بنجاح');
    }

    /**
     * Display the specified delivery zone
     */
    public function show(DeliveryZone $deliveryZone)
    {
        return view('admin.delivery-zones.show', compact('deliveryZone'));
    }

    /**
     * Show the form for editing the delivery zone
     */
    public function edit(DeliveryZone $deliveryZone)
    {
        return view('admin.delivery-zones.edit', compact('deliveryZone'));
    }

    /**
     * Update the specified delivery zone
     */
    public function update(Request $request, DeliveryZone $deliveryZone)
    {
        $request->validate([
            'name_ar'               => 'required|string|max:255',
            'name_en'               => 'required|string|max:255',
            'description_ar'        => 'nullable|string',
            'description_en'        => 'nullable|string',
            'delivery_fee'          => 'required|numeric|min:0',
            'min_order_amount'      => 'nullable|numeric|min:0',
            'delivery_time_minutes' => 'nullable|integer|min:1',
            'delivery_type'         => 'required|in:instant,scheduled',
            'is_active'             => 'boolean',
        ]);

        $data                  = $request->all();
        $data['areas']         = $data['areas'] ?? [];
        $data['delivery_days'] = $data['delivery_days'] ?? [];
        $data['delivery_type'] = $data['delivery_type'] ?? 'instant';

        $deliveryZone->update($data);

        return redirect()->route('admin.delivery-zones.index')
            ->with('success', 'تم تحديث منطقة التوصيل بنجاح');
    }

    /**
     * Remove the specified delivery zone
     */
    public function destroy(DeliveryZone $deliveryZone)
    {
        // Check if delivery zone has orders
        if ($deliveryZone->orders()->count() > 0) {
            return redirect()->route('admin.delivery-zones.index')
                ->with('error', 'لا يمكن حذف منطقة التوصيل لوجود طلبات مرتبطة بها');
        }

        $deliveryZone->delete();

        return redirect()->route('admin.delivery-zones.index')
            ->with('success', 'تم حذف منطقة التوصيل بنجاح');
    }
}
