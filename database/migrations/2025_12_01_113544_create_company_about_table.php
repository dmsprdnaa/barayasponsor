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
        Schema::create('company_about', function (Blueprint $table) {
            $table->id();
            $table->string('image');
            $table->text('description');
            $table->timestamps();
        });

        Schema::create('company_about_items', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('desc');
            $table->foreignId('about_id')->constrained('company_about');
            $table->timestamps();
        });

        Schema::create('company_services', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('desc');
            $table->string('image')->nullable();
            $table->timestamps();
        });

        Schema::create('company_projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category');
            $table->string('image');
            $table->timestamps();
        });

        Schema::create('company_contact', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->text('address');
            $table->string('phone');
            $table->string('whatsapp');
            $table->string('email1');
            $table->string('email2')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_about');
    }
};
