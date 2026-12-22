<?php

declare(strict_types=1);

namespace Schenkcode\GutscheineBundle\Controller\ContentElement;

use Contao\ContentModel;
use Contao\CoreBundle\Controller\ContentElement\AbstractContentElementController;
use Contao\CoreBundle\DependencyInjection\Attribute\AsContentElement;
use Contao\CoreBundle\Twig\FragmentTemplate;
use Schenkcode\GutscheineBundle\Shop;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

#[AsContentElement(type: 'schenkcode', category: 'includes')]
class SchenkcodeController extends AbstractContentElementController
{
    public function __construct(private readonly string $schenkcodeUrl)
    {
    }

    protected function getResponse(FragmentTemplate $template, ContentModel $model, Request $request): Response
    {
        $base = rtrim($this->schenkcodeUrl, '/');
        $shop = Shop::clean($model->schenkcodeShop);
        $button = 'button' === $model->schenkcodeDisplay;
        $color = Shop::color($model->schenkcodeColor) ?: '#C8324A';
        $text = trim(strip_tags((string) $model->schenkcodeText)) ?: ($GLOBALS['TL_LANG']['SCHENKCODE']['buy'] ?? 'Gutschein kaufen');

        $template->set('shop', $shop);
        $template->set('button', $button);
        $template->set('text', $text);
        $template->set('color', $color);
        $template->set('text_color', Shop::textColor($color));
        $template->set('shop_url', $base.'/'.rawurlencode($shop));
        $template->set('script_url', $base.'/einbau.js');
        $template->set('backend', $this->isBackendScope($request));

        return $template->getResponse();
    }
}
