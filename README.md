# The Pest Slim Plugin

[![Packagist Version][icon-packagist]][link-packagist]
[![PHP from Packagist][icon-php-version]][link-packagist]
[![Packagist Downloads][icon-downloads]][link-packagist]
[![Tests Status][icon-workflow]][link-workflow]
[![Coverage Status][icon-coverage]][link-coverage]
[![License][icon-license]][link-license]

> This package is a plugin for [Pest PHP](https://pestphp.com).
The Slim Plugin for Pest gives your basic functionality for testing your API's built by Slim.

> [!NOTE]
> This is a maintained fork of [nekofar/pest-plugin-slim](https://github.com/nekofar/pest-plugin-slim) paired with [totalcms/slim-test](https://github.com/totalcms/slim-test), published as `totalcms/pest-plugin-slim`.

## Installation

To get started, install the plugin using composer:

```bash
composer require totalcms/pest-plugin-slim --dev
```


Requires Slim Framework 4, Pest 5 and PHP 8.4.1 or newer. For Pest 3 and PHP 8.1 to 8.3, use version 4.

## Usage

```php
use function TotalCMS\Slim\Pest\get;

beforeEach(function (): void {
    $app = require __DIR__ . '/../config/bootstrap.php';
        
    $this->setUpApp($app);
})
            
it('can see home page', function (): void {
    get('/')
        ->assertOk()
        ->assertSee('Welcome');
});
```

## Contributing

Please see [CONTRIBUTING](CONTRIBUTING.md) for details.

## License

The MIT License (MIT). Please see [License File](LICENSE) for more information.

---
[icon-packagist]: https://img.shields.io/packagist/v/totalcms/pest-plugin-slim.svg
[icon-php-version]: https://img.shields.io/packagist/php-v/totalcms/pest-plugin-slim.svg
[icon-coverage]: https://codecov.io/gh/totalcms/pest-plugin-slim/graph/badge.svg
[icon-license]: https://img.shields.io/github/license/totalcms/pest-plugin-slim.svg
[icon-workflow]: https://img.shields.io/github/actions/workflow/status/totalcms/pest-plugin-slim/tests.yml
[icon-downloads]: https://img.shields.io/packagist/dt/totalcms/pest-plugin-slim

[link-packagist]: https://packagist.org/packages/totalcms/pest-plugin-slim
[link-coverage]: https://codecov.io/gh/totalcms/pest-plugin-slim
[link-license]: https://github.com/totalcms/pest-plugin-slim/blob/master/LICENSE.md
[link-workflow]: https://github.com/totalcms/pest-plugin-slim/actions/workflows/tests.yml
