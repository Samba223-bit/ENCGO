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
            $table->foreignId('categorie_id')->nullable()->constrained('categories')->onDelete('cascade');
        });

        Schema::table('demandes', function (Blueprint $table) {
            $table->dropColumn('service');
            $table->foreignId('service_id')->nullable()->constrained('services')->onDelete('cascade');
            $table->timestamp('date_decision')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropForeign(['categorie_id']);
            $table->dropColumn('categorie_id');
        });

        Schema::table('demandes', function (Blueprint $table) {
            $table->string('service')->nullable();
            $table->dropForeign(['service_id']);
            $table->dropColumn(['service_id', 'date_decision']);
        });
    }
};
