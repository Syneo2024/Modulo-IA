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
    public function up()
    {
        Schema::create('measurement_ranges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('indicator_setting_id')->constrained('indicator_settings')->onDelete('cascade');
            $table->float('threshold_value');
            $table->integer('penalty_percentage');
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
        Schema::dropIfExists('measurement_ranges');
    }
};
