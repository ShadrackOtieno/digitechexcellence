<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inquiries', function (Blueprint $table) {
            $table->foreignId('pricing_item_id')->nullable()->after('project_type')->constrained('pricing_items')->nullOnDelete();
            $table->foreignId('pricing_plan_id')->nullable()->after('pricing_item_id')->constrained('pricing_plans')->nullOnDelete();
            $table->string('requested_title')->nullable()->after('pricing_plan_id');
            $table->string('requested_price')->nullable()->after('requested_title');
            $table->string('requested_category')->nullable()->after('requested_price');
        });
    }

    public function down(): void
    {
        Schema::table('inquiries', function (Blueprint $table) {
            $table->dropForeign(['pricing_item_id']);
            $table->dropForeign(['pricing_plan_id']);
            $table->dropColumn(['pricing_item_id', 'pricing_plan_id', 'requested_title', 'requested_price', 'requested_category']);
        });
    }
};
