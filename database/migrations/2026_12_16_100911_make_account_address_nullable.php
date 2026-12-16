<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('acc', function (Blueprint $table): void {
            $table->longText('address')->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('acc')->whereNull('address')->update(['address' => '']);

        Schema::table('acc', function (Blueprint $table): void {
            $table->longText('address')->change();
        });
    }
};
