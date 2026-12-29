<?php

namespace App\Http\Controllers;

use App\Models\Cv;
use GdImage;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class ShareCardController extends Controller
{
    private const int WIDTH = 1200;

    private const int HEIGHT = 630;

    private const int MARGIN = 80;

    private const int LOGO_SIZE = 96;

    private const int MAX_LINES = 3;

    /**
     * Draw a link-preview card with the site name and the page title.
     */
    public function __invoke(Request $request): Response
    {
        $card = imagecreatetruecolor(self::WIDTH, self::HEIGHT);
        $paper = $this->colour($card, '#f8f9f7');
        $ink = $this->colour($card, '#1a201e');
        $accent = $this->colour($card, '#0b6655');

        imagefill($card, 0, 0, $paper);
        $this->drawLogo($card, $paper, $accent);
        imagettftext($card, 27, 0, self::MARGIN + self::LOGO_SIZE + 28, 141, $ink, $this->font('Medium'), Cv::current()->site_name);

        [$size, $lines] = $this->fitTitle(Str::squish((string) $request->query('title')));

        foreach ($lines as $index => $line) {
            imagettftext($card, $size, 0, self::MARGIN, 300 + $index * (int) round($size * 1.6), $ink, $this->font('SemiBold'), $line);
        }

        imagefilledrectangle($card, 0, self::HEIGHT - 10, self::WIDTH, self::HEIGHT, $accent);

        ob_start();
        imagepng($card);

        return response(ob_get_clean(), 200, [
            'Content-Type' => 'image/png',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    /**
     * The site icon as a tile with rounded corners.
     */
    private function drawLogo(GdImage $card, int $paper, int $accent): void
    {
        $icon = imagecreatefrompng(public_path('apple-touch-icon.png'));
        imagecopyresampled($card, $icon, self::MARGIN, self::MARGIN, 0, 0, self::LOGO_SIZE, self::LOGO_SIZE, imagesx($icon), imagesy($icon));

        $radius = 20;
        $near = self::MARGIN;
        $far = self::MARGIN + self::LOGO_SIZE - $radius;

        foreach ([[$near, $near, 180], [$far, $near, 270], [$far, $far, 0], [$near, $far, 90]] as [$x, $y, $angle]) {
            imagefilledrectangle($card, $x, $y, $x + $radius - 1, $y + $radius - 1, $paper);
            imagefilledarc($card, $x === $near ? $x + $radius : $x, $y === $near ? $y + $radius : $y, $radius * 2, $radius * 2, $angle, $angle + 90, $accent, IMG_ARC_PIE);
        }
    }

    /**
     * Wrap the title at the largest size that fits, ending with "…" if it still runs long.
     *
     * @return array{0: int, 1: list<string>}
     */
    private function fitTitle(string $title): array
    {
        foreach ([46, 38] as $size) {
            $lines = $this->wrap($title, $size);

            if (count($lines) <= self::MAX_LINES) {
                return [$size, $lines];
            }
        }

        $lines = array_slice($lines, 0, self::MAX_LINES);
        $words = explode(' ', $lines[self::MAX_LINES - 1]);

        while (count($words) > 1 && $this->width(implode(' ', $words).'…', $size) > self::WIDTH - 2 * self::MARGIN) {
            array_pop($words);
        }

        $lines[self::MAX_LINES - 1] = implode(' ', $words).'…';

        return [$size, $lines];
    }

    /**
     * @return list<string>
     */
    private function wrap(string $text, int $size): array
    {
        $lines = [];
        $line = '';

        foreach (explode(' ', $text) as $word) {
            $candidate = ltrim("{$line} {$word}");

            if ($line !== '' && $this->width($candidate, $size) > self::WIDTH - 2 * self::MARGIN) {
                $lines[] = $line;
                $line = $word;
            } else {
                $line = $candidate;
            }
        }

        return [...$lines, $line];
    }

    private function width(string $text, int $size): int
    {
        $box = imagettfbbox($size, 0, $this->font('SemiBold'), $text);

        return $box[2] - $box[0];
    }

    private function font(string $weight): string
    {
        return resource_path("fonts/InstrumentSans-{$weight}.ttf");
    }

    private function colour(GdImage $card, string $hex): int
    {
        [$red, $green, $blue] = sscanf($hex, '#%02x%02x%02x');

        return imagecolorallocate($card, $red, $green, $blue);
    }
}
