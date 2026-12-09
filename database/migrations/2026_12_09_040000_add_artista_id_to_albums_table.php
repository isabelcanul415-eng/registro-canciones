<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(){Schema::table('albums',function(Blueprint $table){$table->foreignId('artista_id')->nullable()->after('id')->constrained('artistas')->nullOnDelete();});}
 public function down(){Schema::table('albums',function(Blueprint $table){$table->dropForeign(['artista_id']);$table->dropColumn('artista_id');});}
};
