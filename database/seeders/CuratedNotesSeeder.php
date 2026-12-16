<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Note;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CuratedNotesSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::where('role', 'admin')->value('id');

        $britney = $this->contributor('Ci Britney', 'britney@howtocomsci.local', 470);
        $brenalden = $this->contributor('Brenalden', 'brenalden@howtocomsci.local', 390);
        $stanley = $this->contributor('Stanley Wijaya', 'stanley.wijaya@howtocomsci.local', 570);

        $os = Course::firstOrCreate(
            ['code' => 'COMP6044001'],
            [
                'name' => 'Operating System',
                'semester' => 5,
                'scu' => 2,
                'class_type' => 'LEC',
                'description' => 'Konsep dasar sistem operasi: proses, thread, penjadwalan, memori, dan sistem file.',
            ]
        );

        $ada = Course::where('code', 'COMP6049001')->first();

        Note::firstOrCreate(
            ['title' => 'Mini Summary utk Last Minute Review - Operating System', 'user_id' => $britney->id],
            [
                'course_id' => $os->id,
                'semester' => $os->semester,
                'exam_period' => 'UAS',
                'platform' => 'notion',
                'external_url' => 'https://www.notion.so/Mini-Summary-utk-last-minute-review-4054cc4687dd800c856dd4bd1c0972b7',
                'description' => 'Mini summary Operating System untuk review last-minute sebelum ujian. Oleh ci Britney.',
                'upvotes_count' => 0,
                'is_verified' => true,
                'is_pinned' => false,
                'verified_by' => $adminId,
            ]
        );

        Note::firstOrCreate(
            ['title' => 'UTS Algorithm Design and Analysis', 'user_id' => $brenalden->id],
            [
                'course_id' => $ada?->id,
                'semester' => $ada?->semester ?? 3,
                'exam_period' => 'UTS',
                'platform' => 'notion',
                'external_url' => 'https://www.notion.so/UTS-Algorithm-Design-Analysis-2a3c56523c1880acbbe5fd6288ceb678',
                'description' => 'Catatan persiapan UTS Algorithm Design and Analysis oleh brenalden.',
                'upvotes_count' => 0,
                'is_verified' => true,
                'is_pinned' => false,
                'verified_by' => $adminId,
            ]
        );

        Note::firstOrCreate(
            ['title' => 'Rangkuman UTS & UAS Sem 2 - HIMTI Responsi 2025/2026', 'user_id' => $stanley->id],
            [
                'course_id' => null,
                'semester' => 2,
                'exam_period' => 'GENERAL',
                'platform' => 'notion',
                'external_url' => 'https://www.notion.so/stanley-n-wijaya/1fb73555b71f80e5bc36cd7ddd9ee247?v=1fb73555b71f8115a3df000ceea558a6',
                'description' => 'Rangkuman UTS & UAS seluruh mata kuliah Semester 2 dari HIMTI Responsi 2025/2026. Oleh Stanley Wijaya.',
                'upvotes_count' => 0,
                'is_verified' => true,
                'is_pinned' => true,
                'verified_by' => $adminId,
            ]
        );
    }

    private function contributor(string $name, string $email, int $points): User
    {
        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make(Str::random(32)),
                'role' => 'senior',
                'reputation_points' => $points,
                'email_verified_at' => now(),
            ]
        );

        $user->update([
            'role' => 'senior',
            'reputation_points' => $points,
        ]);

        return $user;
    }
}
