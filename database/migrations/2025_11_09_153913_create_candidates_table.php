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
    Schema::create('candidates', function (Blueprint $table) {
        $table->id();
        
        $table->string('Name');
        $table->integer('CandidateId');
        $table->string('PartyName');
        $table->string('Position');
        $table->integer('Age');
        $table->string('Gender');
        $table->string('Photo')->nullable();
       // $table->integer('votes')->default(0);
        $table->timestamps();
    });
    }
   

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidates');
    }
    

};
