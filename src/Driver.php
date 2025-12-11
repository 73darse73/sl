<?php

namespace AiSl;

class Driver
{
    private $aiClient;
    private $voice;

    public function __construct(AiClient $aiClient, ?Voice $voice = null)
    {
        $this->aiClient = $aiClient;
        $this->voice = $voice;
    }

    public function greet(?string $driver, bool $noAi = false): void
    {
        if ($driver === null) {
            return;
        }

        if ($noAi || !$this->aiClient->hasApiKey()) {
            $this->showFallbackGreeting();
            return;
        }

        $prompt = <<<PROMPT
あなたは列車の運転手として、乗客に一言挨拶をします。
キャラクター: {$driver}

条件:
- {$driver}というキャラクターになりきってください
- 1〜2行の短い日本語で
- ターミナルに適したシンプルなテキスト
- 「[運転士]」というプレフィックスを付ける
PROMPT;

        $response = $this->aiClient->callApi($prompt);

        if ($response === null) {
            $this->showFallbackGreeting();
            return;
        }

        echo $response . "\n\n";

        if ($this->voice !== null) {
            $this->voice->speak($response);
        }
    }

    private function showFallbackGreeting(): void
    {
        $text = "[運転士] 本日はAI-SLにご乗車ありがとうございます。安全運転で参ります。";
        echo $text . "\n\n";

        if ($this->voice !== null) {
            $this->voice->speak($text);
        }
    }
}
