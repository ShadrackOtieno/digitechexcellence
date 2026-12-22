<?php

namespace App\Http\Controllers\Admin;

use App\Models\PricingPlan;
use Illuminate\Database\Eloquent\Model;

class PricingPlanController extends CrudController
{
    protected string $model = PricingPlan::class;
    protected string $route = 'pricing-plans';
    protected string $title = 'Monthly care plans';
    protected string $singular = 'Care plan';

    protected function columns(): array
    {
        return [
            ['key' => 'name', 'label' => 'Plan'],
            ['key' => 'monthly_price', 'label' => 'Monthly price'],
            ['key' => 'sort_order', 'label' => 'Display order'],
            ['key' => 'is_active', 'label' => 'Visible', 'type' => 'bool'],
        ];
    }

    protected function fields(): array
    {
        return [
            'name' => ['label' => 'Plan name'],
            'monthly_price' => ['label' => 'Monthly price', 'help' => 'Example: KES 15,000 or KES 30,000+.'],
            'sort_order' => ['label' => 'Display order', 'type' => 'number', 'default' => 0],
            'is_active' => ['label' => 'Show on website', 'type' => 'checkbox', 'default' => true],
            'features' => ['label' => 'Plan features', 'type' => 'textarea', 'wide' => true, 'rows' => 7, 'help' => 'One feature per line.'],
        ];
    }

    protected function rules(?Model $item): array
    {
        return [
            'name' => 'required|string|max:160',
            'monthly_price' => 'required|string|max:100',
            'sort_order' => 'nullable|integer|min:0',
            'features' => 'nullable|string|max:5000',
            'is_active' => 'nullable',
        ];
    }
}
