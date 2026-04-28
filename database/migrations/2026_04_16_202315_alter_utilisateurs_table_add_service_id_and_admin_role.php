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
        Schema::table('utilisateurs', function (Blueprint $table) {
            $table->foreignId('service_id')->nullable()->constrained('services')->nullOnDelete();
            // We use raw DB statement here to avoid doctrine/dbal dependency issues with ENUM modification
        });
        
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE utilisateurs MODIFY COLUMN role ENUM('fonctionnaire', 'responsable', 'admin') DEFAULT 'fonctionnaire'");
    }

    public function down(): void
    {
        Schema::table('utilisateurs', function (Blueprint $table) {
            $table->dropForeign(['service_id']);
            $table->dropColumn('service_id');
        });
        
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE utilisateurs MODIFY COLUMN role ENUM('fonctionnaire', 'responsable') DEFAULT 'fonctionnaire'");
    }
};
