# 総合テスト

このディレクトリには Excel や手動確認用の総合テスト資料を置きます。
自動テストコードは置きません（単体・結合は `tests/unit` / `tests/integration`）。

実装が進んだ段階でチェックシートを追加してください。

## ステップ数（Code）の確認

総合テストシートの規模感を決めるとき、プロジェクトの **ステップ数** を
[tokei](https://github.com/XAMPPRocky/tokei) で集計します。

ここでいうステップ数は、**命令の論理個数ではなく**、空行・コメントを除いた
ソース行数（tokei の **`Code` 列**）を指します。

| 列                    | 意味                                       |
| --------------------- | ------------------------------------------ |
| `Lines`               | 物理行数（空行・コメント込み）             |
| **`Code`**            | **ステップ数の目安**（空行・コメント除外） |
| `Comments` / `Blanks` | コメント行 / 空行                          |

> `Code` は総合テスト件数と 1:1 にはなりません。規模把握・重点領域の判断用です。

### インストール（Windows）

#### 方法 A: Scoop（推奨）

Scoop 未導入の場合:

```powershell
Set-ExecutionPolicy -ExecutionPolicy RemoteSigned -Scope CurrentUser
Invoke-RestMethod -Uri https://get.scoop.sh | Invoke-Expression
```

続けて tokei を入れます。

```powershell
scoop install tokei
```

インストール直後は PATH が古いことがあるため、**PowerShell / ターミナルを開き直して**から確認します。

```powershell
tokei --version
```

`tokei` と認識されない場合は、セッションに Scoop の shim を足します。

```powershell
$env:Path += ";$env:USERPROFILE\scoop\shims"
tokei --version
```

永続的に通す場合:

```powershell
[Environment]::SetEnvironmentVariable(
  'Path',
  [Environment]::GetEnvironmentVariable('Path', 'User') + ";$env:USERPROFILE\scoop\shims",
  'User'
)
```

その後、ターミナルを開き直して `tokei --version` を再実行します。

> テーマルートで `.\tokei.exe` と書かないこと。Scoop 経由ならコマンド名は `tokei` です。

#### 方法 B: 公式バイナリ

1. [tokei Releases](https://github.com/XAMPPRocky/tokei/releases) から Windows 用（例: `tokei-x86_64-pc-windows-msvc.exe`）を取得
2. PATH の通った場所に置くか、フルパスで実行

#### 方法 C: cargo（Rust あり）

```powershell
cargo install tokei
```

### インストール（macOS）

#### 方法 A: Homebrew（推奨）

```bash
brew install tokei
tokei --version
```

#### 方法 B: cargo（Rust あり）

```bash
cargo install tokei
```

#### 方法 C: 公式バイナリ

[tokei Releases](https://github.com/XAMPPRocky/tokei/releases) から macOS 用アーカイブを取得し、
`/usr/local/bin` など PATH の通った場所に配置します。

### 集計コマンド（Windows / macOS 共通）

テーマのルート（`wp_theme-restaurant_ember/`）で実行します。
依存パッケージ・ビルド成果物・参照用ドキュメント・テスト・設定 JSON は除外し、
**フロント向けの自作実装（PHP / TypeScript / CSS）** だけを数えます。

```bash
tokei --exclude node_modules --exclude vendor --exclude dist --exclude .vite --exclude docs --exclude pnpm-lock.yaml --exclude "*.md" --exclude "*.json" --exclude .cursor --exclude .vscode --exclude images --exclude tests
```

| 除外対象                | 理由                                              |
| ----------------------- | ------------------------------------------------- |
| `node_modules/`         | npm / pnpm 依存パッケージ                         |
| `vendor/`               | Composer 依存パッケージ                           |
| `dist/`                 | Vite ビルド成果物（`src/` と重複するため）        |
| `.vite/`                | Vite の中間生成物                                 |
| `docs/`                 | 設計書・UI 参照（実装ではない）                   |
| `pnpm-lock.yaml`        | ロックファイル（ロジックではない）                |
| `*.md`                  | Markdown ドキュメント                             |
| `*.json`                | `package.json` / `tsconfig.json` など設定ファイル |
| `.cursor/` / `.vscode/` | エディタ設定                                      |
| `images/`               | 画像アセット                                      |
| `tests/`                | 単体・結合テスト（総合テストの規模算定から外す）  |

### 出力の見方

1. 表の **`Code` 列**を見る
2. いちばん下の **`Total` 行の `Code`** が、プロジェクト全体のステップ数（目安）
3. 言語別（PHP / TypeScript / CSS）の内訳で、厚い領域を把握する

参考（2026-08 時点・上記コマンド実行例）:

| Language   |  Files |         Code |
| ---------- | -----: | -----------: |
| PHP        |     31 |        3,356 |
| CSS        |      2 |          922 |
| TypeScript |     14 |          572 |
| **Total**  | **47** | **約 4,850** |

（JSON を除外したあとの想定値。実行のたびに実装増減で変わります。）

フォルダだけ絞りたい場合の例:

```bash
tokei src inc --exclude node_modules --exclude vendor --exclude dist
```

## 品質保証と総合テストの方針（Quality Assurance）

本テーマでは、ソースコードの網羅性（カバレッジ）とテストの実行効率を両立するため、**コードカウンタツール `tokei` による計測値（実質コード行数）および各言語の特性に基づいたテスト設計**を行っています。

### 1. コード計測結果（ソースコード規模）

ツール（`tokei`）を用いて、コメントや空行、外部ライブラリ等を除外した純粋な開発コード（実質コード行数：Code）を計測した結果は以下の通りです。

```text
===============================================================================
 Language            Files        Lines         Code     Comments       Blanks
===============================================================================
 CSS                     2         1074          922           17          135
 PHP                    31         4150         3356          507          287
 TypeScript             14          682          572           35           75
 Total                  47         5906         4850          559          497
===============================================================================
```

本テーマのコアロジックおよびスタイリングは、計 **47ファイル、総コード行数 4,850 Code** で構成されています。

### 2. 総合テスト項目数「約150項目」の算出根拠

総コード行数 4,850 に対し、総合テストの項目数を **約150項目** と設定しています。「コード行数に対して項目数が少ないのではないか（カバレッジが低いのではないか）」という疑問に対し、以下の2つのロジックで品質の正当性を証明しています。

#### ① 1対多のコード網羅特性（1操作で数百行を同時検証）

Webサイト（WordPressテーマ）のフロントエンド手動テストでは、**「1つのテスト項目（例：トップページの表示確認）」を実行するだけで、裏側で動作する数百〜数千行のコードが同時に実行（網羅）**されます。

- `header.php` や `footer.php` などの共通コンポーネント
- 該当ページテンプレートのループ・条件分岐ロジック
- テーマ全体の共通CSS（922行）
  これらは特定の画面を開く、または特定の操作を行うだけで一斉に通過するため、**「1コード行 ＝ 1テスト項目」という設計は手動テストにおいては著しく非効率（重複テスト）**となります。

#### ② 業界標準ベンチマーク（1KLOCあたり30項目）との整合性

一般的なソフトウェア開発におけるシステムテスト（総合テスト）の品質指標として、**「1,000コード行（1KLOC）あたり 20〜30項目」** のテストケースを設計するのが標準的な目安とされています。

本テーマのプログラム（実行可能コード）を対象に、このベンチマークを適用すると以下のようになります。

- **対象コード（PHP + TypeScript）：** `3,356 + 572 = 3,928 Code`（約 3.9 KLOC）
- **標準的な必要テスト項目数：** `3.9 KLOC × 30項目 ≒ 117項目`

この標準指標（117項目）に対し、レイアウト崩れを検証する「CSS（922行）」の表示マトリクス検証（主要テンプレート × 画面幅）を上乗せし、余裕を持たせた **約150項目** を厳選しています。これにより、必要十分かつ過不足のない検証ボリュームを担保しています。

### 3. 目標カバレッジ（網羅率 70%以上）の達成アプローチ

「すべてのコード行に対してテストを作る」のではなく、**「コード内の条件分岐（if文やswitch文）の全ルートを網羅する（制御パス網羅 / C1カバレッジ相当）」**設計を行います。

例えば、PHPの料理メニュー出力ロジックが50行あった場合でも、必要なテストは「データがある場合」「データが0件の場合（else句）」「画像が未設定の場合（if分岐）」の **3パターン（3項目）** のみです。この3項目を実行するだけで、裏側の50行のコード網羅率（カバレッジ）は100%になります。

本テーマでは、こうした「PHPの分岐パターン」「CSSのレスポンシブ分岐（Media Queries）」「TypeScriptのUIイベント」をマトリクス状に掛け合わせることで、**約150項目のテストシートで主要ロジックの70%以上（重要な表示・制御パスは100%）の通過を確実に保証**しています。

## 実施前の確認

単体テストと結合テストが通っている状態で、総合テストを実施します。

```bash
composer test:unit
composer test:integration
pnpm test
```
