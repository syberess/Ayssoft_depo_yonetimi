<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('branches', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string('name');
            $table->string('type')->default('district'); // 'district', 'city', 'central'
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->string('location')->nullable();
            $table->string('password');
            $table->timestamps();

            $table->foreign('parent_id')
                  ->references('id')
                  ->on('branches')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('branches');
    }
};
