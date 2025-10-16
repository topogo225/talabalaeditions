<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEditesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('edites', function (Blueprint $table) {
            $table->id();
            $table->string('name_editeur');
            $table->string('prenoms_editeur');
            $table->string('pseudonyme');
            $table->string('email');
            $table->string('phone');
            $table->string('titre_ouvrage');
            $table->string('nature');
            $table->string('resume');
            $table->string('manuscrit');
            $table->string('presentation');
            $table->string('rfk');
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
        Schema::dropIfExists('edites');
    }
}
