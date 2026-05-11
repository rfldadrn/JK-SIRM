<?php
class RiskMatrix {
    // 5x5 Risk Matrix colors (row=dampak 1-5, col=kemungkinan 1-5)
    private static array $matrix = [
        // dampak 1
        [1 => '#22C55E', 2 => '#22C55E', 3 => '#86EFAC', 4 => '#86EFAC', 5 => '#FCD34D'],
        // dampak 2
        [1 => '#22C55E', 2 => '#86EFAC', 3 => '#86EFAC', 4 => '#FCD34D', 5 => '#FCD34D'],
        // dampak 3
        [1 => '#86EFAC', 2 => '#86EFAC', 3 => '#FCD34D', 4 => '#FCD34D', 5 => '#F97316'],
        // dampak 4
        [1 => '#86EFAC', 2 => '#FCD34D', 3 => '#FCD34D', 4 => '#F97316', 5 => '#EF4444'],
        // dampak 5
        [1 => '#FCD34D', 2 => '#FCD34D', 3 => '#F97316', 4 => '#EF4444', 5 => '#EF4444'],
    ];

    public static function getColor(int $kemungkinan, int $dampak): string {
        return self::$matrix[$dampak - 1][$kemungkinan] ?? '#6B7280';
    }

    public static function getSkor(int $kemungkinan, int $dampak): int {
        return $kemungkinan * $dampak;
    }

    public static function renderHeatmap(?int $currentKemungkinan = null, ?int $currentDampak = null): string {
        $html = '<div class="overflow-x-auto"><table class="border-collapse w-full max-w-lg mx-auto">';
        $html .= '<tr><th class="p-2 text-xs text-center" colspan="6">Kemungkinan &rarr;</th></tr>';
        $html .= '<tr><th class="p-2 text-xs">Dampak &darr;</th>';
        for ($k = 1; $k <= 5; $k++) {
            $html .= '<th class="p-2 text-xs text-center border">' . $k . '</th>';
        }
        $html .= '</tr>';

        for ($d = 5; $d >= 1; $d--) {
            $html .= '<tr><th class="p-2 text-xs text-center border">' . $d . '</th>';
            for ($k = 1; $k <= 5; $k++) {
                $skor  = $k * $d;
                $color = self::getColor($k, $d);
                $level = Helper::getLabelLevel(Helper::getLevelFromSkor($skor));
                $isCurrent = ($currentKemungkinan === $k && $currentDampak === $d);
                $border = $isCurrent ? 'border-4 border-gray-900' : 'border border-gray-300';
                $ring   = $isCurrent ? 'ring-2 ring-offset-1 ring-gray-900' : '';
                $html .= '<td class="p-2 text-center text-xs font-bold ' . $border . ' ' . $ring . ' cursor-pointer" '
                       . 'style="background-color:' . $color . '" '
                       . 'title="Skor ' . $skor . ' | ' . $level . '">'
                       . $skor . '</td>';
            }
            $html .= '</tr>';
        }
        $html .= '</table></div>';
        return $html;
    }
}
