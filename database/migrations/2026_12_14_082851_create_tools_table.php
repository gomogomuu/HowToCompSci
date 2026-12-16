<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('tools', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 120)->unique();
            $table->enum('category', ['compiler', 'ide', 'runtime', 'database', 'utility']);
            $table->string('recommended_version', 50);
            $table->string('win_install_cmd')->nullable();
            $table->string('mac_install_cmd')->nullable();
            $table->string('official_url');
            $table->enum('install_type', ['script', 'manual_link'])->default('script');
            $table->text('short_description');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('tools'); }
};