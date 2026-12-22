<?php

namespace App\Http\Controllers\Admin;

use App\Models\PricingCategory;
use App\Models\PricingItem;
use Illuminate\Database\Eloquent\Model;

class PricingItemController extends CrudController
{
    protected string $model = PricingItem::class;
    protected string $route = 'pricing-items';
    protected string $title = 'Service prices';
    protected string $singular = 'Price item';

    protected function query()
    {
        return PricingItem::with('category')->orderBy('sort_order')->orderBy('id');
    }

    protected function columns(): array
    {
        return [
            ['key' => 'title', 'label' => 'Service'],
            ['key' => 'category.title', 'label' => 'Category'],
            ['key' => 'price', 'label' => 'Price'],
            ['key' => 'is_active', 'label' => 'Visible', 'type' => 'bool'],
        ];
    }

    protected function fields(): array
    {
        return [
            'pricing_category_id' => ['label' => 'Category', 'type' => 'select', 'options' => PricingCategory::orderBy('sort_order')->orderBy('title')->pluck('title', 'id')->all()],
            'title' => ['label' => 'Service name'],
            'price' => ['label' => 'Price as shown', 'help' => 'Examples: KES 15,000, From KES 50,000, Custom quote, KES 3,000 / month.'],
            'sort_order' => ['label' => 'Display order', 'type' => 'number', 'default' => 0],
            'is_active' => ['label' => 'Show on website', 'type' => 'checkbox', 'default' => true],
        ];
    }

    protected function rules(?Model $item): array
    {
        return [
            'pricing_category_id' => 'required|integer|exists:pricing_categories,id',
            'title' => 'required|string|max:180',
            'price' => 'required|string|max:100',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable',
        ];
    }
}
