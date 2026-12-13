<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->enum('kategori', ['event', 'lomba', 'beasiswa', 'magang'])->default('event')->after('user_id')->index();
            $table->string('penyelenggara', 150)->nullable()->after('nama_event');
            $table->dateTime('batas_daftar')->nullable()->after('tanggal_selesai');
            $table->string('link_eksternal')->nullable()->after('rundown');
            $table->text('benefit')->nullable()->after('rundown');
            $table->text('alamat_fisik')->nullable()->change();
            $table->string('koordinat_gmaps')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['kategori', 'penyelenggara', 'batas_daftar', 'link_eksternal', 'benefit']);
        });
    }
};
