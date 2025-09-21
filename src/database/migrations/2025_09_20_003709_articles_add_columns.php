<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->enum('active', ['0', '1'])->after('content')->default('1')->comment('0.下架 1.上架');
            $table->integer('order_num')->after('id')->default(0)->comment('數字越小越前面');
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn('order_num');
            $table->dropColumn('active');
        });
    }
};
