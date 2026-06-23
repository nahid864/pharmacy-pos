<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tbl_user_accounts', function (Blueprint $table) {
            $table->tinyInteger('salary_month')->nullable()->after('note');
            $table->smallInteger('salary_year')->nullable()->after('salary_month');
            $table->date('paid_date')->nullable()->after('salary_year');
        });
    }

    public function down(): void
    {
        Schema::table('tbl_user_accounts', function (Blueprint $table) {
            $table->dropColumn(['salary_month', 'salary_year', 'paid_date']);
        });
    }
};
