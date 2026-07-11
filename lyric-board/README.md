# 🎵 Lyric & Music Collaboration Board (仮名)

## プロジェクトの概要
作詞に行き詰まっている人や、作曲をしたいけれど歌詞がない人をマッチングする、掲示板型のWebアプリケーションです。
「コミュニティに縛られないゆるい繋がり」をコンセプトに、ポエムや歌詞を起点とした自由な音楽制作のコラボレーションを促進します。

## 開発の目的
* 個人開発を通じた、Webアプリケーションの構造と開発フローの学習
* MVCアーキテクチャの深い理解と実践
* チーム開発を意識したCI/CDパイプラインの構築とクラウドへのデプロイ

## ターゲット層
* 作詞に行き詰まっている人
* 曲を作りたいが、その一歩を踏み出せない（歌詞がない）人

## 技術スタック
* **バックエンド:** PHP, Laravel (MVCモデルでの実装)
* **データベース:** MySQL
* **インフラ:** Oracle Cloud Infrastructure (Always Free枠 / Computeインスタンス)
* **CI/CD:** GitHub Actions

## 実装ロードマップ

### フェーズ1: MVP (Minimum Viable Product)
* ユーザー登録・ログイン機能（メールアドレス不要、独自のID番号＋パスワードのみ）
* ポエム・歌詞の投稿機能
* タイムライン（投稿の一覧表示）機能
* 公開コメント機能（歌詞に対するアイデアや、SoundCloud/YouTubeなどの音源リンクの共有）

### フェーズ2: コミュニティ機能の拡張
* ステータス管理機能（「作曲者募集中」「制作進行中」「完成！」などのタグ付け）
* いいね・お気に入り機能
* フォロー機能

### フェーズ3: 自動化とデプロイ
* GitHub Actionsを用いたCI/CDの構築（自動テスト環境の整備）
* Oracle Cloudへの継続的デリバリー（自動デプロイ）

### フェーズ4: クローズドコミュニケーション
* DM（ダイレクトメッセージ）機能

## データベース設計 (ER定義)

本システムは、メールアドレスを使用しない独自のIDログイン方式と、発起人（リーダー）が柔軟にコントロールできるコミュニティのアクセス制御を特徴としています。

### 1. ユーザー情報 `users`
独自のID番号とパスワードでログインするためのテーブル。メールアドレスは保持しません。

| カラム名 | データ型 | 制約 | 説明 |
| :--- | :--- | :--- | :--- |
| `id` | BigInteger | Primary Key | ユーザーID（自動連番） |
| `login_id` | String(20) | Unique, Not Null | ログイン用のID（システム側で自動発行する一意の文字列/数字） |
| `name` | String(50) | Not Null | サイト内で表示されるニックネーム |
| `password` | String(255) | Not Null | 暗号化されたパスワード |
| `created_at` | Timestamp | Nullable | 作成日時 |
| `updated_at` | Timestamp | Nullable | 更新日時 |

### 2. 投稿（コミュニティ） `posts`
ポエムや歌詞の起点となるプロジェクトを管理するテーブル。発起人がアクセス権限を設定可能です。

| カラム名 | データ型 | 制約 | 説明 |
| :--- | :--- | :--- | :--- |
| `id` | BigInteger | Primary Key | 投稿ID |
| `user_id` | BigInteger | Foreign Key | 発起人（リーダー）のユーザーID |
| `title` | String(100) | Nullable | タイトル（無題も許容するため空欄OK） |
| `body` | Text | Not Null | 歌詞・ポエムの本文 |
| `access_level` | Integer | Not Null, Default: 0 | **公開設定**<br>0: パブリック（誰でも閲覧・参加可）<br>1: セミオープン（誰でも閲覧可、参加は承認制）<br>2: クローズド（承認された人のみ閲覧・参加可） |
| `created_at` | Timestamp | Nullable | 投稿日時 |
| `updated_at` | Timestamp | Nullable | 更新日時 |

### 3. 参加者管理 `post_members`
`access_level` が 1（セミオープン）または 2（クローズド）のコミュニティにおいて、参加リクエストと承認状態を管理するテーブル。

| カラム名 | データ型 | 制約 | 説明 |
| :--- | :--- | :--- | :--- |
| `id` | BigInteger | Primary Key | 管理ID |
| `post_id` | BigInteger | Foreign Key | 参加対象の投稿ID |
| `user_id` | BigInteger | Foreign Key | リクエストを送ったユーザーID |
| `status` | Integer | Not Null, Default: 0 | **承認ステータス**<br>0: 承認待ち<br>1: 承認済み<br>2: 拒否 |
| `created_at` | Timestamp | Nullable | リクエスト日時 |
| `updated_at` | Timestamp | Nullable | 更新日時 |

### 4. コメント・アイデア `comments`
コミュニティ内での発言や、歌詞・メロディの提案を管理するテーブル。

| カラム名 | データ型 | 制約 | 説明 |
| :--- | :--- | :--- | :--- |
| `id` | BigInteger | Primary Key | コメントID |
| `post_id` | BigInteger | Foreign Key | 書き込み先の投稿ID |
| `user_id` | BigInteger | Foreign Key | 書き込んだユーザーID |
| `type` | Integer | Not Null, Default: 0 | **発言の種類**<br>0: 発言（感想・応援など）<br>1: 案（歌詞やメロディの具体的な提案） |
| `body` | Text | Not Null | コメント本文 |
| `audio_url` | String(255) | Nullable | 参考音源リンク（SoundCloud/YouTube等。任意） |
| `created_at` | Timestamp | Nullable | コメント日時 |
| `updated_at` | Timestamp | Nullable | 更新日時 |

## 💻 開発環境の構築 (For Developers)

本プロジェクトでは、環境構築のハードルを下げ、誰もが即座に開発に参加できるよう、Windowsネイティブの **Laravel Herd** と軽量データベースの **SQLite** を採用しています。DockerやWSLの複雑な設定は一切不要です。

### 前提条件
* [Laravel Herd](https://herd.laravel.com/windows) がインストールされていること
* Git がインストールされていること

### セットアップ手順

1. **リポジトリのクローン**
   ```bash
   git clone https://github.com/yuzu-1193/board.git
   cd [プロジェクトのディレクトリ名]