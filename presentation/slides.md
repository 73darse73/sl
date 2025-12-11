---
marp: true
theme: gaia
class: lead
backgroundColor: #fff
backgroundImage: url('https://marp.app/assets/hero-background.svg')
style: |
  section {
    font-family: 'Hiragino Kaku Gothic ProN', 'Meiryo', sans-serif;
  }
  h1 {
    color: #2c3e50;
  }
  code {
    background-color: #f0f0f0;
    color: #e74c3c;
    padding: 0.2em 0.4em;
    border-radius: 4px;
  }
---

# あの『sl』を<br>現代技術で蘇らせてみた

### @kodama_yuya

---

## 皆さん、ご存知ですよね？

エンジニアが最も恐れるタイプミス

# `ls` → `sl`

---

## 従来の `sl` コマンド

- 1993年生まれ（大先輩）
- 蒸気機関車が走るだけ
- 癒やし？ いや、**罰ゲーム**
- **「もう飽きた」**

---

## 2024年の `sl` はこうあるべきだ

1. **生成AI**で毎回違う車体
2. **音声合成**で喋りかけてくる

### つまり、「罰ゲーム」から「エンタメ」へ

---

## 爆誕：AI-SL

```bash
$ ./ai-sl --mood=chaos --voice
```

現代の技術を**無駄遣い**しました。

---

## 特徴1：AIによる動的生成

`gpt-4o-mini` がその場のノリで機関車を描画

- **Mood: Happy** → 楽しげな列車
- **Mood: Chaos** → 崩壊した列車
- **Mood: Cyberpunk** → ネオンな列車（想像）

---

## 特徴2：喋る（macOS限定）

`say` コマンド × AI生成テキスト

```bash
$ ./ai-sl --driver=cat --voice
```

🐱 **「ニャー！お前のターミナルは頂いたニャ！」**

運転手の人格（Persona）も自由自在。

---

## 技術構成

- **言語**: PHP 8.x (CLI)
- **頭脳**: OpenAI API (GPT-4o-mini)
- **音声**: macOS `say` command
- **情熱**: 無限大

---

## まとめ

`sl` は死なず、ただ進化するのみ。

**タイプミスも、AIがいれば寂しくない。**

ご清聴ありがとうございました。

