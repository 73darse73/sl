<?php

namespace AiSl;

class Voice
{
    private $enabled;

    public function __construct(bool $enabled = false)
    {
        $this->enabled = $enabled;
    }

    public function isEnabled(): bool
    {
        return $this->enabled;
    }

    public function speak(string $text): void
    {
        if (!$this->enabled) {
            return;
        }

        // Clean text for speech (remove special characters)
        $cleanText = preg_replace('/[♪\[\]]/u', '', $text);
        $cleanText = trim($cleanText);

        if (empty($cleanText)) {
            return;
        }

        // Use macOS say command (background process)
        $escapedText = escapeshellarg($cleanText);
        exec("say -r 200 {$escapedText} &");
    }

    public function speakAsync(string $text): void
    {
        if (!$this->enabled) {
            return;
        }

        $cleanText = preg_replace('/[♪\[\]]/u', '', $text);
        $cleanText = trim($cleanText);

        if (empty($cleanText)) {
            return;
        }

        $escapedText = escapeshellarg($cleanText);
        exec("say -r 200 {$escapedText} > /dev/null 2>&1 &");
    }
}
