<?php

declare(strict_types=1);

namespace Schenkcode\GutscheineBundle\EventListener;

use Contao\CoreBundle\DependencyInjection\Attribute\AsCallback;
use Contao\DataContainer;
use Schenkcode\GutscheineBundle\Shop;
use Symfony\Contracts\HttpClient\Exception\ExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * Checks the shop name when an editor saves the content element. Only the shop name is sent to Schenkcode.
 */
#[AsCallback(table: 'tl_content', target: 'fields.schenkcodeShop.save')]
class ShopCheckListener
{
    public function __construct(private readonly HttpClientInterface $httpClient, private readonly string $schenkcodeUrl)
    {
    }

    public function __invoke(mixed $value, DataContainer $dc): string
    {
        $shop = Shop::clean((string) $value);
        if ('' === $shop) {
            throw new \RuntimeException($GLOBALS['TL_LANG']['SCHENKCODE']['invalidShop']);
        }

        try {
            $response = $this->httpClient->request('HEAD', rtrim($this->schenkcodeUrl, '/').'/einbau/'.rawurlencode($shop), ['timeout' => 8, 'max_redirects' => 0]);
            if (404 === $response->getStatusCode()) {
                throw new \RuntimeException($GLOBALS['TL_LANG']['SCHENKCODE']['unknownShop']);
            }
        } catch (ExceptionInterface) {
            // Schenkcode not reachable: keep the name, the website shows whether it works.
        }

        return $shop;
    }
}
