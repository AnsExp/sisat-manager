<?php

namespace App\Enums;

use App\Models\Company;
use DomainException;

enum CompanyCategory
{
    case CATEGORY_I;
    case CATEGORY_II;
    case CATEGORY_III;
    case CATEGORY_IV;
    case CATEGORY_V;

    public function label()
    {
        return match ($this) {
            self::CATEGORY_I => 'Categoría I',
            self::CATEGORY_II => 'Categoría II',
            self::CATEGORY_III => 'Categoría III',
            self::CATEGORY_IV => 'Categoría IV',
            self::CATEGORY_V => 'Categoría V',
            default => 'Sin Especificar',
        };
    }

    public function capital()
    {
        return match ($this) {
            self::CATEGORY_I => 'I',
            self::CATEGORY_II => 'II',
            self::CATEGORY_III => 'III',
            self::CATEGORY_IV => 'IV',
            self::CATEGORY_V => 'V',
            default => 'Sin Especificar',
        };
    }

    public static function fromCompany(Company $company)
    {
        $employeesCount = $company->employees()->count();
        $riskLevel = $company->ciiu?->level;

        $isMediumOrHigh = \in_array($riskLevel, [RiskLevel::MEDIUM, RiskLevel::HIGH], true);

        return match (true) {
            $employeesCount >= 1 && $employeesCount <= 24 && $isMediumOrHigh => self::CATEGORY_I,
            $employeesCount >= 25 && $employeesCount <= 49 && $isMediumOrHigh => self::CATEGORY_II,
            $employeesCount >= 50 && $employeesCount <= 99 => self::CATEGORY_III,
            $employeesCount >= 100 && $employeesCount <= 199 => self::CATEGORY_IV,
            $employeesCount >= 200 => self::CATEGORY_V,
            default => null,
            // default => throw new DomainException("La empresa {$company->name} no contempla en ninguna categoría."),
        };
    }
}
