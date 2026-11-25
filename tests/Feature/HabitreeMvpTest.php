<?php

namespace Tests\Feature;

use App\Models\Node;
use App\Models\PeerReview;
use App\Models\SkillTree;
use App\Models\Submission;
use App\Models\User;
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
        $this->assertSame(1, $pemula->level);
        $this->assertFalse($pemula->has_completed_quiz);

        $this->assertSame(750, $sedang->xp);
        $this->assertSame(3, $sedang->level);
        $this->assertSame('The Vitality', $sedang->primary_class);
        $this->assertTrue($sedang->has_completed_quiz);
        $this->assertSame(6, $sedang->submissions()->where('status', Submission::STATUS_APPROVED)->count());

        $this->assertSame(1200, $senior->xp);
        $this->assertSame(4, $senior->level);
        $this->assertTrue($senior->has_completed_quiz);
        $this->assertSame(9, $senior->submissions()->where('status', Submission::STATUS_APPROVED)->count());

        $this->assertSame(3000, $bossReady->xp);
        $this->assertSame(6, $bossReady->level);
        $this->assertSame('The Guardian', $bossReady->primary_class);
        $this->assertTrue($bossReady->has_completed_quiz);
        $this->assertSame(18, $bossReady->submissions()->where('status', Submission::STATUS_APPROVED)->count());

        $mentor1 = User::where('email', 'mentor1@habitree.test')->firstOrFail();
        $mentor2 = User::where('email', 'mentor2@habitree.test')->firstOrFail();

        $this->assertSame(4050, $mentor1->xp);
        $this->assertSame(7, $mentor1->level);
        $this->assertSame(21, $mentor1->submissions()->where('status', Submission::STATUS_APPROVED)->count());

        $this->assertSame(4050, $mentor2->xp);
        $this->assertSame(7, $mentor2->level);
        $this->assertSame(21, $mentor2->submissions()->where('status', Submission::STATUS_APPROVED)->count());
    }

    public function test_public_and_authenticated_mvp_pages_render_without_errors(): void
    {
        $this->seed(LifeSkillSeeder::class);

        $this->get('/')->assertOk()->assertSee('Habitree');
        $this->get('/login')->assertOk()->assertSee('Habitree');
        $this->get('/register')->assertOk()->assertSee('Habitree');

        $pemula = User::where('email', 'pemula@habitree.test')->firstOrFail();
        $senior = User::where('email', 'senior@habitree.test')->firstOrFail();

        // Pemula yang belum kuis diarahkan ke onboarding dari /dashboard
        $this->actingAs($pemula)->get('/dashboard')->assertRedirect(route('onboarding.quiz'));
        $this->actingAs($pemula)->get('/onboarding')->assertOk()->assertSee('Character Creation');

        // Senior langsung dapat membuka skill tree, guild hall, dan profil RPG
        $this->actingAs($senior)->get('/dashboard')->assertOk()->assertSee('Literasi Keuangan');
        $this->actingAs($senior)->get('/guild-hall')->assertOk()->assertSee('Guild Hall');
        $this->actingAs($senior)->get('/profile')->assertOk()->assertSee('Leaderboard Top 10');
    }

    public function test_onboarding_quiz_and_manual_selection_assign_class(): void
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

    public function test_submission_anti_bypass_blocks_locked_node_and_accepts_valid_image_upload(): void
    {
        Storage::fake('public');
        $this->seed(LifeSkillSeeder::class);

        $pemula = User::where('email', 'pemula@habitree.test')->firstOrFail();
        $pemula->update(['has_completed_quiz' => true, 'primary_class' => 'The Strategist']);

        $tree = SkillTree::where('slug', 'literasi-keuangan')->firstOrFail();
        $node1 = Node::where('skill_tree_id', $tree->id)->where('node_number', 1)->firstOrFail();
        $node2 = Node::where('skill_tree_id', $tree->id)->where('node_number', 2)->firstOrFail();

        // Bypass ke Node 2 sebelum Node 1 lulus harus ditolak 403
        $this->actingAs($pemula)
            ->post(route('submissions.store', $node2), [
                'proof_text' => 'Mencoba bypass node terkunci tanpa prasyarat.',
            ])
            ->assertForbidden();

        // Submit Node 1 dengan gambar valid
        $file = UploadedFile::fake()->image('bukti.png', 600, 400);
        $this->actingAs($pemula)
            ->post(route('submissions.store', $node1), [
                'proof_text' => 'Saya sudah mencatat semua pengeluaran selama 3 hari terakhir.',
                'proof_image' => $file,
            ])
            ->assertRedirect();

        $submission = Submission::where('user_id', $pemula->id)->where('node_id', $node1->id)->firstOrFail();
        $this->assertSame(Submission::STATUS_PENDING, $submission->status);
        $this->assertNotNull($submission->proof_image_path);
        Storage::disk('public')->assertExists($submission->proof_image_path);
    }

    public function test_peer_review_security_guards_and_consensus_level_up(): void
    {
        $this->seed(LifeSkillSeeder::class);

        $pemula = User::where('email', 'pemula@habitree.test')->firstOrFail();
        $senior = User::where('email', 'senior@habitree.test')->firstOrFail();

        $reviewer2 = User::factory()->create([
            'xp' => 100,
            'level' => 2,
            'primary_class' => 'The Strategist',
            'has_completed_quiz' => true,
        ]);

        $tree = SkillTree::where('slug', 'literasi-keuangan')->firstOrFail();
        $node1 = Node::where('skill_tree_id', $tree->id)->where('node_number', 1)->firstOrFail();

        // Buat reviewer2 sudah lulus Node 1
        Submission::create([
            'user_id' => $reviewer2->id,
            'node_id' => $node1->id,
            'proof_text' => 'Sudah lulus Node 1.',
            'status' => Submission::STATUS_APPROVED,
        ]);

        // Pemula mengirim bukti Node 1
        $submission = Submission::create([
            'user_id' => $pemula->id,
            'node_id' => $node1->id,
            'proof_text' => 'Catatan audit pengeluaran lengkap selama 3 hari.',
            'status' => Submission::STATUS_PENDING,
        ]);

        // 1. Anti self-review -> 403
        $this->actingAs($pemula)
            ->post(route('reviews.store', $submission), [
                'decision' => PeerReview::DECISION_APPROVE,
                'feedback' => 'Mencoba menilai diri sendiri.',
            ])
            ->assertForbidden();

        // 2. Smart Queue menampilkan submission pemula untuk senior
        $this->actingAs($senior)
            ->get(route('reviews.index'))
            ->assertOk()
            ->assertSee($pemula->name);

        // 3. Approve pertama oleh Senior (+15 XP)
        $this->actingAs($senior)
            ->post(route('reviews.store', $submission), [
                'decision' => PeerReview::DECISION_APPROVE,
                'feedback' => 'Catatan rapi dan kategori jelas!',
            ])
            ->assertRedirect();

        $this->assertSame(1215, $senior->fresh()->xp);
        $this->assertSame(Submission::STATUS_PENDING, $submission->fresh()->status);

        // 4. Anti double-review oleh Senior -> 403
        $this->actingAs($senior)
            ->post(route('reviews.store', $submission), [
                'decision' => PeerReview::DECISION_APPROVE,
                'feedback' => 'Mencoba review dua kali.',
            ])
            ->assertForbidden();

        // 5. Approve kedua oleh Reviewer 2 -> Konsensus 2 Approve, Pemula lulus & naik ke Lv. 2 (100 XP)
        $this->actingAs($reviewer2)
            ->post(route('reviews.store', $submission), [
                'decision' => PeerReview::DECISION_APPROVE,
                'feedback' => 'Mantap, lanjutkan ke Node 2!',
            ])
            ->assertRedirect();

        $this->assertSame(Submission::STATUS_APPROVED, $submission->fresh()->status);
        $this->assertSame(100, $pemula->fresh()->xp);
        $this->assertSame(2, $pemula->fresh()->level);
        $this->assertSame(115, $reviewer2->fresh()->xp);
    }

    public function test_two_rejects_mark_submission_rejected_and_allow_resubmit(): void
    {
        $this->seed(LifeSkillSeeder::class);

        $pemula = User::where('email', 'pemula@habitree.test')->firstOrFail();
        $senior = User::where('email', 'senior@habitree.test')->firstOrFail();
        $reviewer2 = User::factory()->create(['has_completed_quiz' => true]);

        $tree = SkillTree::where('slug', 'literasi-keuangan')->firstOrFail();
        $node1 = Node::where('skill_tree_id', $tree->id)->where('node_number', 1)->firstOrFail();

        Submission::create([
            'user_id' => $reviewer2->id,
            'node_id' => $node1->id,
            'proof_text' => 'Lulus Node 1.',
            'status' => Submission::STATUS_APPROVED,
        ]);

        $submission = Submission::create([
            'user_id' => $pemula->id,
            'node_id' => $node1->id,
            'proof_text' => 'Singkat saja.',
            'status' => Submission::STATUS_PENDING,
        ]);

        $this->actingAs($senior)->post(route('reviews.store', $submission), [
            'decision' => PeerReview::DECISION_REJECT,
            'feedback' => 'Harap lengkapi nominal pengeluaran 3 hari.',
        ])->assertRedirect();

        $this->actingAs($reviewer2)->post(route('reviews.store', $submission), [
            'decision' => PeerReview::DECISION_REJECT,
            'feedback' => 'Belum terlihat daftar kategorinya.',
        ])->assertRedirect();

        $this->assertSame(Submission::STATUS_REJECTED, $submission->fresh()->status);
        $this->assertSame(0, $pemula->fresh()->xp);

        // Resubmit diperbolehkan setelah status rejected
        $this->actingAs($pemula)->post(route('submissions.store', $node1), [
            'proof_text' => 'Revisi lengkap: Hari 1 makan Rp45rb, Hari 2 transport Rp20rb, Hari 3 kopi Rp25rb.',
        ])->assertRedirect();

        $this->assertSame(2, Submission::where('user_id', $pemula->id)->where('node_id', $node1->id)->count());
    }

    public function test_logout_handles_double_post_and_get_cleanly(): void
    {
        $user = User::factory()->create();

        // Logout pertama berhasil dan mengarah ke '/'
        $this->actingAs($user)->post('/logout')->assertRedirect('/');
        $this->assertGuest();

        // Logout kedua saat sudah guest tidak memicu 405 atau loop ke /login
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
            ->assertDontSee('Skill Tree Mastered (7/7)');

        $this->actingAs($bossReady)
            ->get(route('profile.certificate', 'literasi-keuangan'))
            ->assertForbidden();

        // Mentor 1 (7/7 tamat) melihat banner perayaan, tombol sertifikat di profil, dan halaman sertifikat 200
        $this->actingAs($mentor1)
            ->get(route('skill-trees.show', 'literasi-keuangan'))
            ->assertOk()
            ->assertSee('Skill Tree Mastered (7/7)')
            ->assertSee('Rayakan Pencapaian')
            ->assertSee('Lihat Sertifikat');

        $this->actingAs($mentor1)
            ->get(route('profile.rpg'))
            ->assertOk()
            ->assertSee('Lihat Sertifikat');

        $this->actingAs($mentor1)
            ->get(route('profile.certificate', 'literasi-keuangan'))
            ->assertOk()
            ->assertSee($mentor1->name)
            ->assertSee('The Strategist')
            ->assertSee('Rencana Finansial 1 Tahun')
            ->assertSee('Cetak / Simpan PDF');
    }
}
