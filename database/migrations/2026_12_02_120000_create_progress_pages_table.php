<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('progress_pages', function (Blueprint $table) {
            $table->id();
            $table->date('for_date')->nullable();
            $table->text('moved')->nullable();
            $table->text('stuck')->nullable();
            $table->string('number');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('progress_pages');
    }
};
