<?php

namespace App\Modules;

use App\Models\Company;
use App\Models\SisatActivity;
use App\Support\Boards\Board;
use App\Support\Boards\BoardProgress;
use Illuminate\Support\Str;

class ActivityCalculator
{
    /** @var array<string, float> */
    private static array $calculateCache = [];

    /**
     * Vacía la caché estática (pruebas o procesos de larga duración).
     */
    public static function flush(): void
    {
        self::$calculateCache = [];
    }

    public static function calculate(Company $company, SisatActivity $activity): float
    {
        return 0.7;
        $moduleCode = Str::studly($activity->module->slug);
        $activityCode = Str::studly($activity->slug);
        $cacheKey = $company->getKey().':'.$moduleCode.'-'.$activityCode;

        if (\array_key_exists($cacheKey, self::$calculateCache)) {
            return self::$calculateCache[$cacheKey];
        }

        $class = "App\\Modules\\{$moduleCode}\\{$activityCode}";

        if (! class_exists($class) && Board::has($activity)) {
            return self::$calculateCache[$cacheKey] = BoardProgress::calculate($company, $activity);
        }

        if (! class_exists($class)) {
            return self::$calculateCache[$cacheKey] = (float) (new DefaultCalculate)->calculate($company, $activity);
        }

        $item = new $class;

        if ($item instanceof ActivityItem) {
            return self::$calculateCache[$cacheKey] = (float) $item->calculate($company, $activity);
        }

        return self::$calculateCache[$cacheKey] = 0.0;
    }
}
