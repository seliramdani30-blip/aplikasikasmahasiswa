<?php

namespace App\Models;

use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;

class CashSetting extends Model
{
    protected $fillable = [
        'active_period_type',
        'active_period_key',
        'active_period_label',
        'default_dues_amount',
    ];

    protected $casts = [
        'default_dues_amount' => 'integer',
    ];

    public static function current(): self
    {
        $now = Carbon::now();
        $setting = self::query()->first();

        if ($setting) {
            if ($setting->active_period_type !== 'weekly' || !preg_match('/^\d{4}-W\d{2}$/', $setting->active_period_key)) {
                $weekInfo = self::weekInfoFromDate($now);
                $setting->update([
                    'active_period_type' => 'weekly',
                    'active_period_key' => $weekInfo['key'],
                    'active_period_label' => $weekInfo['label'],
                ]);
            }

            return $setting;
        }

        $weekInfo = self::weekInfoFromDate($now);

        return self::create([
            'active_period_type' => 'weekly',
            'active_period_key' => $weekInfo['key'],
            'active_period_label' => $weekInfo['label'],
            'default_dues_amount' => 20000,
        ]);
    }

    public static function weekInfoFromDate(Carbon $date): array
    {
        $start = $date->copy()->startOfWeek(CarbonInterface::MONDAY);
        $end = $date->copy()->endOfWeek(CarbonInterface::SUNDAY);

        $monthsShort = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        $midWeek = $start->copy()->addDays(3);
        $midMonth = $monthsShort[(int) $midWeek->format('n')] ?? $midWeek->format('M');
        $startMonth = $monthsShort[(int) $start->format('n')] ?? $start->format('M');
        $endMonth = $monthsShort[(int) $end->format('n')] ?? $end->format('M');

        $rangeText = $startMonth === $endMonth
            ? $start->format('d') . '–' . $end->format('d') . ' ' . $endMonth
            : $start->format('d') . ' ' . $startMonth . '–' . $end->format('d') . ' ' . $endMonth;

        $weekOfMonth = (int) ceil($midWeek->day / 7);

        return [
            'key' => $start->format('o-\WW'),
            'label' => "Minggu ke-{$weekOfMonth} {$midMonth} {$midWeek->format('Y')} ({$rangeText})",
            'start' => $start,
            'end' => $end,
        ];
    }

    public static function weekInfoFromKey(string $weekKey): array
    {
        if (preg_match('/^(\d{4})-W(\d{2})$/', $weekKey, $matches)) {
            $date = Carbon::now()->setISODate((int) $matches[1], (int) $matches[2], 1);

            return self::weekInfoFromDate($date);
        }

        return self::weekInfoFromDate(Carbon::now());
    }

    public static function availableWeeks(int $weeksBack = 8, int $weeksForward = 2): array
    {
        $currentKey = self::weekInfoFromDate(Carbon::now())['key'];
        $weeks = [];

        for ($offset = -$weeksBack; $offset <= $weeksForward; $offset++) {
            $date = Carbon::now()->addWeeks($offset);
            $info = self::weekInfoFromDate($date);
            $weeks[] = [
                'key' => $info['key'],
                'label' => $info['label'],
                'is_current' => $info['key'] === $currentKey,
            ];
        }

        return $weeks;
    }

    public function isCurrentWeek(): bool
    {
        return $this->active_period_key === self::weekInfoFromDate(Carbon::now())['key'];
    }
}
