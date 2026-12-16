<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->string('class_type', 20)->default('LEC + LAB')->after('scu');
            $table->string('language', 100)->nullable()->after('class_type');
            $table->string('ide', 120)->nullable()->after('language');
            $table->json('extensions')->nullable()->after('ide');
            $table->json('libraries')->nullable()->after('extensions');
            $table->json('syllabus_topics')->nullable()->after('libraries');
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn(['class_type', 'language', 'ide', 'extensions', 'libraries', 'syllabus_topics']);
        });
    }
};
