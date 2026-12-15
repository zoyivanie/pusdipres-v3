<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kunjungan_counters', function (Blueprint $table) {
            $table->string('status', 16)->primary();
            $table->unsignedBigInteger('nomor');
        });
        Schema::table('layanan_publik_kunjungan', function (Blueprint $table) {
            $table->unsignedBigInteger('nomor_keputusan')->nullable();
            $table->dateTime('diputuskan_pada')->nullable();
            $table->unique(['status', 'nomor_keputusan'], 'kunjungan_status_nomor_unique');
        });

        DB::transaction(function () {
            foreach (['approved', 'rejected'] as $status) {
                // Existing timestamps can include edits. Never invent a decision date.
                $ids = DB::table('layanan_publik_kunjungan')->where('status', $status)
                    ->orderByRaw('COALESCE(updated_at, created_at) ASC')->orderBy('id')
                    ->lockForUpdate()->pluck('id');
                foreach ($ids as $index => $id) {
                    DB::table('layanan_publik_kunjungan')->where('id', $id)
                        ->update(['nomor_keputusan' => $index + 1, 'updated_at' => DB::raw('updated_at')]);
                }
                DB::table('kunjungan_counters')->insert(['status' => $status, 'nomor' => $ids->count()]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('layanan_publik_kunjungan', function (Blueprint $table) {
            $table->dropUnique('kunjungan_status_nomor_unique');
            $table->dropColumn(['nomor_keputusan', 'diputuskan_pada']);
        });
        Schema::dropIfExists('kunjungan_counters');
    }
};
