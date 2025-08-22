<?php

namespace App\Http\Controllers;

use Intervention\Image\Facades\Image;
use Illuminate\Http\Request;

class BingoController extends Controller
{
    public function generateBingo(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:50',
            'theories' => 'required|array|size:25',
            'theories.*' => 'required|string|max:200'
        ]);

        $username = $request->input('username');
        $theories = $request->input('theories'); // array de 25 elementos

        // 1. Cargar plantilla base
        $img = Image::make(public_path('plantilla_bingo.png'));

        // 2. Escribir nombre del usuario arriba, centrado
        $fontPath = public_path('fonts/Roboto-Bold.ttf');
        $img->text($username, $img->width() / 2, 80, function ($font) use ($fontPath) {
            $font->file($fontPath);
            $font->size(48);
            $font->color('#ffffff');
            $font->align('center');
            $font->valign('top');
        });

        // 3. Definir coordenadas de las casillas (5x5)
        $grid = [];
        $cellWidth = 130;
        $cellHeight = 170;
        $startX = 125;  // margen izquierdo de la cuadrícula
        $startY = 318;  // margen superior de la cuadrícula
        $gapX = 1;      // grosor de líneas rojas
        $gapY = 7;

        for ($row = 0; $row < 5; $row++) {
            for ($col = 0; $col < 5; $col++) {
                $x = $startX + $col * ($cellWidth + $gapX);
                $y = $startY + $row * ($cellHeight + $gapY);

                $grid[] = [
                    'x' => $x,
                    'y' => $y,
                    'w' => $cellWidth,
                    'h' => $cellHeight,
                ];
            }
        }

        // 4. Función para ajustar texto
        function fitText($img, $text, $x, $y, $w, $h, $fontPath, $maxSize = 28, $minSize = 12)
        {
            // Auxiliar: dividir texto con corte de palabras largas
            $wrapText = function ($text, $fontSize, $w, $fontPath) {
                $lines = [];
                $words = preg_split('/\s+/', $text);

                $currentLine = '';
                foreach ($words as $word) {
                    // Si la palabra sola es más ancha que la celda → partir por caracteres
                    $boxWord = imagettfbbox($fontSize, 0, $fontPath, $word);
                    $wordWidth = abs($boxWord[2] - $boxWord[0]);
                    if ($wordWidth > $w - 10) {
                        $chars = preg_split('//u', $word, -1, PREG_SPLIT_NO_EMPTY);
                        foreach ($chars as $ch) {
                            $testLine = $currentLine . $ch;
                            $box = imagettfbbox($fontSize, 0, $fontPath, $testLine);
                            $lineWidth = abs($box[2] - $box[0]);
                            if ($lineWidth > $w - 10 && $currentLine !== '') {
                                $lines[] = $currentLine;
                                $currentLine = $ch;
                            } else {
                                $currentLine = $testLine;
                            }
                        }
                    } else {
                        $testLine = $currentLine ? $currentLine . ' ' . $word : $word;
                        $box = imagettfbbox($fontSize, 0, $fontPath, $testLine);
                        $lineWidth = abs($box[2] - $box[0]);
                        if ($lineWidth > $w - 10 && $currentLine !== '') {
                            $lines[] = $currentLine;
                            $currentLine = $word;
                        } else {
                            $currentLine = $testLine;
                        }
                    }
                }
                if ($currentLine !== '') {
                    $lines[] = $currentLine;
                }
                return $lines;
            };

            // Reducir fuente hasta que quepa
            $size = $maxSize;
            do {
                $lines = $wrapText($text, $size, $w, $fontPath);

                // Calcular alto total
                $totalHeight = 0;
                foreach ($lines as $line) {
                    $box = imagettfbbox($size, 0, $fontPath, $line);
                    $lineHeight = abs($box[7] - $box[1]);
                    $totalHeight += $lineHeight + 2;
                }

                if ($totalHeight <= $h - 5) {
                    break; // cabe bien
                }
                $size--;
            } while ($size >= $minSize);

            // Centrar verticalmente el bloque
            $startY = $y + ($h - $totalHeight) / 2;
            foreach ($lines as $line) {
                $box = imagettfbbox($size, 0, $fontPath, $line);
                $lineHeight = abs($box[7] - $box[1]);
                $img->text($line, $x + $w / 2, $startY + $lineHeight / 2, function ($font) use ($fontPath, $size) {
                    $font->file($fontPath);
                    $font->size($size);
                    $font->color('#000000');
                    $font->align('center');
                    $font->valign('center');
                });
                $startY += $lineHeight + 2;
            }
        }

        // 5. Colocar teorías en cada casilla
        foreach ($grid as $idx => $cell) {
            $text = $theories[$idx] ?? '';
            fitText(
                $img,
                $text,
                $cell['x'],
                $cell['y'],
                $cell['w'],
                $cell['h'],
                $fontPath
            );
        }

        // 6. Guardar imagen
        $filename = preg_replace('/[^A-Za-z0-9_\-]/', '_', $username) . '.png';
        $path = public_path('bingos/' . $filename);
        $img->save($path);

        // 7. Retornar path relativo para descarga
        return redirect('/')->with('bingo_path', asset('bingos/' . $filename));
    }
}
