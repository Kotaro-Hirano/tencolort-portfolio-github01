# コーポレートサイト WordPressオリジナルテーマ

企業向けに講演・研修・経営相談を行う専門家のサイトとして制作した、WordPressのオリジナルテーマです。
公開にあたり、画像は仮画像に、会社名・人物・文章・連絡先は架空のコンサルティング会社の内容に差し替えています。

## 担当

- **範囲**：全ページコーディング、WordPress構築、サーバー設定
- **期間**：2カ月

## 使用技術

| 分類 | 内容 |
|---|---|
| CMS | WordPress（オリジナルテーマ、カスタム投稿タイプ、カスタムタクソノミー） |
| 言語 | PHP、HTML、SASS、JavaScript、jQuery |
| ライブラリ | slick、WOW.js、Animate.css |
| プラグイン | Advanced Custom Fields PRO、Custom Post Type Permalinks ほか |

## ページ構成

| ページ | 主なファイル |
|---|---|
| トップ | `front-page.php` |
| 記事一覧・分類別一覧 | `archive-articles.php`、`taxonomy-articles_*.php` |
| 記事詳細 | `single-articles.php` |
| サービス紹介（4ページ） | `page-interviews-comments.php`、`page-lecture-seminar.php`、`page-management-branding.php`、`page-training-development.php` |
| お問い合わせ（入力・確認・完了） | `page-contact.php`、`page-contact-confirmation.php`、`page-contact-thanks.php` |

## 仕様

### 更新しやすい記事機能
記事はカテゴリー、キーワード、ブランド、注目記事の4つの軸で分類できます。トップページのスライドと一覧ページは、この分類から自動で組み立てられます。「Coming Soon」を設定した記事は、新着・注目記事の欄と前後の記事へのリンクから自動で外れます。

### プラグインに頼らないお問い合わせフォーム
入力・確認・完了の3画面を自作しました。

- ブラウザとサーバーの両方で入力内容をチェック
- nonceによる不正送信対策と、隠し項目によるbot対策
- 出力時のエスケープ、送信ボタンの連打による二重送信の防止
- サービスページから開いたときは、該当する相談内容を選択済みにして表示

### 共通パーツの再利用
記事カード、フォーム、メニューなどを `template-parts/` にまとめ、複数のページで使い回しています。

## AIの利用

お問い合わせフォームの安全対策と、一部の不具合修正にClaude Codeを使用しました。

## 補足

- 記事の投稿タイプ、分類、カスタムフィールドは管理画面で登録しているため、このリポジトリだけでは記事機能は動きません。
- `asset/js/adbe-fonts.js` のキットIDと、`page-contact-thanks.php` のメールアドレスはダミーです。
- 制作実績として公開しているもので、テーマの再利用・再配布はご遠慮ください。`asset/plugin/` 内のライブラリは、それぞれのライセンスに従います。
