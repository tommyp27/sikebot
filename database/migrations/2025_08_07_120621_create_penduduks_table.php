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
        Schema::create('penduduks', function (Blueprint $table) {
            $table->id();
            $table->string('nik', 16);
            $table->string('nama', 100);
            $table->enum('jk',['L', 'P']);
            $table->string('tmpt_lhr', 100);
            $table->date('tgl_lhr');
            $table->string('agama')->default('Islam');        
            $table->text('alamat', 255);
            $table->string('ayah', 100);
            $table->string('ibu', 100);
            $table->foreignId('gdr_id')->nullable()->constrained()->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('pekerjaan_id')->constrained()->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('pendidikan_id')->constrained()->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('perkawinan_id')->constrained()->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('shdk_id')->constrained()->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('rw_id')->constrained()->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('rt_id')->constrained()->onUpdate('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penduduks');
    }
};
