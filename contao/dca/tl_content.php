<?php

declare(strict_types=1);
use Contao\CoreBundle\DataContainer\PaletteManipulator;
use Contao\Database;
/*
 * This file is part of the Contao Design Element Group Bundle.
 *
 * (c) www.green-pixelbox.de
 *
 * @license LGPL-3.0-or-later
 */

$GLOBALS['TL_DCA']['tl_content']['palettes']['gp_design_element_group'] = '
    {type_legend},type;
    {background_headline_legend},gp_deg_background_switch;
    {template_legend:hide},customTpl;
    {protected_legend:hide},protected;
    {expert_legend:hide},cssID;
    {invisible_legend:hide},invisible,start,stop
';

$GLOBALS['TL_DCA']['tl_content']['palettes']['__selector__'][] ='gp_deg_background_switch';
$GLOBALS['TL_DCA']['tl_content']['palettes']['__selector__'][] ='gp_deg_overwriteMeta';


$GLOBALS['TL_DCA']['tl_content']['subpalettes']['gp_deg_background_switch_1'] = 'singleSRC,size,gp_deg_overwriteMeta,gp_deg_ObjectPositionX,gp_deg_ObjectPositionY'; // Bild
$GLOBALS['TL_DCA']['tl_content']['subpalettes']['gp_deg_background_switch_2'] = 'playerSRC,gp_deg_VideoPositionX,gp_deg_VideoPositionY,playerOptions,playerStart,playerStop,playerPreload'; // Video

$GLOBALS['TL_DCA']['tl_content']['subpalettes']['gp_deg_overwriteMeta'] = 'alt,imageTitle';



$GLOBALS['TL_DCA']['tl_content']['fields']['gp_deg_background_switch'] = [
    'inputType' => 'select',
    'options'   => ['1', '2'],
    'reference' => [
        '1' => &$GLOBALS['TL_LANG']['tl_content']['gp_deg_background_switch_1'], // Bild
        '2' => &$GLOBALS['TL_LANG']['tl_content']['gp_deg_background_switch_2']  // Video
    ],
    'eval'      => ['includeBlankOption' => true, 'chosen' => false, 'tl_class' => 'w50', 'submitOnChange'=>true],
    'sql' => "varchar(1) NOT NULL default ''"
];
$GLOBALS['TL_DCA']['tl_content']['fields']['gp_deg_overwriteMeta'] = [
    'inputType' => 'checkbox',
    'eval'      => ['tl_class' => 'w50 m12', 'submitOnChange'=>true],
    'sql'       => array('type' => 'boolean', 'default' => false)
];

$GLOBALS['TL_DCA']['tl_content']['fields']['gp_deg_ObjectPositionX'] = array
(
    'inputType'               => 'text',
    'eval'                    => array('rgxp'=>'digit', 'maxlength'=>3, 'tl_class'=>'w50 clr', 'mandatory'=>true),
    'sql'                     => "varchar(255) NOT NULL default '50'"
);
$GLOBALS['TL_DCA']['tl_content']['fields']['gp_deg_ObjectPositionY'] = array
(
    'inputType'               => 'text',
    'eval'                    => array('rgxp'=>'digit', 'maxlength'=>3, 'tl_class'=>'w50', 'mandatory'=>true),
    'sql'                     => "varchar(255) NOT NULL default '50'"
);
$GLOBALS['TL_DCA']['tl_content']['fields']['gp_deg_VideoPositionX'] = array
(
    'inputType'               => 'text',
    'eval'                    => array('rgxp'=>'digit', 'maxlength'=>3, 'tl_class'=>'w50 clr', 'mandatory'=>true),
    'sql'                     => "varchar(255) NOT NULL default '50'"
);
$GLOBALS['TL_DCA']['tl_content']['fields']['gp_deg_VideoPositionY'] = array
(
    'inputType'               => 'text',
    'eval'                    => array('rgxp'=>'digit', 'maxlength'=>3, 'tl_class'=>'w50', 'mandatory'=>true),
    'sql'                     => "varchar(255) NOT NULL default '50'"
);

//Backend CSS einfügen
$beCss = 'bundles/gpdesignelementgroup/backend.css';
if (!\in_array($beCss, $GLOBALS['TL_CSS'] ?? [], true)) {
    $GLOBALS['TL_CSS'][] = $beCss;
}