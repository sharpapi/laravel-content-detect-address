![SharpAPI GitHub cover](https://sharpapi.com/sharpapi-github-laravel-bg.jpg "SharpAPI Laravel Client")

# AI Address Detection for Laravel

[![Latest Version on Packagist](https://img.shields.io/packagist/v/sharpapi/laravel-content-detect-address.svg?style=flat-square)](https://packagist.org/packages/sharpapi/laravel-content-detect-address)
[![Total Downloads](https://img.shields.io/packagist/dt/sharpapi/laravel-content-detect-address.svg?style=flat-square)](https://packagist.org/packages/sharpapi/laravel-content-detect-address)

Finds postal addresses in any text and returns them as a list, using SharpAPI's [Address Detector API](https://sharpapi.com/en/catalog/ai/content-marketing-automation/address-detector).

---

## Requirements

- PHP >= 8.1
- Laravel >= 10.48.29

---

## Installation

1. Install the package via `composer`:

```bash
composer require sharpapi/laravel-content-detect-address
```

2. Register at [SharpAPI.com](https://sharpapi.com/) to obtain your API key.

3. Set the API key in your `.env` file:

```bash
SHARP_API_KEY=your_api_key_here
```

4. **[OPTIONAL]** Publish the configuration file:

```bash
php artisan vendor:publish --tag=sharpapi-content-detect-address
```

---

## Usage

`detectAddress()` submits the text and returns a status URL. `fetchResults()` polls that URL until the job is done and returns a `SharpApiJob`. A job that failed is returned too, so check `$job->status`.

```php
use GuzzleHttp\Exception\GuzzleException;
use SharpAPI\ContentDetectAddress\ContentDetectAddressService;

public function detect(ContentDetectAddressService $service)
{
    try {
        $statusUrl = $service->detectAddress('Visit us at 1600 Amphitheatre Parkway, Mountain View, CA 94043.');

        $job = $service->fetchResults($statusUrl);

        if ($job->status === 'success') {
            return $job->getResultJson();
        }
    } catch (GuzzleException $e) {
        report($e);
    }
}
```

---

## Links

Learn more about the [Address Detector API](https://sharpapi.com/en/catalog/ai/content-marketing-automation/address-detector) on SharpAPI.com.

Related APIs on SharpAPI.com:

- [Spam Detector API](https://sharpapi.com/en/catalog/ai/content-marketing-automation/spam-detector)
- [Web Scraping API](https://sharpapi.com/en/catalog/utility/web-scraping-api)
- [Keywords/Tags Generator API](https://sharpapi.com/en/catalog/ai/content-marketing-automation/keywords-tags-generator)

SharpAPI is a product of [A2Z WEB PTE. LTD.](https://a2zweb.co/).

---

## Credits

- [A2Z WEB PTE. LTD.](https://a2zweb.co/)
- [Dawid Makowski](https://github.com/makowskid)

---

## License

The MIT License (MIT).
