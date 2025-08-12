<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTicketsTable extends Migration
{
    public function up()
    {
    Schema::create('tickets', function (Blueprint $table) {
    $table->id();
    $table->string('ticket_number')->unique(); // add this line
    $table->foreignId('agent_id')->constrained()->onDelete('cascade');
    $table->foreignId('team_leader_id')->constrained()->onDelete('cascade');
    $table->foreignId('production_id')->constrained()->onDelete('cascade');
    $table->foreignId('it_personnel_id')
          ->nullable()
          ->constrained('users')
          ->onDelete('set null');
    $table->string('component')->nullable();
    $table->text('issue_description');
    $table->string('status')->default('pending');
    $table->timestamps();
});

    }

    public function down()
    {
        Schema::dropIfExists('tickets');
    }
}
