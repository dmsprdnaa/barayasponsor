<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('social_links', function (Blueprint $table) {
            $table->id();

            // Nama platform (facebook, instagram, twitter, whatsapp)
            $table->string('platform');

            // Icon fontawesome untuk mapping (opsional tapi membantu)
            $table->string('icon_class')->nullable();

            // Link tujuan
            $table->string('url')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('social_links');
    }
};
