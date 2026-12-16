<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notes', function (Blueprint $table) {
            $table->foreignId('course_id')->nullable()->change();
            $table->unsignedTinyInteger('semester')->nullable()->after('course_id');
            $table->boolean('is_pinned')->default(false)->after('is_verified');
        });

        // Keep existing course-based notes filterable by semester too.
        foreach (DB::table('notes')->whereNull('semester')->get(['id', 'course_id']) as $note) {
            $semester = DB::table('courses')->where('id', $note->course_id)->value('semester');

            if ($semester !== null) {
                DB::table('notes')->where('id', $note->id)->update(['semester' => $semester]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('notes', function (Blueprint $table) {
            $table->dropColumn(['semester', 'is_pinned']);
            $table->foreignId('course_id')->nullable(false)->change();
        });
    }
};
