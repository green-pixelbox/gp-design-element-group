<?php

declare(strict_types=1);

/*
 * This file is part of the Contao Design Element Group Bundle.
 *
 * (c) www.green-pixelbox.de
 *
 * @license LGPL-3.0-or-later
 */

namespace GreenPixelbox\GpDesignElementGroup\Controller\ContentElement;

use Contao\ContentModel;
use Contao\CoreBundle\Controller\ContentElement\AbstractContentElementController;
use Contao\CoreBundle\DependencyInjection\Attribute\AsContentElement;
use Contao\CoreBundle\Twig\FragmentTemplate;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

use Contao\FilesModel;
use Contao\StringUtil;
use Contao\File;

#[AsContentElement(category: 'miscellaneous', nestedFragments: true)]
class GpDesignElementGroupController extends AbstractContentElementController
{
    protected function getResponse(FragmentTemplate $template, ContentModel $model, Request $request): Response
    {
        // CSS einfuegen
        $css = 'bundles/gpdesignelementgroup/gp-design-element-group.css';
        if (!\in_array($css, $GLOBALS['TL_CSS'] ?? [], true)) {
            $GLOBALS['TL_CSS'][] = $css;
        }

        // Bild
        $template->set('gp_deg_ObjectPositionX', (string) ($model->gp_deg_ObjectPositionX.'%' ?? '50%'));
        $template->set('gp_deg_ObjectPositionY', (string) ($model->gp_deg_ObjectPositionY.'%' ?? '50%'));
        $template->set('singleSRC', $model->singleSRC);
        $template->set('size', $model->size); // kann string (serialized) oder array sein, Contao akzeptiert beides
        $template->set('alt', (string) ($model->alt ?? ''));
        $template->set('imageTitle', (string) ($model->imageTitle ?? ''));
        $template->set('gp_deg_overwriteMeta', (bool) ($model->gp_deg_overwriteMeta ?? false));
        $template->set('gp_deg_background_switch', (string) ($model->gp_deg_background_switch ?? ''));

        // Video
        $template->set('gp_deg_VideoPositionX', (string) ($model->gp_deg_VideoPositionX.'%' ?? '50%'));
        $template->set('gp_deg_VideoPositionY', (string) ($model->gp_deg_VideoPositionY.'%' ?? '50%'));

        // playerSRC kann serialisiert, Array, UUID (binär/hex) oder Pfad sein
        $items = StringUtil::deserialize($model->playerSRC, true); // erzwingt Array
        $urls = [];
        $mime = [];
        foreach ($items as $item) {
            if (!is_string($item) || $item === '') {
                continue;
            }
            // binäre UUID?
            if (\strlen($item) === 16) {
                $item = StringUtil::binToUuid($item);
            }
            // hex-UUID?
            if (\preg_match('/^[0-9a-f-]{36}$/i', $item)) {
                if ($file = FilesModel::findByUuid($item)) {
                    $urls[] = (string) $file->path;
                    $file2 = new File($file->path);           // echtes File-Objekt
                    $mime[] = (string) $file2->mime;
                    continue;
                }
            } else {
                // bereits Pfad/URL
                $urls[] = $item;
            }
        }
        $template->set('playerSRC', $urls[0] ?? '');
        $template->set('player_sources', $urls);
        $template->set('mime', $mime[0] ?? '');

        // playerOptions
        $attributes = array('controls' => 'controls');
        $options = StringUtil::deserialize($model->playerOptions);
        if (\is_array($options)) {
            foreach ($options as $option) {
                if ($option == 'player_nocontrols') {
                    unset($attributes['controls']);
                } else {
                    $attributes[substr($option, 7)] = substr($option, 7);
                }
            }
        }
        $template->set('playerAttributes', implode(' ', $attributes) ?? '');

        // Start and Stop
        if ($model->playerStart || $model->playerStop) {
            $range = '#t=';

            if ($model->playerStart) {
                $range .= $model->playerStart;
            }

            if ($model->playerStop) {
                $range .= ',' . $model->playerStop;
            }
        }
        $template->set('range', (string) ($range ?? ''));

        $template->set('playerPreload', $model->playerPreload ?? '');

        return $template->getResponse();
    }
}
