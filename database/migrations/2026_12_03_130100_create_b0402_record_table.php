<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0402_record', function (Blueprint $table) {
            $table->id();
            $table->string('lease_code');
            $table->string('tenant_name');
            $table->unsignedInteger('due_day')->default(0);
            $table->text('lease_note')->nullable();
            $table->decimal('asking_price', 12, 2)->default(0);
            $table->string('agent_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0402_record');
    }
};
