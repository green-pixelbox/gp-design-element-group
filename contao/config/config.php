<?php
/*
 * This file is part of the Contao Design Element Group Bundle.
 *
 * (c) www.green-pixelbox.de
 *
 * @license LGPL-3.0-or-later
 */
use Contao\System;
use Symfony\Component\HttpFoundation\Request; // FQN für Request hinzufügen

// nur im Frontend einbinden
if (!System::getContainer()->get('contao.routing.scope_matcher')
    ->isBackendRequest(System::getContainer()->get('request_stack')->getCurrentRequest() ?? Request::create(''))
){
    $assetsDir = 'bundles/gpdesignelementgroup';
    $GLOBALS['TL_CSS'][] = $assetsDir . '/gp-design-element-group.css';
}else{
    $GLOBALS['TL_CSS'][] = 'bundles/gpdesignelementgroup/backend.css';
}