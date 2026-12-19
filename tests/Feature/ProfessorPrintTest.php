<?php

namespace Tests\Feature;

use App\Models\Professor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfessorPrintTest extends TestCase
{
    use RefreshDatabase;

    public function test_professor_abbreviation_and_full_title(): void
    {
        $p1 = new Professor(['name' => 'أحمد علي', 'academic_rank' => 'professor', 'qualification' => 'phd']);
        $p2 = new Professor(['name' => 'سارة حسن', 'academic_rank' => 'assistant_professor', 'qualification' => 'phd']);
        $p3 = new Professor(['name' => 'محمد كريم', 'academic_rank' => 'lecturer', 'qualification' => 'masters']);
        $p4 = new Professor(['name' => 'زينب عادل', 'academic_rank' => 'assistant_lecturer', 'qualification' => 'masters']);
        $p5 = new Professor(['name' => 'علي كريم', 'academic_rank' => 'bachelor', 'qualification' => 'bachelor', 'gender' => 'male']);
        $p6 = new Professor(['name' => 'نور الهدى', 'academic_rank' => 'bachelor', 'qualification' => 'bachelor', 'gender' => 'female']);

        $this->assertSame('أ.د', $p1->abbreviation);
        $this->assertSame('أ.د أحمد علي', $p1->full_title);
        $this->assertSame('أ.م.د', $p2->abbreviation);
        $this->assertSame('م.', $p3->abbreviation);
        $this->assertSame('م.م', $p4->abbreviation);
        $this->assertSame('السيد', $p5->abbreviation);
        $this->assertSame('السيد علي كريم', $p5->full_title);
        $this->assertSame('السيدة', $p6->abbreviation);
        $this->assertSame('السيدة نور الهدى', $p6->full_title);
    }

    public function test_print_all_without_ids_returns_all_professors(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            Professor::create([
                'name'          => "تدريسي {$i}",
                'academic_rank' => 'lecturer',
                'qualification' => 'phd',
                'department'    => 'برمجيات',
                'qr_url'        => "https://example.com/{$i}",
            ]);
        }

        $response = $this->get(route('professors.print', [
            'per_page' => 4,
            'template' => 'word_blue',
        ]));

        $response->assertOk();
        $response->assertViewHas('professors', fn ($profs) => $profs->count() === 10);
    }

    public function test_badge_template_auto_calculates_per_page(): void
    {
        $response = $this->get(route('professors.print', [
            'template'   => 'badge_horizontal',
            'paper_size' => 'a4',
            'badge_size' => '90x55',
        ]));

        $response->assertOk();
        $response->assertViewHas('effectivePerPage', 8);
    }
}

