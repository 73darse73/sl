<?php

namespace AiSl;

class App
{
    private $aiClient;
    private $train;
    private $renderer;
    private $announcer;
    private $driver;
    private $voice;
    private $options;

    public function __construct()
    {
        $this->options = $this->parseOptions();

        $this->aiClient = new AiClient();
        $this->voice = new Voice(isset($this->options['voice']));
        $this->train = new Train($this->aiClient);
        $this->renderer = new Renderer();
        $this->announcer = new Announcer($this->aiClient, $this->voice);
        $this->driver = new Driver($this->aiClient, $this->voice);
    }

    public function run(): void
    {
        $speed = $this->options['speed'] ?? 'normal';
        $mood = $this->options['mood'] ?? 'normal';
        $driverName = $this->options['driver'] ?? null;
        $noAi = isset($this->options['no-ai']);
        $debugFail = isset($this->options['debug-fail']);

        // 1. Station Announcement
        $this->announcer->announce($mood, $driverName, $noAi);

        // Wait for announcement to finish if voice is enabled
        if ($this->voice->isEnabled()) {
            sleep(3);
        }

        // 2. Driver Greeting
        $this->driver->greet($driverName, $noAi);

        // Wait for greeting to finish if voice is enabled
        if ($this->voice->isEnabled() && $driverName !== null) {
            sleep(2);
        }

        // 3. Get Train (AI or Default)
        $trainData = $this->train->getTrain($mood, $driverName, $noAi, $debugFail);

        // 4. Animate
        $this->renderer->animate($trainData, $speed);

        $endMessage = "ご乗車ありがとうございました。";
        echo $endMessage . "\n";

        if ($this->voice->isEnabled()) {
            $this->voice->speak($endMessage);
        }
    }

    private function parseOptions(): array
    {
        $shortopts = "";
        $longopts = [
            "mood::",
            "driver::",
            "speed::",
            "no-ai",
            "debug-fail",
            "voice",
        ];
        return getopt($shortopts, $longopts);
    }
}
