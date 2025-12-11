<?php

namespace AiSl;

class Train
{
    private $aiClient;

    public function __construct(AiClient $aiClient)
    {
        $this->aiClient = $aiClient;
    }

    public function getDefaultTrain(): array
    {
        return [
            "                        (  ) (@@) ( )  (@)  ()    @@    O     @     O     @      O",
            "                   (@@@)                                                          ",
            "               (    )                                                             ",
            "            (@@@@)                                                                ",
            "          (   )        ___________    ___________    ___________    ___________   ",
            "      ====        _D _|  AI-SL   |__|           |__|           |__|           |__I",
            "     /.---.\\     /   \\_|         |  |           |  |           |  |           |  |",
            "    ( |=== | )  |   |= |_________|__|___________|__|___________|__|___________|__|",
            "     \\__O__/    '-O-O-'           O-O           O-O           O-O           O-O  ",
        ];
    }

    public function getTrain(string $mood, ?string $driver, bool $noAi = false, bool $debugFail = false): array
    {
        if ($debugFail) {
            $this->showFailureMessage();
            return $this->getDefaultTrain();
        }

        if ($noAi || !$this->aiClient->hasApiKey()) {
            return $this->getDefaultTrain();
        }

        $driverText = $driver ? "運転士のキャラクター: {$driver}" : "";

        $prompt = <<<PROMPT
Linuxコマンドの `sl` (Steam Locomotive) で表示されるような、高品質な蒸気機関車のASCIIアートを作成してください。
以下の参考例と同等か、それ以上のクオリティを目指してください。

参考例（あくまで構造の参考）:
      ====        ________                ___________
  _D _|  |_______/        \__I_I_____===__|_________|
   | (_)---  |   H\________/ |   |        |         |
   /     |  |   H  |  |     |   |        |         |
  |      |  |   H  |__-----------------------------|
  | ________|___H__/__|_____/[][]~\_______|       |
  |/ |   |-----------I_____I [][] []  D   |=======|__
__/ =| o |=-~~~\/~~~\/ | o |=-==___\______|_________|
 |/-=|___|=    ||    |||___|=                |    |
  '-O-O-'       ''    '''-O-O-'               '-O-O-'

条件:
- 横から見た（Side View）蒸気機関車の詳細なASCIIアート
- 煙突から煙が左上に向かってなびいている
- 車輪（Wheels）、連結棒（Rods）、運転席（Cab）、炭水車（Tender）を明確に表現
- 等幅フォントで崩れないように調整
- 行幅は70〜90文字程度
- 高さは10〜15行程度
- どこかに "AI-SL" の文字をさりげなく、しかし読みやすく含める
- mood: "{$mood}" をテーマに、デザインや装飾をアレンジする（例: Cyberpunkなら未来的、Chaosなら乱れた線など）
- {$driverText}
- 出力はASCIIアートのみ（解説文やバッククォート ``` は不要）
PROMPT;

        $response = $this->aiClient->callApi($prompt);

        if ($response === null) {
            $this->showFailureMessage();
            return $this->getDefaultTrain();
        }

        return $this->parseResponse($response);
    }

    private function parseResponse(string $response): array
    {
        // Remove code block markers if present
        $response = preg_replace('/^```.*\n?/m', '', $response);
        $response = preg_replace('/```$/m', '', $response);

        $lines = explode("\n", $response);

        // Trim empty lines from start and end
        while (!empty($lines) && trim($lines[0]) === '') {
            array_shift($lines);
        }
        while (!empty($lines) && trim(end($lines)) === '') {
            array_pop($lines);
        }

        // If parsing failed, return default
        if (empty($lines)) {
            $this->showFailureMessage();
            return $this->getDefaultTrain();
        }

        return $lines;
    }

    private function showFailureMessage(): void
    {
        fwrite(STDERR, "\n[AI-SL ERROR] 車両の生成に失敗しました。\n");
        fwrite(STDERR, "補助車両 AI-FALLBACK で運行を継続します……\n\n");
        usleep(1500000); // 1.5秒待機
    }
}
