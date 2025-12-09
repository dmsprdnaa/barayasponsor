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
        Schema::table('company_contact', function (Blueprint $table) {
            $table->string('news_title')->nullable();
            $table->string('news_image')->nullable();
            $table->string('news_link')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('company_contact', function (Blueprint $table) {
            $table->dropColumn(['news_title', 'news_image', 'news_link']);
        });
    }
};
