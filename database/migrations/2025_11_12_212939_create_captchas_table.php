<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('captchas', function (Blueprint $table) {
            $table->id();
            $table->string('image');
            $table->string('latter')->index();
            $table->enum('case',['upper','lower','mixed'])->index();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('captchas');
    }
};
