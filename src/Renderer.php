<?php

namespace AiSl;

class Renderer
{
    public function animate(array $train, string $speed): void
    {
        $termWidth = (int) exec('tput cols');
        if ($termWidth < 1) {
            $termWidth = 80;
        }

        $trainWidth = 0;
        foreach ($train as $line) {
            $trainWidth = max($trainWidth, mb_strlen($line));
        }

        $delay = $this->getDelay($speed);
        $totalSteps = $termWidth + $trainWidth;

        for ($i = 0; $i <= $totalSteps; $i++) {
            $this->clearScreen();
            $position = $termWidth - $i;
            $this->drawFrame($train, $position, $termWidth);

            usleep($delay);
        }
        $this->clearScreen();
    }

    private function clearScreen(): void
    {
        echo "\033[2J\033[H";
    }

    private function drawFrame(array $train, int $position, int $termWidth): void
    {
        $trainHeight = count($train);
        $verticalPadding = 3; // Top padding

        // Add vertical padding
        for ($p = 0; $p < $verticalPadding; $p++) {
            echo "\n";
        }

        foreach ($train as $line) {
            $len = mb_strlen($line);

            // Calculate visible part
            $start = 0;
            $printLen = $len;
            $padding = $position;

            if ($position < 0) {
                $start = -$position;
                $printLen = $len - $start;
                $padding = 0;
            }

            if ($padding + $printLen > $termWidth) {
                $printLen = $termWidth - $padding;
            }

            if ($printLen > 0 && $start < $len) {
                echo str_repeat(" ", max(0, $padding));
                echo mb_substr($line, $start, $printLen);
            }
            echo "\n";
        }
    }

    private function getDelay(string $speed): int
    {
        switch ($speed) {
            case 'fast':
                return 30000; // 0.03s
            case 'slow':
                return 120000; // 0.12s
            case 'normal':
            default:
                return 60000; // 0.06s
        }
    }
}
