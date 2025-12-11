<?php

namespace AiSl;

class Announcer
{
    private $aiClient;
    private $voice;

    public function __construct(AiClient $aiClient, ?Voice $voice = null)
    {
        $this->aiClient = $aiClient;
        $this->voice = $voice;
    }

    public function announce(string $mood, ?string $driver, bool $noAi = false): void
    {
        echo "\n";

        if ($noAi || !$this->aiClient->hasApiKey()) {
            $this->showFallbackAnnouncement();
            return;
        }

        $currentTime = date('H:i');
        $driverText = $driver ? "運転士は「{$driver}」です。" : "";

        $prompt = <<<PROMPT
あなたは駅構内のアナウンスAIです。
以下の情報を使って、駅アナウンス風のメッセージを作成してください。

- mood: {$mood}
- 運転士: {$driver}
- 現在時刻: {$currentTime}

条件:
- 最初に「♪ ピンポンパンポーン」を入れる
- 1〜4行程度
- 日本語で、記号はシンプルに
- AI-SL という列車名を使う
- moodに合わせた雰囲気にする
PROMPT;

        $response = $this->aiClient->callApi($prompt);

        if ($response === null) {
            $this->showFallbackAnnouncement();
            return;
        }

        echo $response . "\n\n";

        if ($this->voice !== null) {
            $this->voice->speak($response);
        }
    }

    private function showFallbackAnnouncement(): void
    {
        $text = "♪ ピンポンパンポーン\n\n本日は AI-SL にご乗車ありがとうございます。\nただいまアナウンスAIが不調のため、簡易放送にてお届けします。";
        echo $text . "\n\n";

        if ($this->voice !== null) {
            $this->voice->speak($text);
        }
    }
}
