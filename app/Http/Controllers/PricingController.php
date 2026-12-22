<?php

namespace App\Http\Controllers;

use App\Models\PricingCategory;
use App\Models\PricingPlan;

class PricingController extends Controller
{
    public function index()
    {
        $offerings = PricingCategory::query()
            ->where('is_active', true)
            ->with('activeItems')
            ->whereHas('activeItems')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
        $plans = PricingPlan::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();

        return view('site.pricing', compact('offerings', 'plans'));
    }
}
