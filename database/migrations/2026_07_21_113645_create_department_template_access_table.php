<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('department_template_access', function (Blueprint $table) {
            $table->id();
            $table->string('departemen');
            $table->string('template_key'); // cocok dengan key di config/template_access.php
            $table->timestamps();

            $table->unique(['departemen', 'template_key']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('department_template_access');
    }
};