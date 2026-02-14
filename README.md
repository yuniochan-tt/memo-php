![SimpleMemo](https://raw.githubusercontent.com/wiki/YasuakiHirano/simple_memo/images/simple-memo.gif)
## simple memo
phpのみで作成したEvernote風メモアプリです。
nginx1.19.1 + php7.4-fpm + mysql5.7を使用しています。

## 起動する
docker-composeを使って、下記のコマンドで起動できます。

```
docker-compose -f .docker_memo/docker-compose.yml up -d
```

## データベースの設定
### データベース作成
http://localhost:8081 からphpmyadminを開いて、下記のsqlでデータベースを作成します。

```
CREATE DATABASE simple_memo DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### テーブル作成
作成したデータベースを選択して、下記のsqlでテーブルを作成します。

```
CREATE TABLE users (
    id BIGINT NOT NULL AUTO_INCREMENT,
    name VARCHAR(255),
    email VARCHAR(255),
    password VARCHAR(255),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);
```

```
CREATE TABLE memos (
    id BIGINT NOT NULL AUTO_INCREMENT,
    user_id BIGINT NOT NULL,
    title VARCHAR(255),
    content TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);
```

## 教材
こちらで作り方や内容について解説しています。

[PHPとLaravelでEvernote風のメモアプリを作ってみよう！](https://www.techpit.jp/courses/132)
【追加実装内容】
1. カテゴリ分類機能の追加
目的: メモを目的別に整理し、視認性と検索性を向上。
技術:

PHP（フォーム入力とセッション管理）

MySQL（category列を追加）

SQL（WHERE句でカテゴリを絞り込み）
対象ファイル:  
index.php, add.php, update.php, select.php, views/index.php

2. ピン留め機能の実装
目的: 重要なメモを常に上部に表示し、優先度を明確化。
技術:

MySQL（is_pinned列を追加）

PHP（状態のトグル処理）

SQL（ORDER BY is_pinned DESC）
対象ファイル:  
pin.php, index.php, views/index.php

3. カテゴリ別フィルター機能
目的: 特定のカテゴリに属するメモだけを素早く表示。
技術:

PHP（$_GET['filter_category']で条件分岐）

SQL（WHERE category = :cat）
対象ファイル:  
index.php, views/index.php

4. キーワード検索機能
目的: タイトルや内容に含まれるキーワードでメモを検索。
技術:

PHP（$_GET['keyword']を取得）

SQL（LIKE句で部分一致検索）
対象ファイル:  
index.php, views/index.php

5. セッションによる編集中メモの保持
目的: 編集中のメモ情報をセッションに保存し、画面遷移後も状態を維持。
技術:

PHP（$_SESSION['select_memo']に保存・取得）
対象ファイル:  
select.php, add.php, update.php, index.php

デザインポイント


 1.カテゴリラベルの色分け
カテゴリごとに異なる背景色を設定し、視認性を向上。
例：Work → 黄色、Study → 青、水色、Personal → ピンク

 2.ピン留めアイコンの強調
📌アイコンを黄色で表示し、重要メモを視覚的に強調。
ホバー時に回転アニメーションを追加し、操作感を向上。

 3.アクティブメモの強調表示
選択中のメモは背景色を変更し、現在編集中であることを明確に表示。

 4.ホバーエフェクト
メモ一覧にマウスを合わせると、カードが浮き上がるような効果を追加。
→ モダンで直感的な操作感を実現。

5.カラースキームの統一
保存ボタン → 緑（成功）

削除ボタン → 赤（警告）

6.ピン → 黄色（注目）
→ アクションの意味を色で明確化。