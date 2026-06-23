<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_banners', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['SLIDER', 'BANNER']);
            $table->string('slot')->nullable()->unique();
            $table->string('label');
            $table->string('image_path')->nullable();
            $table->string('text_line1')->nullable();
            $table->string('text_line2')->nullable();
            $table->integer('rec_width')->default(0);
            $table->integer('rec_height')->default(0);
            $table->integer('sort_order')->default(0);
            $table->boolean('is_locked')->default(false);
            $table->boolean('is_active')->default(true);
            $table->boolean('hide_text')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_banners');
    }
};
