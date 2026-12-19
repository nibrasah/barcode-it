<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        $defaults = [
            'شبكات المعلومات',
            'برمجيات',
            'الامن السيبراني',
            'تكنلوجيا الذكاء الاصطناعي',
        ];

        $existing = DB::table('professors')
            ->whereNotNull('department')
            ->where('department', '!=', '')
            ->distinct()
            ->pluck('department')
            ->all();

        $all = array_values(array_unique(array_merge($defaults, $existing)));
        $now = now();

        foreach ($all as $name) {
            DB::table('departments')->insert([
                'name'       => $name,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};

