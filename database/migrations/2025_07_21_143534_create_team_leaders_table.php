<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTeamLeadersTable extends Migration
{
    public function up(): void
{
    Schema::create('team_leaders', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->foreignId('production_id')
          ->nullable() // ✅ Make it nullable
          ->constrained()
          ->onDelete('set null');
    $table->timestamps();
});

}


    public function down(): void
{
    Schema::dropIfExists('team_leaders');
}
}
