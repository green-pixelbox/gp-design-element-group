<?php

declare(strict_types=1);

/*
 * This file is part of the Contao Design Element Group Bundle.
 *
 * (c) www.green-pixelbox.de
 *
 * @license LGPL-3.0-or-later
 */

namespace GreenPixelbox\GpDesignElementGroup\ContaoManager;

use Contao\CoreBundle\ContaoCoreBundle;
use Contao\ManagerPlugin\Bundle\BundlePluginInterface;
use Contao\ManagerPlugin\Bundle\Config\BundleConfig;
use Contao\ManagerPlugin\Bundle\Parser\ParserInterface;
use GreenPixelbox\GpDesignElementGroup\GpDesignElementGroupBundle;

class Plugin implements BundlePluginInterface
{
    public function getBundles(ParserInterface $parser): array
    {
        return [
            BundleConfig::create(GpDesignElementGroupBundle::class)
                ->setLoadAfter([ContaoCoreBundle::class]),
        ];
    }
}
