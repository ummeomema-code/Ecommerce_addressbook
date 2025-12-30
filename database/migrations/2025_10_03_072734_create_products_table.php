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
        Schema::create('products', function (Blueprint $table) {
            $table->id('p_id');                
            $table->string('p_name');          
            $table->text('p_desc');            
            $table->decimal('p_price', 8, 2);  
            $table->string('p_image')->nullable(); 
            $table->unsignedBigInteger('c_id');    

            $table->timestamps();

            
            $table->foreign('c_id')->references('c_id')->on('categories')->onDelete('cascade');
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
