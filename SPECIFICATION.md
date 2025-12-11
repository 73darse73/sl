# AI-SL 仕様書

> **AI Steam Locomotive** — AIがしゃべって、AIが描いて、ターミナルを走る機関車 CLI ツール

---

## クイックスタート

```bash
# 基本動作（AI無効モード）
./ai-sl --no-ai

# AIモード
./ai-sl --mood=happy --driver=cat

# 音声付きで実行
./ai-sl --voice --mood=happy --driver=cat
```

---

## CLIオプション一覧

| オプション | 型 | デフォルト | 説明 |
|------------|-----|-----------|------|
| `--mood` | string | `normal` | 機関車・アナウンスの雰囲気 |
| `--driver` | string | なし | 運転手キャラ（例: `cat`, `oldman`） |
| `--speed` | string | `normal` | 速度（`slow`/`normal`/`fast`） |
| `--voice` | flag | false | 音声読み上げ有効化（macOS） |
| `--no-ai` | flag | false | AI機能を無効化 |
| `--debug-fail` | flag | false | AI失敗を強制（テスト用） |

---

## 機能一覧

### 1. AI機関車生成
- AIが毎回違う蒸気機関車のASCIIアートを生成
- `--mood` に応じたデザイン変更
- 失敗時は固定デザインにフォールバック

### 2. 走るアニメーション
- 蒸気機関車が右→左に横スクロール
- `--speed` で速度調整可能

### 3. 運転手AIキャラ
- `--driver` でキャラクター指定
- キャラクターになりきった挨拶を生成

### 4. 駅アナウンスAI
- 運行開始前にアナウンスを生成
- 現在時刻・mood・driverを反映

### 5. 失敗時の暴走演出
- AI失敗時に演出メッセージを表示
- `--debug-fail` で強制テスト可能

### 6. 音声出力（NEW）
- `--voice` でアナウンス・挨拶を読み上げ
- macOS の `say` コマンドを使用

---

## 環境変数

| 変数名 | 必須 | 説明 |
|--------|------|------|
| `OPENAI_API_KEY` | AIモード使用時 | OpenAI APIキー |
| `AI_SL_MODEL` | オプション | 使用するモデル名（デフォルト: `gpt-4o-mini`） |

---

## ファイル構成

```
sl/
├── ai-sl              # エントリーポイント
├── SPECIFICATION.md   # 本ドキュメント
└── src/
    ├── AiClient.php   # OpenAI API クライアント
    ├── Announcer.php  # 駅アナウンス
    ├── App.php        # メインアプリケーション
    ├── Driver.php     # 運転手キャラ
    ├── Renderer.php   # アニメーション描画
    ├── Train.php      # 機関車データ管理
    └── Voice.php      # 音声出力
```

---

*Last updated: 2024-12-12*
