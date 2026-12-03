<?php

namespace App\Enums;

enum JenjangJabatanEnum: string
{
    public const MINIMUM_QUALIFIED_ASPECTS = 4;

	case AHLI_PERTAMA = 'ahli pertama';
	case AHLI_MUDA = 'ahli muda';
	case AHLI_MADYA = 'ahli madya';
	case AHLI_UTAMA = 'ahli utama';

	// Label panjang untuk Dropdown/Form
    public function label(): string
    {
        return match ($this) {
            self::AHLI_PERTAMA => 'Ahli Pertama',
            self::AHLI_MUDA => 'Ahli Muda',
            self::AHLI_MADYA => 'Ahli Madya',
            self::AHLI_UTAMA => 'Ahli Utama',
        };
    }

    public function level(): int
    {
        return match ($this) {
            self::AHLI_PERTAMA  => 1,
            self::AHLI_MUDA     => 2,
            self::AHLI_MADYA    => 3,
            self::AHLI_UTAMA    => 4,
        };
    }

    public function qualifiedAspectCount(array $assessmentLevels): int
    {
        return count(array_filter(
            $assessmentLevels,
            fn ($level) => is_numeric($level) && (int) $level >= $this->level()
        ));
    }

    public function meetsPassingThreshold(array $assessmentLevels): bool
    {
        return $this->qualifiedAspectCount($assessmentLevels) >= self::MINIMUM_QUALIFIED_ASPECTS;
    }

    public static function levelFromValue(string $value): ?int
    {
        return self::tryFrom($value)?->level();
    }

    public static function options(): array
    {
        $options = [];
        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }
        return $options;
    }
}
