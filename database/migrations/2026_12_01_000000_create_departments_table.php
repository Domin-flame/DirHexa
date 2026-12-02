<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{DB, Schema};

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        // Départements de départ + ceux déjà utilisés par des employés existants
        $names = ['Dev', 'RH', 'Management', 'Marketing'];
        if (Schema::hasTable('employees')) {
            $names = array_merge($names, DB::table('employees')->distinct()->pluck('department')->all());
        }
        $now = now();
        foreach (array_unique($names) as $name) {
            DB::table('departments')->insert(['name' => $name, 'created_at' => $now, 'updated_at' => $now]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};
