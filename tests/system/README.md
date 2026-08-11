# 総合テスト

このディレクトリには Excel や手動確認用の総合テスト資料を置きます。
自動テストコードは置きません（単体・結合は `tests/unit` / `tests/integration`）。

実装が進んだ段階でチェックシートを追加してください。

## ステップ数（Code）の確認

総合テストシートの規模感を決めるとき、プロジェクトの **ステップ数** を
[tokei](https://github.com/XAMPPRocky/tokei) で集計します。

ここでいうステップ数は、**命令の論理個数ではなく**、空行・コメントを除いた
ソース行数（tokei の **`Code` 列**）を指します。

| 列 | 意味 |
| --- | --- |
| `Lines` | 物理行数（空行・コメント込み） |
| **`Code`** | **ステップ数の目安**（空行・コメント除外） |
| `Comments` / `Blanks` | コメント行 / 空行 |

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

| 除外対象 | 理由 |
| --- | --- |
| `node_modules/` | npm / pnpm 依存パッケージ |
| `vendor/` | Composer 依存パッケージ |
| `dist/` | Vite ビルド成果物（`src/` と重複するため） |
| `.vite/` | Vite の中間生成物 |
| `docs/` | 設計書・UI 参照（実装ではない） |
| `pnpm-lock.yaml` | ロックファイル（ロジックではない） |
| `*.md` | Markdown ドキュメント |
| `*.json` | `package.json` / `tsconfig.json` など設定ファイル |
| `.cursor/` / `.vscode/` | エディタ設定 |
| `images/` | 画像アセット |
| `tests/` | 単体・結合テスト（総合テストの規模算定から外す） |

### 出力の見方

1. 表の **`Code` 列**を見る
2. いちばん下の **`Total` 行の `Code`** が、プロジェクト全体のステップ数（目安）
3. 言語別（PHP / TypeScript / CSS）の内訳で、厚い領域を把握する

参考（2026-08 時点・上記コマンド実行例）:

| Language | Files | Code |
| --- | ---: | ---: |
| PHP | 31 | 3,356 |
| CSS | 2 | 922 |
| TypeScript | 14 | 572 |
| **Total** | **47** | **約 4,850** |

（JSON を除外したあとの想定値。実行のたびに実装増減で変わります。）

フォルダだけ絞りたい場合の例:

```bash
tokei src inc --exclude node_modules --exclude vendor --exclude dist
```

### 実施前の確認

単体テストと結合テストが通っている状態で、総合テストを実施します。

```bash
composer test:unit
composer test:integration
pnpm test
```
