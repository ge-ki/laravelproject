<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;


return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
    {
        DB::statement('ALTER TABLE addservices MODIFY service_description TEXT NOT NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE addservices MODIFY service_description VARCHAR(255) NOT NULL');
    }
};
