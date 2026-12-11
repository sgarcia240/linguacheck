<?php

namespace App\Services;

use Jfcherng\Diff\DiffHelper;

class DiffService
{
    public function generateHtmlDiff(string $original, string $corrected): string
    {
        return DiffHelper::calculate(
            strip_tags($original),
            strip_tags($corrected),
            'Combined', // <-- Este renderizador fusiona <del> e <ins> dentro de la misma frase
            ['context' => 9999],
            [
                'detailLevel' => 'word',
                'lineNumbers' => false,
                'separateBlock' => false,
                'showHeader' => false,
                'wrapperClasses' => ['diff-wrapper'],
            ]
        );
    }
}