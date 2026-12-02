<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->string('name', 100);
            $table->string('title', 200);
            $table->increments('num');
            $table->string('sex');
            $table->string('surname');
            $table->integer('age');
            $table->date('birthday');
            $table->dateTime('published_at');
            $table->timestamp('added_on');
            $table->json('settings');
            $table->timestamps();
            $table->renameColumn('name', 'first_name');
            $table->renameColumn('surname', 'second_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('first_name', 'name');
            $table->renameColumn('second_name', 'surname');
        });
    }
};
