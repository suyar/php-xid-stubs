# XID stubs for PHP

**English** · [简体中文](README.zh-CN.md)

Get completion, signature help, hover documentation and navigation for `Xid\Id` in PHP 8.2+ projects. The [native extension](https://github.com/suyar/php-xid) provides the runtime. These declarations work on development machines without the extension.

## Install

In your application directory, install the [Composer development package](https://packagist.org/packages/suyar/php-xid-stubs).

```sh
composer require --dev suyar/php-xid-stubs
```

Each stable extension release has a matching stubs release. To pin the declarations to the extension installed on your application server, check `php --ri xid` there. Replace `X.Y.Z` in `composer require --dev suyar/php-xid-stubs:X.Y.Z` with that version.

To run the application, install the extension separately with `pie install suyar/php-xid`. This package has no autoloader and does not satisfy an `ext-xid` requirement. Never include `xid.stub.php` at runtime. Use `composer install --no-dev` for production.

## Editors

- **VS Code**. Install [PHP Intelephense](https://marketplace.visualstudio.com/items?itemName=bmewburn.vscode-intelephense-client) and open the folder containing your application's `composer.json`. If you exclude `vendor` from indexing, allow `vendor/suyar/php-xid-stubs` or add its absolute path to `intelephense.environment.includePaths`.
- **PhpStorm**. Open the Composer project and let it finish indexing. Check **Settings → PHP → Composer → Add packages as libraries**. If necessary, add the package directory to **PHP → Include Path**.
- **Other PHP editors**. Index `vendor/suyar/php-xid-stubs/xid.stub.php` as a PHP source file. Without Composer, choose the [release matching your extension](https://github.com/suyar/php-xid-stubs/releases), download `xid.stub.php` from its assets and put it in a folder indexed by the editor and excluded from runtime autoloading. Use only one copy per project.

Type `$id->` inside the loop for instance methods. Jump to the definition of `bytesToIds` to check the indexed file.

```php
use Xid\Id;

$bytes = Id::stringToBytes('9m4e2mr0ui3e8a215n4g');
foreach (Id::bytesToIds(bytes: $bytes) as $id) {
    echo $id->toDateTime()->format(DATE_ATOM);
}
```

## PHPStan

With [phpstan/extension-installer](https://github.com/phpstan/extension-installer) enabled, PHPStan discovers the declarations automatically. Otherwise include this configuration in your project's `phpstan.neon`.

```neon
includes:
    - vendor/suyar/php-xid-stubs/extension.neon
```

The package supports named arguments, `list<Id>` inference for binary batches, nullable values and integer ranges. Report issues and submit changes in the [extension repository](https://github.com/suyar/php-xid/tree/main/stubs), where CI checks the declarations against the C extension.
