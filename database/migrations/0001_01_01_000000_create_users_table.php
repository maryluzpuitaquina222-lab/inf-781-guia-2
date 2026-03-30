<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    /**
     * Crear la tabla de usuarios del sistema tasks-app.
     * Compatible con PostgreSQL y MySQL.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            // UUID como clave primaria (más seguro que auto-increment)
            $table->uuid('id')->primary();
            // Datos del usuario
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            // Token para recordar sesión (hashed)
            $table->rememberToken();
            // Timestamps de auditoría
            $table->timestamps();
            $table->softDeletes(); // Para no eliminar usuarios permanentemente
        });
    }
    /**
     * Revertir la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};