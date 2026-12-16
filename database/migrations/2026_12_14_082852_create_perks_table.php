<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('perks', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->string('slug', 170)->unique();
            $table->string('provider', 100);
            $table->string('benefit_summary');
            $table->text('claim_steps');
            $table->string('claim_url');
            $table->boolean('requires_binus_email')->default(true);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('perks'); }
};