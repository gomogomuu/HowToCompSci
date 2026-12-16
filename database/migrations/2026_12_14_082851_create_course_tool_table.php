<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('course_tool', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tool_id')->constrained()->cascadeOnDelete();
            $table->boolean('is_mandatory')->default(true);
            $table->string('vscode_extension_id', 100)->nullable();
            $table->string('usage_note')->nullable();
            $table->unique(['course_id', 'tool_id']);
        });
    }
    public function down(): void { Schema::dropIfExists('course_tool'); }
};