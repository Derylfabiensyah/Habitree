<?php

namespace Tests\Feature;

use App\Models\DailyCheckin;
use App\Models\Node;
use App\Models\SkillTree;
use App\Models\Submission;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\LifeSkillSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HabitreeMvpTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_three_trees_twenty_one_nodes_and_demo_accounts(): void
    {
        $this->seed(LifeSkillSeeder::class);

        $this->assertDatabaseCount('skill_trees', 3);
        $this->assertDatabaseCount('nodes', 21);

        $financeTree = SkillTree::where('slug', 'literasi-keuangan')->firstOrFail();
        $node5 = Node::where('skill_tree_id', $financeTree->id)->where('node_number', 5)->firstOrFail();
        $node7 = Node::where('skill_tree_id', $financeTree->id)->where('node_number', 7)->firstOrFail();

        $this->assertEquals([2, 3], $node5->prerequisites()->pluck('node_number')->sort()->values()->all());
        $this->assertEquals([4, 5, 6], $node7->prerequisites()->pluck('node_number')->sort()->values()->all());

        $pemula = User::where('email', 'pemula@habitree.test')->firstOrFail();
        $sedang = User::where('email', 'sedang@habitree.test')->firstOrFail();
        $senior = User::where('email', 'senior@habitree.test')->firstOrFail();
        $bossReady = User::where('email', 'bossready@habitree.test')->firstOrFail();

        $this->assertSame(0, $pemula->xp);
        $this->assertFalse($pemula->has_completed_quiz);
        $this->assertSame(750, $sedang->xp);
        $this->assertSame(1200, $senior->xp);
        $this->assertSame(3000, $bossReady->xp);
    }

    public function test_public_and_authenticated_c4_pages_render_without_errors(): void
    {
        $this->seed(LifeSkillSeeder::class);

        $this->get('/')->assertOk()->assertSee('Habitree');
        $this->get('/login')->assertOk()->assertSee('Habitree');
        $this->get('/register')->assertOk()->assertSee('Habitree');

        $pemula = User::where('email', 'pemula@habitree.test')->firstOrFail();
        $senior = User::where('email', 'senior@habitree.test')->firstOrFail();

        // Pemula yang belum kuis diarahkan ke onboarding dari /dashboard
        $this->actingAs($pemula)->get('/dashboard')->assertRedirect(route('onboarding.quiz'));
        $this->actingAs($pemula)->get('/onboarding')->assertOk()->assertSee('Tentukan Fokus Kebiasaan Awalmu');

        // Senior dapat membuka Hari Ini, Jalur Tumbuh, Lingkar Apresiasi, dan Jurnal
        $this->actingAs($senior)->get('/dashboard')->assertOk()->assertSee('CHECK-IN HARIAN 5 DETIK');
        $this->actingAs($senior)->get('/skill-trees/literasi-keuangan')->assertOk()->assertSee('Jalur Tumbuh 7 Langkah');
        $this->actingAs($senior)->get('/lingkar')->assertOk()->assertSee('Lingkar Apresiasi');
        $this->actingAs($senior)->get('/guild-hall')->assertRedirect('/lingkar');
        $this->actingAs($senior)->get('/profile')->assertOk()->assertSee('Komunitas Paling Konsisten');
    }

    public function test_onboarding_quiz_and_manual_selection_assign_focus(): void
    {
        $this->seed(LifeSkillSeeder::class);
        $pemula = User::where('email', 'pemula@habitree.test')->firstOrFail();

        $response = $this->actingAs($pemula)->post('/onboarding', [
            'mode' => 'quiz',
            'answers' => [
                'q1' => 'b',
                'q2' => 'b',
                'q3' => 'b',
                'q4' => 'b',
                'q5' => 'b',
            ],
        ]);

        $response->assertRedirect(route('skill-trees.show', 'gaya-hidup-sehat'));
        $pemula->refresh();
        $this->assertTrue($pemula->has_completed_quiz);
        $this->assertSame('The Vitality', $pemula->primary_class);

        // Uji pilih manual
        $responseManual = $this->actingAs($pemula)->post('/onboarding', [
            'mode' => 'manual',
            'primary_class' => 'The Guardian',
        ]);

        $responseManual->assertRedirect(route('skill-trees.show', 'aksi-hijau-sosial'));
        $this->assertSame('The Guardian', $pemula->fresh()->primary_class);
    }

    public function test_daily_checkin_updates_mascot_state_streak_and_prevents_double_points(): void
    {
        $user = User::factory()->create([
            'xp' => 0,
            'level' => 1,
            'primary_class' => 'The Strategist',
            'has_completed_quiz' => true,
        ]);

        $this->seed(LifeSkillSeeder::class);

        // Kemarin sudah check-in agar streak bisa dihitung menjadi 2 hari setelah hari ini check-in
        DailyCheckin::create([
            'user_id' => $user->id,
            'checked_in_date' => Carbon::yesterday()->toDateString(),
            'sleep_ok' => true,
            'finance_ok' => false,
            'green_ok' => false,
            'points_awarded' => 10,
        ]);

        // Sebelum check-in hari ini -> tampilkan maskot waiting
        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('habitree-waiting.jpg')
            ->assertSee('1 Hari Beruntun');

        // Check-in 2 kebiasaan hari ini -> +20 poin tumbuh
        $this->actingAs($user)
            ->post(route('checkins.today.store'), [
                'sleep_ok' => 1,
                'finance_ok' => 1,
                'note' => 'Tidur jam 22:45 dan masak sendiri.',
            ])
            ->assertRedirect();

        $this->assertSame(20, $user->fresh()->xp);

        // Setelah check-in -> tampilkan maskot happy dan streak jadi 2 hari
        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('habitree-happy.jpg')
            ->assertSee('2 Hari Beruntun');

        // Submit ulang dengan 2 kebiasaan yang sama -> tidak menggandakan poin
        $this->actingAs($user)
            ->post(route('checkins.today.store'), [
                'sleep_ok' => 1,
                'finance_ok' => 1,
            ])
            ->assertRedirect();

        $this->assertSame(20, $user->fresh()->xp);

        // Tambah kebiasaan ke-3 di hari yang sama -> hanya selisih +10 poin
        $this->actingAs($user)
            ->post(route('checkins.today.store'), [
                'sleep_ok' => 1,
                'finance_ok' => 1,
                'green_ok' => 1,
            ])
            ->assertRedirect();

        $this->assertSame(30, $user->fresh()->xp);
    }

    public function test_solo_step_submission_enforces_anti_bypass_and_auto_approves_immediately(): void
    {
        Storage::fake('public');
        $this->seed(LifeSkillSeeder::class);

        $pemula = User::where('email', 'pemula@habitree.test')->firstOrFail();
        $pemula->update(['has_completed_quiz' => true, 'primary_class' => 'The Strategist']);

        $tree = SkillTree::where('slug', 'literasi-keuangan')->firstOrFail();
        $node1 = Node::where('skill_tree_id', $tree->id)->where('node_number', 1)->firstOrFail();
        $node2 = Node::where('skill_tree_id', $tree->id)->where('node_number', 2)->firstOrFail();

        // Bypass ke Node 2 sebelum Node 1 selesai harus ditolak 403
        $this->actingAs($pemula)
            ->post(route('submissions.store', $node2), [
                'proof_text' => 'Mencoba bypass langkah terkunci tanpa prasyarat.',
            ])
            ->assertForbidden();

        // Submit Node 1 dengan gambar valid -> langsung APPROVED & mendapat poin
        $file = UploadedFile::fake()->image('bukti.png', 600, 400);
        $this->actingAs($pemula)
            ->post(route('submissions.store', $node1), [
                'proof_text' => 'Saya sudah mencatat semua pengeluaran selama 3 hari terakhir.',
                'proof_image' => $file,
                'shared_to_circle' => 1,
            ])
            ->assertRedirect();

        $submission = Submission::where('user_id', $pemula->id)->where('node_id', $node1->id)->firstOrFail();
        $this->assertSame(Submission::STATUS_APPROVED, $submission->status);
        $this->assertTrue($submission->shared_to_circle);
        $this->assertSame((int) $node1->xp_reward, $pemula->fresh()->xp);
        $this->assertNotNull($submission->proof_image_path);
        Storage::disk('public')->assertExists($submission->proof_image_path);

        // Node 2 kini langsung terbuka dan bisa diselesaikan
        $this->actingAs($pemula)
            ->post(route('submissions.store', $node2), [
                'proof_text' => 'Sudah menyusun alokasi anggaran 50/30/20 bulan ini.',
            ])
            ->assertRedirect();

        $this->assertSame(
            (int) $node1->xp_reward + (int) $node2->xp_reward,
            $pemula->fresh()->xp
        );
    }

    public function test_lingkar_apresiasi_is_open_to_beginners_and_enforces_security_guards(): void
    {
        $this->seed(LifeSkillSeeder::class);

        $pemula = User::where('email', 'pemula@habitree.test')->firstOrFail();
        $pemula->update(['has_completed_quiz' => true]);
        $senior = User::where('email', 'senior@habitree.test')->firstOrFail();

        $tree = SkillTree::where('slug', 'literasi-keuangan')->firstOrFail();
        $node1 = Node::where('skill_tree_id', $tree->id)->where('node_number', 1)->firstOrFail();

        $sharedSubmission = Submission::create([
            'user_id' => $senior->id,
            'node_id' => $node1->id,
            'proof_text' => 'Catatan audit pengeluaran lengkap selama 3 hari.',
            'status' => Submission::STATUS_APPROVED,
            'shared_to_circle' => true,
        ]);

        // 1. Anti self-appreciation -> 403
        $this->actingAs($senior)
            ->post(route('reviews.store', $sharedSubmission), [
                'feedback' => 'Semangat untuk diri sendiri!',
            ])
            ->assertForbidden();

        // 2. Pemula (0 langkah) tetap bisa melihat Lingkar Apresiasi dan memberi apresiasi (+5 poin)
        $this->actingAs($pemula)
            ->get(route('reviews.index'))
            ->assertOk()
            ->assertSee($senior->name);

        $this->actingAs($pemula)
            ->post(route('reviews.store', $sharedSubmission), [
                'feedback' => 'Keren, lanjutkan kebiasaan baiknya!',
            ])
            ->assertRedirect();

        $this->assertSame(5, $pemula->fresh()->xp);

        // 3. Anti double-appreciation -> 403
        $this->actingAs($pemula)
            ->post(route('reviews.store', $sharedSubmission), [
                'feedback' => 'Memberi apresiasi dua kali.',
            ])
            ->assertForbidden();
    }

    public function test_logout_handles_double_post_and_get_cleanly(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/logout')->assertRedirect('/');
        $this->assertGuest();

        $this->post('/logout')->assertRedirect('/');
        $this->get('/logout')->assertRedirect('/');
    }

    public function test_mastered_skill_tree_displays_celebration_banner_and_certificate_access(): void
    {
        $this->seed(LifeSkillSeeder::class);

        $bossReady = User::where('email', 'bossready@habitree.test')->firstOrFail();
        $mentor1 = User::where('email', 'mentor1@habitree.test')->firstOrFail();

        // Boss Challenger (baru 6/7) belum melihat banner tamat dan ditolak 403 di sertifikat
        $this->actingAs($bossReady)
            ->get(route('skill-trees.show', 'literasi-keuangan'))
            ->assertOk()
            ->assertDontSee('Topik Tuntas 7/7');

        $this->actingAs($bossReady)
            ->get(route('profile.certificate', 'literasi-keuangan'))
            ->assertForbidden();

        // Mentor 1 (7/7 tamat) melihat banner perayaan, tombol sertifikat di Jurnal, dan halaman sertifikat 200
        $this->actingAs($mentor1)
            ->get(route('skill-trees.show', 'literasi-keuangan'))
            ->assertOk()
            ->assertSee('Topik Tuntas 7/7')
            ->assertSee('Lihat Sertifikat');

        $this->actingAs($mentor1)
            ->get(route('profile.rpg'))
            ->assertOk()
            ->assertSee('Buka Sertifikat Digital');

        $this->actingAs($mentor1)
            ->get(route('profile.certificate', 'literasi-keuangan'))
            ->assertOk()
            ->assertSee($mentor1->name)
            ->assertSee('Pengelola Keuangan')
            ->assertSee('Sertifikat Penyelesaian Jalur Tumbuh')
            ->assertSee('Cetak / Simpan PDF');
    }
}
