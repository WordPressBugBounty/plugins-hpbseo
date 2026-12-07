=== hpb seo plugin for WordPress ===
Contributors: Allegro Marketing
Tags: hpbseo,seo,hpb18,hpb19
Requires at least: 5.3
Requires PHP: 7.4
Tested up to: 6.8
Stable tag: 3.0.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

It is plug-in which can perform a SEO measure on Wordpress. 
hpbdashboard is needed in order to operate this plug-in.

== Description ==
It is plug-in which can perform a SEO measure on Wordpress. 
hpbdashboard is needed in order to operate this plug-in. 
If this plug-in is used, advice can be seen about a title, a meta-description, a meta-keyword, the text, keyword balance, etc. 

== Installation ==

1. Upload `hpbseo` folder and all its contents to the `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress

== Screenshots ==

1. hpbseo settings page. 

== Changelog ==

= 3.0.2 =
* Security: Fixed a cross-site scripting (XSS) and cross-site request forgery (CSRF) issue on the settings page (CVE-2025-60075). Added nonce verification, capability checks, input sanitization and output escaping.
* Security: Added output escaping to the post editor meta box and to the meta tags printed on the front end.
* Security: Removed postajax.php. Keyword analysis for "content analysis" now runs inside the browser, and post content is no longer sent to an external server.
* Prevented direct access to plugin PHP files.

【日本語】
* セキュリティ：設定画面のクロスサイトスクリプティング（XSS）およびクロスサイトリクエストフォージェリ（CSRF）の脆弱性（CVE-2025-60075）を修正しました。
* セキュリティ：投稿編集画面の「ヘッダ情報」欄と、ページに出力するメタタグに無害化処理を追加しました。
* 「コンテンツ分析」の構成ワード解析を、ブラウザ内で行う方式に変更しました。記事本文が外部のサーバーへ送信されることはなくなりました。
* プラグイン内のPHPファイルへの直接アクセスを防止しました。
