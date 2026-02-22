<?php

declare(strict_types=1);

namespace SharpAPI\ContentDetectAddress;

use GuzzleHttp\Exception\GuzzleException;
use InvalidArgumentException;
use SharpAPI\Core\Client\SharpApiClient;

/**
 * @api
 */
class ContentDetectAddressService extends SharpApiClient
{
    /**
     * Initializes a new instance of the class.
     *
     * @throws InvalidArgumentException if the API key is empty.
     */
    public function __construct()
    {
        parent::__construct(config('sharpapi-content-detect-address.api_key'));
        $this->setApiBaseUrl(
            config(
                'sharpapi-content-detect-address.base_url',
                'https://sharpapi.com/api/v1'
            )
        );
        $this->setApiJobStatusPollingInterval(
            (int) config(
                'sharpapi-content-detect-address.api_job_status_polling_interval',
                5)
        );
        $this->setApiJobStatusPollingWait(
            (int) config(
                'sharpapi-content-detect-address.api_job_status_polling_wait',
                180)
        );
        $this->setUserAgent('SharpAPILaravelContentDetectAddress/1.0.0');
    }

    /**
     * Detects postal/mailing addresses in the provided text content.
     * Useful for extracting address information from unstructured text.
     *
     * @throws GuzzleException
     *
     * @api
     */
    public function detectAddress(string $text): string
    {
        $response = $this->makeRequest(
            'POST',
            '/content/detect_address',
            ['content' => $text]
        );

        return $this->parseStatusUrl($response);
    }
}
