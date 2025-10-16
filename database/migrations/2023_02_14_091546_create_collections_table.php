<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCollectionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('collections', function (Blueprint $table) {
            $table->id();
            $table->string('name_auteur')->nullable();
            $table->string('ftechnique')->nullable();
            $table->string('prixbase')->nullable();
            $table->string('prixbas')->nullable();
            $table->string('an')->nullable();
            $table->string('edit')->nullable();
            $table->string('category_id')->nullable();
            $table->string('titre')->nullable();
            $table->longText('resume')->nullable();
            $table->longText('bioauteur')->nullable();
            $table->string('oeuvre_pdf')->nullable();
            $table->string('couverture1')->nullable();
            $table->string('couverture2')->nullable();
            $table->tinyInteger('statuts')->default('0');
            $table->string('rfk')->nullable();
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
        Schema::dropIfExists('collections');
    }
}
