<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0456_record', function (Blueprint $table) {
            $table->id();
            $table->string('waybill_no');
            $table->string('consignee');
            $table->dateTime('departed_at')->nullable();
            $table->string('lane_name');
            $table->boolean('delivered')->default(false);
            $table->string('external_ref');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0456_record');
    }
};
