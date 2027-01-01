# PHP XID 的 IDE 声明

[English](README.md) · **简体中文**

在 PHP 8.2 及以上项目中为 `Xid\Id` 提供代码补全、参数提示、悬停文档和定义跳转。开发机无需加载扩展即可索引，运行代码时需要安装[原生扩展](https://github.com/suyar/php-xid)。

## 安装

在应用目录安装 [Composer 开发依赖](https://packagist.org/packages/suyar/php-xid-stubs)。

```sh
composer require --dev suyar/php-xid-stubs
```

每个正式版扩展都有同版本的声明包。需要锁定版本时，在应用服务器上执行 `php --ri xid`，将 `composer require --dev suyar/php-xid-stubs:X.Y.Z` 中的 `X.Y.Z` 替换为显示的扩展版本。

运行应用前，另用 `pie install suyar/php-xid` 安装原生扩展。声明包不注册自动加载，也不会满足项目的 `ext-xid` 依赖。请勿在运行时引入 `xid.stub.php`。生产部署可用 `composer install --no-dev`。

## 编辑器

- **VS Code**。安装 [PHP Intelephense](https://marketplace.visualstudio.com/items?itemName=bmewburn.vscode-intelephense-client)，打开应用的 `composer.json` 所在目录。如果已排除整个 `vendor`，请允许索引 `vendor/suyar/php-xid-stubs` 或将其绝对路径加入 `intelephense.environment.includePaths`。
- **PhpStorm**。打开 Composer 项目并等待索引完成。检查 **Settings → PHP → Composer → Add packages as libraries**。必要时将声明包目录加入 **PHP → Include Path**。
- **其他 PHP 编辑器**。将 `vendor/suyar/php-xid-stubs/xid.stub.php` 作为 PHP 源码索引。没有使用 Composer 时，请在[发布页](https://github.com/suyar/php-xid-stubs/releases)选择与扩展匹配的版本，从附件下载 `xid.stub.php`，放在编辑器可索引且不参与运行时自动加载的目录。每个项目只保留一份声明。

在循环内输入 `$id->` 查看实例方法。对 `bytesToIds` 使用跳转到定义，可以检查索引指向的文件。

```php
use Xid\Id;

$bytes = Id::stringToBytes('9m4e2mr0ui3e8a215n4g');
foreach (Id::bytesToIds(bytes: $bytes) as $id) {
    echo $id->toDateTime()->format(DATE_ATOM);
}
```

## PHPStan

启用了 [phpstan/extension-installer](https://github.com/phpstan/extension-installer) 时会自动识别声明。其他项目可在 `phpstan.neon` 中引入配置。

```neon
includes:
    - vendor/suyar/php-xid-stubs/extension.neon
```

支持命名参数、二进制批量返回的 `list<Id>` 元素推断、可空类型和整数范围。请在[扩展主仓库](https://github.com/suyar/php-xid/tree/main/stubs)反馈问题或提交修改，主仓库 CI 会对照 C 扩展校验签名。
