<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // Identitas pengguna
            $table->string('name');
            $table->string('nim', 30)->nullable()->unique();
            $table->string('email')->unique();

            // Hak akses pengguna
            $table->enum('role', [
                'mahasiswa',
                'ormawa',
                'admin_tu'
            ])->default('mahasiswa');

            // Autentikasi
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();

            // Waktu pencatatan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};


#email=admin@ruka.com pass=admin123
#email=mahasiswa@ruka.com pass=mhs12345