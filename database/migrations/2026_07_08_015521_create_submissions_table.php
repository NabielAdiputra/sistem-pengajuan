<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
            $table->string('title'); 
            $table->text('description');
            $table->decimal('amount', 15, 2); 
            $table->string('category'); 
            $table->string('attachment')->nullable(); 
            
           
            $table->enum('status', [
                'Pending', 'Waiting SPV Approval', 
                'Waiting Manager Approval', 'Waiting Director Approval', 
                'Paid', 'Rejected'
            ])->default('Pending');
            
            $table->timestamps(); 
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('submissions');
    }
};