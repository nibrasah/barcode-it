<?php

namespace Database\Seeders;

use App\Models\Professor;
use Illuminate\Database\Seeder;

class ProfessorSeeder extends Seeder
{
    public function run(): void
    {
        $professors = [
            ['name' => 'أبرار سعد كاظم', 'academic_rank' => 'assistant_lecturer', 'qualification' => 'masters'],
            ['name' => 'أنوار جعفر موسى', 'academic_rank' => 'lecturer', 'qualification' => 'masters'],
            ['name' => 'وفاء محمد سعيد', 'academic_rank' => 'professor', 'qualification' => 'phd'],
            ['name' => 'هدى ناجي نواف', 'academic_rank' => 'professor', 'qualification' => 'phd'],
            ['name' => 'مهدي صالح المحنة', 'academic_rank' => 'professor', 'qualification' => 'phd'],
            ['name' => 'حسين عبد الوصي', 'academic_rank' => 'lecturer', 'qualification' => 'phd'],
            ['name' => 'أحمد خلفة عبيد', 'academic_rank' => 'professor', 'qualification' => 'phd'],
            ['name' => 'حسين علي أسماعيل', 'academic_rank' => 'lecturer', 'qualification' => 'phd'],
            ['name' => 'طيف علاء حمدي', 'academic_rank' => 'lecturer', 'qualification' => 'phd'],
            ['name' => 'الآء شوقي جابر', 'academic_rank' => 'lecturer', 'qualification' => 'phd'],
            ['name' => 'صبا محمد حسين', 'academic_rank' => 'assistant_professor', 'qualification' => 'phd'],
            ['name' => 'أيمان صالح الشمري', 'academic_rank' => 'professor', 'qualification' => 'phd'],
            ['name' => 'رؤى صفاء حسين', 'academic_rank' => 'lecturer', 'qualification' => 'phd'],
            ['name' => 'سرى جاسم محمد', 'academic_rank' => 'lecturer', 'qualification' => 'phd'],
            ['name' => 'فريال جاسم الحميداوي', 'academic_rank' => 'assistant_professor', 'qualification' => 'masters'],
            ['name' => 'محمد خضير مهدي', 'academic_rank' => 'assistant_lecturer', 'qualification' => 'masters'],
            ['name' => 'حيدر فارس ناجي', 'academic_rank' => 'lecturer', 'qualification' => 'phd'],
            ['name' => 'مؤيد نجم عبد الله', 'academic_rank' => 'lecturer', 'qualification' => 'phd'],
            ['name' => 'صفا سعد المرعب', 'academic_rank' => 'assistant_professor', 'qualification' => 'phd'],
            ['name' => 'حيدر كاظم زغير', 'academic_rank' => 'assistant_professor', 'qualification' => 'phd'],
            ['name' => 'سمراء عدنان الاسدي', 'academic_rank' => 'lecturer', 'qualification' => 'phd'],
            ['name' => 'سعاد عبد الاله عبد', 'academic_rank' => 'assistant_professor', 'qualification' => 'phd'],
            ['name' => 'سرى زكي ناجي', 'academic_rank' => 'assistant_professor', 'qualification' => 'phd'],
            ['name' => 'هبة أمير جابر', 'academic_rank' => 'lecturer', 'qualification' => 'masters'],
            ['name' => 'حوراء عبد الكاظم', 'academic_rank' => 'assistant_lecturer', 'qualification' => 'masters'],
            ['name' => 'بشار حامد تاج الدين', 'academic_rank' => 'assistant_lecturer', 'qualification' => 'masters'],
            ['name' => 'غفران عبد الأمير حسين', 'academic_rank' => 'lecturer', 'qualification' => 'phd'],
            ['name' => 'رشا حسين جودة', 'academic_rank' => 'lecturer', 'qualification' => 'phd'],
            ['name' => 'حسن عبد الأمير حسن', 'academic_rank' => 'assistant_lecturer', 'qualification' => 'masters'],
            ['name' => 'كرار عمران رضا', 'academic_rank' => 'assistant_lecturer', 'qualification' => 'masters'],
            ['name' => 'طارق علوان كاظم', 'academic_rank' => 'assistant_professor', 'qualification' => 'phd'],
            ['name' => 'أحمد حبيب سعيد', 'academic_rank' => 'assistant_professor', 'qualification' => 'phd'],
            ['name' => 'صفاء عبيس مهدي', 'academic_rank' => 'professor', 'qualification' => 'phd'],
            ['name' => 'خلدون حسن الحسيني', 'academic_rank' => 'lecturer', 'qualification' => 'phd'],
            ['name' => 'أمير الحق صاحب عادل', 'academic_rank' => 'lecturer', 'qualification' => 'phd'],
            ['name' => 'خولة كاظم محمد', 'academic_rank' => 'assistant_professor', 'qualification' => 'phd'],
            ['name' => 'نور فاضل حسين', 'academic_rank' => 'lecturer', 'qualification' => 'phd'],
            ['name' => 'أيمان كاظم عبود', 'academic_rank' => 'lecturer', 'qualification' => 'phd'],
            ['name' => 'هبة محمد جعفر', 'academic_rank' => 'lecturer', 'qualification' => 'phd'],
            ['name' => 'شهلاء عبد الكاظم هادي', 'academic_rank' => 'assistant_professor', 'qualification' => 'masters'],
            ['name' => 'محمد أبراهيم كريم', 'academic_rank' => 'lecturer', 'qualification' => 'phd'],
            ['name' => 'حارث عباس كاظم', 'academic_rank' => 'assistant_lecturer', 'qualification' => 'masters'],
            ['name' => 'مازن كاظم حميد', 'academic_rank' => 'lecturer', 'qualification' => 'phd'],
            ['name' => 'علاء الدين عباس عبد', 'academic_rank' => 'assistant_professor', 'qualification' => 'phd'],
            ['name' => 'رائد غازي حميد', 'academic_rank' => 'lecturer', 'qualification' => 'phd'],
            ['name' => 'جورج أسكندر حسين', 'academic_rank' => 'lecturer', 'qualification' => 'phd'],
            ['name' => 'أحمد مهدي محمد سعيد', 'academic_rank' => 'assistant_professor', 'qualification' => 'phd'],
            ['name' => 'الحارث عبد الكريم عبد الله', 'academic_rank' => 'professor', 'qualification' => 'phd'],
            ['name' => 'شهد أحمد حسين', 'academic_rank' => 'assistant_lecturer', 'qualification' => 'masters'],
            ['name' => 'نور رزاق عبيد', 'academic_rank' => 'assistant_lecturer', 'qualification' => 'masters'],
            ['name' => 'سؤدد صفاء مهدي', 'academic_rank' => 'lecturer', 'qualification' => 'phd'],
            ['name' => 'نوفل تركي عبيس', 'academic_rank' => 'assistant_professor', 'qualification' => 'phd'],
            ['name' => 'محمد جواد كاظم', 'academic_rank' => 'lecturer', 'qualification' => 'phd'],
            ['name' => 'حسنين يعرب محمد', 'academic_rank' => 'lecturer', 'qualification' => 'phd'],
            ['name' => 'وسام سمير بهيه', 'academic_rank' => 'professor', 'qualification' => 'phd'],
            ['name' => 'علاء عبد الحسين مهدي', 'academic_rank' => 'assistant_lecturer', 'qualification' => 'masters'],
            ['name' => 'علي زهير كنيش', 'academic_rank' => 'assistant_lecturer', 'qualification' => 'masters'],
            ['name' => 'علاء حمود عبد', 'academic_rank' => 'lecturer', 'qualification' => 'phd'],
            ['name' => 'مرتضى داوّد محمد علي', 'academic_rank' => 'lecturer', 'qualification' => 'phd'],
            ['name' => 'حسن حليم الرهيمي', 'academic_rank' => 'assistant_professor', 'qualification' => 'phd'],
            ['name' => 'سعد طالب الجبوري', 'academic_rank' => 'professor', 'qualification' => 'phd'],
            ['name' => 'غسق بهاء عبد الحسين', 'academic_rank' => 'assistant_lecturer', 'qualification' => 'masters'],
            ['name' => 'سندس فراس جبار', 'academic_rank' => 'assistant_lecturer', 'qualification' => 'masters'],
            ['name' => 'سارة عبد الرضا عبد', 'academic_rank' => 'assistant_lecturer', 'qualification' => 'masters'],
            ['name' => 'صفا رضا جاسم', 'academic_rank' => 'lecturer', 'qualification' => 'phd'],
            ['name' => 'سارة كاظم أدريس', 'academic_rank' => 'assistant_lecturer', 'qualification' => 'masters'],
            ['name' => 'أسراء صالح كامل', 'academic_rank' => 'assistant_lecturer', 'qualification' => 'masters'],
            ['name' => 'نادية علي عباس', 'academic_rank' => 'assistant_lecturer', 'qualification' => 'masters'],
            ['name' => 'زهراء عدنان فاضل', 'academic_rank' => 'lecturer', 'qualification' => 'masters'],
            ['name' => 'هبة راشد عطيه', 'academic_rank' => 'assistant_lecturer', 'qualification' => 'masters'],
            ['name' => 'شهد سليم خضير', 'academic_rank' => 'assistant_lecturer', 'qualification' => 'masters'],
            ['name' => 'فرح علاء عبد الحسين', 'academic_rank' => 'assistant_lecturer', 'qualification' => 'masters'],
            ['name' => 'علا علي عبيد', 'academic_rank' => 'assistant_lecturer', 'qualification' => 'masters'],
            ['name' => 'محمد حسين جواد', 'academic_rank' => 'lecturer', 'qualification' => 'phd'],
            ['name' => 'مهند محمد الياسري', 'academic_rank' => 'lecturer', 'qualification' => 'phd'],
            ['name' => 'وضاح رزوقي بيعي', 'academic_rank' => 'assistant_professor', 'qualification' => 'phd'],
            ['name' => 'حازم جليل الموسوي', 'academic_rank' => 'lecturer', 'qualification' => 'phd'],
            ['name' => 'أمير كاظم هادي', 'academic_rank' => 'assistant_professor', 'qualification' => 'phd'],
            ['name' => 'حوراء شريف حمزة', 'academic_rank' => 'lecturer', 'qualification' => 'phd'],
            ['name' => 'نداء عبد المحسن عباس', 'academic_rank' => 'professor', 'qualification' => 'phd'],
            ['name' => 'زينب سلام عبد الشهيد', 'academic_rank' => 'assistant_lecturer', 'qualification' => 'masters'],
            ['name' => 'دعاء عايد محمد', 'academic_rank' => 'assistant_lecturer', 'qualification' => 'masters'],
            ['name' => 'زهراء مازن بهلول', 'academic_rank' => 'assistant_lecturer', 'qualification' => 'masters'],
            ['name' => 'زهراء سلمان شكير', 'academic_rank' => 'assistant_lecturer', 'qualification' => 'masters'],
            ['name' => 'محسن بسيم محسن', 'academic_rank' => 'assistant_lecturer', 'qualification' => 'masters'],
            ['name' => 'علي هادي حسن', 'academic_rank' => 'professor', 'qualification' => 'phd'],
            ['name' => 'فائز علي راشد الحمد', 'academic_rank' => 'professor', 'qualification' => 'phd'],
            ['name' => 'ستار بدر سدخان', 'academic_rank' => 'professor', 'qualification' => 'phd'],
            ['name' => 'توفيق عبد الخالق الأسدي', 'academic_rank' => 'professor', 'qualification' => 'phd'],
            ['name' => 'أسراء هادي الشمري', 'academic_rank' => 'professor', 'qualification' => 'phd'],
        ];

        foreach ($professors as $prof) {
            Professor::firstOrCreate(
                ['name' => $prof['name']],
                [
                    'academic_rank' => $prof['academic_rank'],
                    'qualification' => $prof['qualification'],
                ]
            );
        }
    }
}

