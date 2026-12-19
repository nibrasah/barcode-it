<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Professor;
use chillerlan\QRCode\Common\EccLevel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfessorController extends Controller
{
    public function index(Request $request): View
    {
        $query = Professor::query();

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('department', 'like', "%{$search}%")
                  ->orWhere('qr_url', 'like', "%{$search}%");
            });
        }

        if ($rank = $request->input('academic_rank')) {
            $query->where('academic_rank', $rank);
        }

        if ($qual = $request->input('qualification')) {
            $query->where('qualification', $qual);
        }

        if ($dept = $request->input('department')) {
            $query->where('department', $dept);
        }

        if ($request->input('url_status') === 'with_url') {
            $query->whereNotNull('qr_url')->where('qr_url', '!=', '');
        } elseif ($request->input('url_status') === 'without_url') {
            $query->where(function ($q) {
                $q->whereNull('qr_url')->orWhere('qr_url', '');
            });
        }

        $professors = $query->orderedByRankAndName()->get();
        $departments = Department::orderBy('id')->get();
        $departmentCounts = Professor::selectRaw('department, COUNT(*) as total')
            ->whereNotNull('department')
            ->groupBy('department')
            ->pluck('total', 'department');

        $stats = [
            'total'     => Professor::count(),
            'with_url'  => Professor::whereNotNull('qr_url')->where('qr_url', '!=', '')->count(),
            'phd'       => Professor::where('qualification', 'phd')->count(),
            'masters'   => Professor::where('qualification', 'masters')->count(),
            'bachelors' => Professor::where('qualification', 'bachelor')->count(),
        ];

        return view('professors.index', compact('professors', 'departments', 'departmentCounts', 'stats'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProfessor($request);
        Professor::create($validated);

        return redirect()->route('professors.index')
            ->with('success', 'تمت إضافة التدريسي بنجاح.');
    }

    public function update(Request $request, Professor $professor): RedirectResponse
    {
        $validated = $this->validateProfessor($request);
        $professor->update($validated);

        return redirect()->route('professors.index')
            ->with('success', 'تم تحديث بيانات التدريسي بنجاح.');
    }

    public function updateUrl(Request $request, Professor $professor): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'qr_url' => ['nullable', 'url', 'max:1000'],
        ], [
            'qr_url.url' => 'يرجى إدخال رابط صحيح يبدأ بـ http:// أو https://',
        ]);

        $professor->update(['qr_url' => $validated['qr_url'] ?: null]);

        if ($request->expectsJson()) {
            return response()->json([
                'ok'      => true,
                'qr_url'  => $professor->qr_url,
                'qr_svg'  => $professor->hasQrUrl()
                    ? $professor->renderQrSvg('#3B6CC4', 44)
                    : '<span class="qr-missing-thumb">بدون رابط</span>',
                'message' => 'تم حفظ الرابط بنجاح',
            ]);
        }

        return redirect()->back()->with('success', 'تم حفظ رابط الباركود بنجاح.');
    }

    public function updateDepartment(Request $request, Professor $professor): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'department' => ['nullable', 'string', Rule::exists('departments', 'name')],
        ]);

        $professor->update(['department' => $validated['department'] ?: null]);

        if ($request->expectsJson()) {
            return response()->json([
                'ok'         => true,
                'department' => $professor->department,
                'message'    => 'تم حفظ القسم بنجاح',
            ]);
        }

        return redirect()->back()->with('success', 'تم تحديث القسم بنجاح.');
    }

    public function destroy(Professor $professor): RedirectResponse
    {
        $professor->delete();

        return redirect()->route('professors.index')
            ->with('success', 'تم حذف التدريسي من النظام.');
    }

    public function printPreview(Request $request): View
    {
        $paperSize = strtolower((string) $request->input('paper_size', 'a3'));
        if (!in_array($paperSize, ['a4', 'a4_landscape', 'a3'], true)) {
            $paperSize = 'a3';
        }

        $templates = Professor::TEMPLATES;

        $template = $request->input('template', 'word_blue');
        if (!array_key_exists($template, $templates)) {
            $template = 'word_blue';
        }

        $badgeSizes = config('barcode.badge_sizes');
        $badgeSize = (string) $request->input('badge_size', '90x55');
        if (!array_key_exists($badgeSize, $badgeSizes)) {
            $badgeSize = '90x55';
        }

        $badgeRoleColors = config('barcode.badge_role_colors');
        $badgeRole = trim((string) $request->input('badge_role', ''));
        $badgeRoleColor = (string) $request->input('badge_role_color', '#1e3a8a');
        if (!array_key_exists($badgeRoleColor, $badgeRoleColors)) {
            $badgeRoleColor = '#1e3a8a';
        }

        $perPage = (int) $request->input('per_page', 5);
        if (!in_array($perPage, [1, 2, 3, 4, 5, 6, 7, 8], true)) {
            $perPage = 5;
        }
        if ($paperSize === 'a4_landscape' && $template === 'word_blue') {
            $perPage = 1;
        }

        // Auto-calculate optimal cards per page for fixed-size transparent badges
        $effectivePerPage = $perPage;
        if ($template !== 'word_blue') {
            $dim = $badgeSizes[$badgeSize];
            $cardW = $template === 'badge_horizontal' ? $dim['w'] : $dim['h'];
            $cardH = $template === 'badge_horizontal' ? $dim['h'] : $dim['w'];
            $sheetW = match ($paperSize) {
                'a3'           => 277,
                'a4_landscape' => 277,
                default        => 190,
            };
            $sheetH = match ($paperSize) {
                'a3'           => 396,
                'a4_landscape' => 190,
                default        => 277,
            };
            $cols = max(1, (int) floor(($sheetW + 6) / ($cardW + 6)));
            $rows = max(1, (int) floor(($sheetH + 6) / ($cardH + 6)));
            $effectivePerPage = $cols * $rows;
        }

        $idsParam = $request->input('ids', []);
        if (is_string($idsParam)) {
            $idsParam = array_values(array_filter(explode(',', $idsParam)));
        }

        $allProfessors = Professor::orderedByRankAndName()->get();

        if (!empty($idsParam)) {
            $professorsById = $allProfessors->whereIn('id', $idsParam)->keyBy('id');
            $professors = collect($idsParam)
                ->map(fn ($id) => $professorsById->get((int) $id))
                ->filter()
                ->values();
        } else {
            $professors = $allProfessors;
        }

        $qrCenterText = $request->has('qr_center_text')
            ? trim((string) $request->input('qr_center_text', ''))
            : (string) config('barcode.college_name', '');
        $eventName    = trim((string) $request->input('event_name', ''));
        $eventDetails = trim((string) $request->input('event_details', ''));
        $showQr       = $request->boolean('show_qr', true);

        // Door board QR has no center text (EccLevel::M); badges also use EccLevel::M for crisp scanning
        $eccLevel = EccLevel::M;

        $badgeLogos = array_values(array_filter(
            session('badge_logos', []),
            fn ($path) => is_string($path) && file_exists(public_path(ltrim($path, '/')))
        ));

        $missingUrlCount = $professors->filter(fn (Professor $p) => !$p->hasQrUrl())->count();
        $pages = $professors->chunk($effectivePerPage);

        return view('professors.print', compact(
            'professors',
            'allProfessors',
            'pages',
            'perPage',
            'effectivePerPage',
            'paperSize',
            'template',
            'templates',
            'badgeSizes',
            'badgeSize',
            'badgeRoleColors',
            'badgeRole',
            'badgeRoleColor',
            'qrCenterText',
            'eventName',
            'eventDetails',
            'showQr',
            'eccLevel',
            'badgeLogos',
            'missingUrlCount'
        ));
    }

    public function uploadBadgeLogos(Request $request): JsonResponse
    {
        $request->validate([
            'logos'   => ['required', 'array', 'max:6'],
            'logos.*' => ['required', 'image', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
        ], [
            'logos.required' => 'يرجى اختيار صورة واحدة على الأقل.',
            'logos.*.image'  => 'يجب أن تكون جميع الملفات صوراً صالحة.',
            'logos.*.max'    => 'الحد الأقصى لحجم كل شعار هو 2 ميجابايت.',
        ]);

        $dir = public_path('uploads/badge-logos');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        // Remove previous session logos from disk
        foreach (session('badge_logos', []) as $oldPath) {
            $full = public_path(ltrim((string) $oldPath, '/'));
            if (is_file($full)) {
                @unlink($full);
            }
        }

        $storedUrls = [];
        foreach ($request->file('logos', []) as $file) {
            $filename = uniqid('logo_', true) . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $storedUrls[] = '/uploads/badge-logos/' . $filename;
        }

        session(['badge_logos' => $storedUrls]);

        return response()->json([
            'ok'    => true,
            'logos' => $storedUrls,
        ]);
    }

    public function clearBadgeLogos(): JsonResponse
    {
        foreach (session('badge_logos', []) as $oldPath) {
            $full = public_path(ltrim((string) $oldPath, '/'));
            if (is_file($full)) {
                @unlink($full);
            }
        }
        session()->forget('badge_logos');

        return response()->json(['ok' => true, 'logos' => []]);
    }

    private function validateProfessor(Request $request): array
    {
        $validated = $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'academic_rank' => ['required', Rule::in(array_keys(Professor::RANKS))],
            'qualification' => ['required', Rule::in(array_keys(Professor::QUALIFICATIONS))],
            'gender'        => ['nullable', Rule::in(array_keys(Professor::GENDERS))],
            'department'    => ['nullable', 'string', Rule::exists('departments', 'name')],
            'qr_url'        => ['nullable', 'url', 'max:1000'],
        ], [
            'name.required'          => 'يرجى إدخال اسم التدريسي',
            'academic_rank.required' => 'يرجى اختيار الدرجة العلمية',
            'qualification.required' => 'يرجى اختيار التخصص (دكتور / ماستر / بكالوريوس)',
            'department.exists'      => 'يرجى اختيار قسم صحيح من القائمة',
            'qr_url.url'             => 'يرجى إدخال رابط صحيح يبدأ بـ http:// أو https://',
        ]);

        $validated['gender'] = $validated['gender'] ?? 'male';
        if ($validated['qualification'] === 'bachelor') {
            $validated['academic_rank'] = 'bachelor';
        }

        return $validated;
    }
}

