<?php

namespace Tests\Feature;

use App\Models\Professor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfessorBarcodeTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_and_can_authenticate(): void
    {
        $this->seed();

        $this->get('/')->assertRedirect('/professors');
        $this->get('/professors')->assertRedirect('/login');
        $this->get('/login')->assertOk()->assertSee('نظام باركود التدريسيين');

        $response = $this->post('/login', [
            'email' => 'admin@system.com',
            'password' => 'password',
        ]);

        $response->assertRedirect('/professors');
        $this->assertAuthenticated();
    }

    public function test_seeded_professors_and_qr_generation_work(): void
    {
        $this->seed();
        $user = User::where('email', 'admin@system.com')->firstOrFail();

        $this->assertEquals(90, Professor::count());

        $this->actingAs($user)
            ->get('/professors')
            ->assertOk()
            ->assertSee('أبرار سعد كاظم')
            ->assertSee('<svg', false);
    }

    public function test_crud_and_url_update_and_print_templates(): void
    {
        $this->seed();
        $user = User::where('email', 'admin@system.com')->firstOrFail();

        $this->actingAs($user)->post('/professors', [
            'name' => 'علي كريم حسن',
            'academic_rank' => 'assistant_professor',
            'qualification' => 'phd',
            'department' => 'علوم الحاسوب',
            'qr_url' => 'https://example.com/ali',
        ])->assertRedirect('/professors');

        $prof = Professor::where('name', 'علي كريم حسن')->firstOrFail();
        $this->assertEquals('أ.م.د', $prof->abbreviation);
        $this->assertEquals('أ.م.د علي كريم حسن', $prof->full_title);

        $this->actingAs($user)->patchJson("/professors/{$prof->id}/url", [
            'qr_url' => 'https://university.edu/ali-karim',
        ])->assertOk()->assertJson(['ok' => true]);

        foreach ([4, 5, 6] as $perPage) {
            foreach (['word_blue', 'navy_gold', 'modern_minimal', 'emerald_frame', 'horizontal_id'] as $tpl) {
                $this->actingAs($user)
                    ->get("/print?ids={$prof->id}&per_page={$perPage}&template={$tpl}")
                    ->assertOk()
                    ->assertSee('أ.م.د علي كريم حسن')
                    ->assertSee('<svg', false);
            }
        }
    }
}

