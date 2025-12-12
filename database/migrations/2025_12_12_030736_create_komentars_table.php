<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKomentarsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('komentars', function (Blueprint $table) {
            $table->id();
            
            // Kunci asing ke tabel users (pengguna yang berkomentar)
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade'); 

            // Kunci asing ke tabel beritas (berita yang dikomentari)
            $table->foreignId('berita_id')
                  ->constrained('beritas')
                  ->onDelete('cascade'); 

            $table->text('isi');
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
        Schema::dropIfExists('komentars');
    }
}