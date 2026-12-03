<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0526_record', function (Blueprint $table) {
            $table->id();
            $table->string('field_code');
            $table->string('crop_name');
            $table->boolean('irrigated')->default(false);
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->text('condition_note')->nullable();
            $table->string('source_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0526_record');
    }
};
