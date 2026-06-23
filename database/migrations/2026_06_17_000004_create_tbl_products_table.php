<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique()->nullable();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->unsignedBigInteger('brand_id')->nullable();
            $table->unsignedBigInteger('uploader_id')->nullable();

            $table->string('sku')->nullable();
            $table->string('barcode')->nullable();

            $table->decimal('purchase_price', 12, 2)->default(0);
            $table->decimal('regular_price', 12, 2)->default(0);
            $table->decimal('sale_price', 12, 2)->nullable();

            $table->string('discount_type')->nullable();
            $table->decimal('discount_value', 10, 2)->nullable();
            $table->decimal('tax_percentage', 8, 2)->default(0);

            $table->integer('stock_quantity')->default(0);
            $table->integer('minimum_order')->default(1);
            $table->decimal('package_price', 12, 2)->nullable();

            $table->enum('availability', ['INSTOCK', 'OUTOFSTOCK'])->default('INSTOCK');
            $table->enum('status', ['PUBLISHED', 'DRAFT', 'INACTIVE', 'PENDING'])->default('DRAFT');

            $table->json('product_type')->nullable();
            $table->boolean('is_discounted')->default(false);
            $table->text('attributes')->nullable();

            $table->unsignedInteger('view_count')->default(0);
            $table->unsignedInteger('total_sales')->default(0);

            $table->timestamp('publish_date')->nullable();
            $table->enum('sell_mode', ['piece', 'package', 'both'])->default('piece');

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_products');
    }
};
