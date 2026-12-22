<?php

namespace App\Http\Controllers\Admin;

use App\Models\PricingCategory;
use App\Models\Service;
use Illuminate\Database\Eloquent\Model;
class PricingCategoryController extends CrudController
{
    protected string $model = PricingCategory::class;
    protected string $route = 'pricing-categories';
    protected string $title = 'Pricing categories';
    protected string $singular = 'Pricing category';

    protected function columns(): array
    {
        return [
            ['key' => 'title', 'label' => 'Category'],
            ['key' => 'sort_order', 'label' => 'Display order'],
            ['key' => 'is_active', 'label' => 'Visible', 'type' => 'bool'],
        ];
    }

    protected function fields(): array
    {
        return [
            'title' => ['label' => 'Category name'],
            'icon' => ['label' => 'Card icon', 'type' => 'select', 'options' => Service::ICONS],
            'sort_order' => ['label' => 'Display order', 'type' => 'number', 'default' => 0],
            'is_active' => ['label' => 'Show on website', 'type' => 'checkbox', 'default' => true],
        ];
    }

    protected function rules(?Model $item): array
    {
        return [
            'title' => 'required|string|max:160',
            'icon' => 'required|in:'.implode(',', array_keys(Service::ICONS)),
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable',
        ];
    }
}
