<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateComandesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('comandes', function (Blueprint $table) {
            $table->id();
            $table->string('couverture');
            $table->string('product_id');
            $table->string('titre');
            $table->string('user_email');
            $table->string('prix');
            $table->string('quantity');
            $table->string('total');
            $table->string('statut_commande');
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
        Schema::dropIfExists('comandes');
    }
}
