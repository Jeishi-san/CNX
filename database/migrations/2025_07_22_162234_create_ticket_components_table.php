<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTicketComponentsTable extends Migration
{
    public function up()
    {
    Schema::create('ticket_components', function (Blueprint $table) {
    $table->id();
    $table->foreignId('ticket_id')->constrained()->onDelete('cascade');
    $table->foreignId('component_id')->constrained()->onDelete('cascade');
    $table->integer('quantity')->default(1);
    $table->text('remarks')->nullable();
    $table->timestamps();
});

    }

    public function down()
    {
        Schema::dropIfExists('ticket_components');
    }
}

