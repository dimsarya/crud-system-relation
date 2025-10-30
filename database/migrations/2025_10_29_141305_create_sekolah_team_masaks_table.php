<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sekolah_team_masaks', function (Blueprint $table) {
            $table->foreignId('sekolah_id')
            ->constrained('sekolahs')
            ->onDelete('cascade');

            $table->foreignId('team_masak_id')
            ->constrained('team_masaks')
            ->onDelete('cascade');

            $table->primary(['sekolah_id', 'team_masak_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sekolah_team_masaks');
    }
};
