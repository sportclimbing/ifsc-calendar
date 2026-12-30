<?php declare(strict_types=1);

/**
 * @license  http://opensource.org/licenses/mit-license.php MIT
 * @link     https://github.com/nicoSWD
 * @author   Nicolas Oelgart <nico@ifsc.stream>
 */
namespace SportClimbing\IfscCalendar\Infrastructure\IFSC;

use JsonException;
use SportClimbing\IfscCalendar\Infrastructure\HttpClient\HttpClientInterface;
use SportClimbing\IfscCalendar\Infrastructure\HttpClient\HttpException;

final readonly class IFSCApiClientAuthenticator
{
    private const string IFSC_API_TOKEN_ENDPOINT = 'https://ifsc.results.info/internal_api_token';

    public function __construct(
        private HttpClientInterface $httpClient,
    ) {
    }

    /**
     * Fetches the short-lived token the IFSC result service website uses to call its own API
     *
     * @throws IFSCApiClientException
     */
    public function fetchApiToken(): string
    {
        try {
            $response = json_decode(
                json: $this->httpClient->getRetry(self::IFSC_API_TOKEN_ENDPOINT),
                flags: JSON_THROW_ON_ERROR,
            );
        } catch (HttpException|JsonException $e) {
            throw new IFSCApiClientException("Could not retrieve API token: {$e->getMessage()}");
        }

        $token = $response->internal_api_token ?? null;

        if (!is_string($token) || $token === '') {
            throw new IFSCApiClientException('Could not retrieve API token');
        }

        return $token;
    }
}
