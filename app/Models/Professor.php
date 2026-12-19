<?php

namespace App\Models;

use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Data\QRMatrix;
use chillerlan\QRCode\Output\QRMarkupSVG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Professor extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'academic_rank',
        'qualification',
        'gender',
        'department',
        'qr_url',
    ];

    public const RANKS = [
        'professor'           => 'أستاذ',
        'assistant_professor' => 'أستاذ مساعد',
        'lecturer'            => 'مدرس',
        'assistant_lecturer'  => 'مدرس مساعد',
        'bachelor'            => 'بكالوريوس',
    ];

    public const QUALIFICATIONS = [
        'phd'      => 'دكتور',
        'masters'  => 'ماستر',
        'bachelor' => 'بكالوريوس',
    ];

    public const GENDERS = [
        'male'   => 'ذكر (السيد)',
        'female' => 'أنثى (السيدة)',
    ];

    public const DEPARTMENTS = [
        'شبكات المعلومات',
        'برمجيات',
        'الامن السيبراني',
        'تكنلوجيا الذكاء الاصطناعي',
    ];

    public const TEMPLATES = [
        'word_blue'        => 'نموذج لوحة',
        'badge_horizontal' => 'نموذج باج أفقي',
        'badge_vertical'   => 'نموذج باج عمودي',
    ];

    public function scopeOrderedByRankAndName($query)
    {
        return $query->orderByRaw("
            CASE academic_rank
                WHEN 'professor' THEN 1
                WHEN 'assistant_professor' THEN 2
                WHEN 'lecturer' THEN 3
                WHEN 'assistant_lecturer' THEN 4
                WHEN 'bachelor' THEN 5
                ELSE 6
            END ASC
        ")->orderBy('name', 'asc');
    }

    public function getRankLabelAttribute(): string
    {
        return self::RANKS[$this->academic_rank] ?? $this->academic_rank;
    }

    public function getQualificationLabelAttribute(): string
    {
        return self::QUALIFICATIONS[$this->qualification] ?? $this->qualification;
    }

    /**
     * Get the Arabic academic title abbreviation (e.g. أ.د, أ.م.د, أ.م, م.د, م., م.م, السيد, السيدة).
     */
    public function getAbbreviationAttribute(): string
    {
        if ($this->qualification === 'bachelor' || $this->academic_rank === 'bachelor') {
            return $this->gender === 'female' ? 'السيدة' : 'السيد';
        }

        return match ($this->academic_rank . ':' . $this->qualification) {
            'professor:phd'             => 'أ.د',
            'professor:masters'         => 'أ.',
            'assistant_professor:phd'     => 'أ.م.د',
            'assistant_professor:masters' => 'أ.م',
            'lecturer:phd'              => 'م.د',
            'lecturer:masters'          => 'م.',
            'assistant_lecturer:phd'    => 'م.م.د',
            'assistant_lecturer:masters'=> 'م.م',
            default                     => '',
        };
    }

    public function getFullTitleAttribute(): string
    {
        return trim($this->abbreviation . ' ' . $this->name);
    }

    public function hasQrUrl(): bool
    {
        return !empty(trim((string) $this->qr_url));
    }

    /**
     * Generate an inline SVG QR code for the professor's URL in the given hex color.
     */
    public function renderQrSvg(string $color = '#3B6CC4', int|float $size = 180, string $unit = 'px', ?int $eccLevel = null): string
    {
        $content = $this->hasQrUrl() ? $this->qr_url : route('professors.show-placeholder', $this->id);

        $options = new QROptions([
            'outputInterface'     => QRMarkupSVG::class,
            'eccLevel'            => $eccLevel ?? EccLevel::M,
            'scale'               => 5,
            'addQuietzone'        => true,
            'quietzoneSize'       => 1,
            'svgUseCssProperties' => false,
            'drawLightModules'    => false,
            'outputBase64'        => false,
            'moduleValues'        => [
                QRMatrix::M_DATA_DARK   => $color,
                QRMatrix::M_FINDER_DARK => $color,
                QRMatrix::M_FINDER_DOT  => $color,
                QRMatrix::M_ALIGNMENT_DARK => $color,
                QRMatrix::M_TIMING_DARK => $color,
                QRMatrix::M_FORMAT_DARK => $color,
                QRMatrix::M_VERSION_DARK => $color,
                QRMatrix::M_DARKMODULE  => $color,
            ],
        ]);

        $svg = (new QRCode($options))->render($content);

        // Ensure single explicit width/height with chosen unit (px or mm)
        return preg_replace(
            '/<svg\s+/',
            '<svg style="width:' . $size . $unit . ';height:' . $size . $unit . ';max-width:100%;display:block;" ',
            $svg,
            1
        );
    }
}
