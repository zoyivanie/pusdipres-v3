<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Existing installations may already contain some or all profile columns.
        $columns = Schema::getColumnListing('users');
        Schema::table('users', function (Blueprint $table) use ($columns) {
            foreach (array_diff([
                'jenis_akun', 'jenis_kelamin', 'tempat_lahir', 'nomor_identitas', 'no_wa',
                'nama_sekolah', 'nama_institusi', 'nama_depan', 'nama_belakang', 'card_identity_number',
            ], $columns) as $column) {
                $table->string($column)->nullable();
            }
            foreach (array_diff(['alamat', 'kebutuhan_akun', 'judul_kebutuhan'], $columns) as $column) {
                $table->text($column)->nullable();
            }
            if (!in_array('username', $columns)) {
                $table->string('username')->nullable()->unique();
            }
            if (!in_array('tanggal_lahir', $columns)) {
                $table->date('tanggal_lahir')->nullable();
            }
            if (!in_array('is_active', $columns)) {
                $table->boolean('is_active')->nullable();
            }
            if (!in_array('approve_by', $columns)) {
                $table->unsignedBigInteger('approve_by')->nullable();
            }
        });
    }

    public function down()
    {
        // Leave profile data intact. The original columns vary between installations.
    }
};
