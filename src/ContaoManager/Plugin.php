<?php

declare(strict_types=1);

namespace Schenkcode\GutscheineBundle\ContaoManager;

use Contao\CoreBundle\ContaoCoreBundle;
use Contao\ManagerPlugin\Bundle\BundlePluginInterface;
use Contao\ManagerPlugin\Bundle\Config\BundleConfig;
use Contao\ManagerPlugin\Bundle\Parser\ParserInterface;
use Schenkcode\GutscheineBundle\SchenkcodeGutscheineBundle;

class Plugin implements BundlePluginInterface
{
    public function getBundles(ParserInterface $parser): array
    {
        return [BundleConfig::create(SchenkcodeGutscheineBundle::class)->setLoadAfter([ContaoCoreBundle::class])];
    }
}
