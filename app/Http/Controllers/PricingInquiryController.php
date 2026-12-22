<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Models\PricingItem;
use App\Models\PricingPlan;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class PricingInquiryController extends Controller
{
    public function serviceForm(PricingItem $pricingItem)
    {
        $category = $pricingItem->category;
        return $this->form($pricingItem->title, $pricingItem->price, $category->title, 'service', $pricingItem->id, $category->activeItems);
    }

    public function planForm(PricingPlan $pricingPlan)
    {
        return $this->form($pricingPlan->name, $pricingPlan->monthly_price.' / month', 'Monthly care plan', 'plan', $pricingPlan->id);
    }

    public function storeService(Request $request, PricingItem $pricingItem)
    {
        return $this->store($request, $pricingItem->title, $pricingItem->price, $pricingItem->category->title, 'service', $pricingItem->id, null);
    }

    public function storePlan(Request $request, PricingPlan $pricingPlan)
    {
        return $this->store($request, $pricingPlan->name, $pricingPlan->monthly_price.' / month', 'Monthly care plan', 'plan', null, $pricingPlan->id);
    }

    private function form(string $title, string $price, string $category, string $kind, int $id, $items = null)
    {
        $items ??= collect();
        return view('site.pricing-inquiry', compact('title', 'price', 'category', 'kind', 'id', 'items'));
    }

    private function store(Request $request, string $title, string $price, string $category, string $kind, ?int $itemId, ?int $planId)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:160',
            'phone' => 'nullable|string|max:40',
            'company' => 'nullable|string|max:160',
            'message' => 'required|string|max:4000',
            'website' => 'max:0',
        ]);
        unset($data['website']);

        $data += [
            'reference' => 'DA-'.date('ymd').'-'.strtoupper(Str::random(4)),
            'project_type' => Inquiry::PRICING_TYPE,
            'pricing_item_id' => $itemId,
            'pricing_plan_id' => $planId,
            'requested_title' => $title,
            'requested_price' => $price,
            'requested_category' => $category,
        ];

        $inquiry = Inquiry::create($data);

        if ($to = Setting::get('notify_email')) {
            try {
                $body = "New pricing inquiry {$inquiry->reference}\n\nCategory: {$inquiry->requested_category}\nSelected: {$inquiry->requested_title}\nListed price: {$inquiry->requested_price}\nName: {$inquiry->name}\nEmail: {$inquiry->email}\nPhone: {$inquiry->phone}\nCompany: {$inquiry->company}\n\nMessage:\n{$inquiry->message}\n\n".route('admin.inquiries.show', $inquiry->id);
                Mail::raw($body, fn ($mail) => $mail->to($to)->replyTo($inquiry->email)->subject("Pricing inquiry: {$inquiry->requested_title} ({$inquiry->reference})"));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $route = $kind === 'plan' ? 'pricing.inquire.plan' : 'pricing.inquire.service';
        $selectedId = $itemId ?? $planId;

        return redirect()->route($route, $selectedId)->with('inquiry_ref', $inquiry->reference);
    }
}
