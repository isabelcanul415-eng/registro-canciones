<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('canciones', function (Blueprint $table) {
            $table->foreignId('artista_id')
                  ->nullable()
                  ->constrained('artistas');

            $table->foreignId('album_id')
                  ->nullable()
                  ->constrained('albums');
        });
    }

    public function down()
    {
        Schema::table('canciones', function (Blueprint $table) {
            $table->dropForeign(['artista_id']);
            $table->dropForeign(['album_id']);

            $table->dropColumn(['artista_id', 'album_id']);
        });
    }
};