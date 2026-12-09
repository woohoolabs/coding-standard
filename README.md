# Woohoo Labs. PHP Coding Standard

[![Latest Version on Packagist][ico-version]][link-packagist]
[![Software License][ico-license]](LICENSE)
[![Total Downloads][ico-downloads]][link-downloads]

**Woohoo Labs. PHP Coding Standard based on PSR-12, Doctrine, and Slevomat Coding Standards**

## Table of Contents

* [Introduction](#introduction)
* [Install](#install)
* [Usage](#basic-usage)
* [Versioning](#versioning)
* [Change Log](#change-log)
* [Contributing](#contributing)
* [Support](#support)
* [Credits](#credits)
* [License](#license)

## Introduction

This library provides the Woohoo Labs. Coding Standard rules for PHP CodeSniffer. It is inspired by and built upon
the [Doctrine Coding Standard](https://github.com/doctrine/coding-standard) and the [Slevomat Coding Standard](https://github.com/slevomat/coding-standard).

## Install

The only thing you need before getting started is [Composer](https://getcomposer.org).

### Install PHP Coding Standard:

To install the latest version of this library, run the command below:

```bash
$ composer require --dev woohoolabs/coding-standard
```

Version 2.5 requires PHP 7.4 or later, PHP_CodeSniffer 4.0.4 or later in the 4.x series, and Slevomat Coding Standard 8.32.0 or later in the 8.x series.

## Usage

Just add the default `phpcs.xml` file (it can be found in the root directory) to your project and you are ready to use
the Woohoo Labs. Coding Standard when running `phpcs`.

If PHPCS runs on a newer PHP version than your project supports, specify the minimum PHP version in your
`phpcs.xml`. For example, `<config name="php_version" value="70400"/>` keeps the exception variable in
`catch` blocks so the code still runs on PHP 7.4.

When a constructor promotes a property, put every parameter on its own line, including ordinary parameters.
This also applies to constructors with a single promoted property. Run `phpcbf` to apply the formatting automatically.

```php
public function __construct(
    string $namespace,
    private readonly bool $recursive = true
) {
    $this->namespace = trim($namespace, "\\");
}
```

## Versioning

This library follows [SemVer v2.0.0](https://semver.org/).

## Change Log

Please see [CHANGELOG](CHANGELOG.md) for more information on recent changes.

## Contributing

Please see [CONTRIBUTING](CONTRIBUTING.md) for details.

## Support

Please see [SUPPORT](SUPPORT.md) for details.

## Credits

- [Máté Kocsis][link-author]
- [All Contributors][link-contributors]

## License

The MIT License (MIT). Please see the [License File](LICENSE) for more information.

[ico-version]: https://img.shields.io/packagist/v/woohoolabs/coding-standard.svg
[ico-license]: https://img.shields.io/badge/license-MIT-brightgreen.svg
[ico-downloads]: https://img.shields.io/packagist/dt/woohoolabs/coding-standard.svg

[link-packagist]: https://packagist.org/packages/woohoolabs/coding-standard
[link-downloads]: https://packagist.org/packages/woohoolabs/coding-standard
[link-author]: https://github.com/kocsismate
[link-contributors]: ../../contributors
