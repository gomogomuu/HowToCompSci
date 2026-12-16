<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $table) {
            $table->string('password')->nullable()->change();
            $table->string('github_id')->nullable()->unique()->after('email');
            $table->string('avatar_url')->nullable()->after('github_id');
            $table->enum('role', ['maba', 'aslab', 'admin'])->default('maba')->after('avatar_url');
            $table->unsignedInteger('reputation_points')->default(0)->after('role');
        });
    }
    public function down(): void {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['github_id', 'avatar_url', 'role', 'reputation_points']);
        });
    }
};