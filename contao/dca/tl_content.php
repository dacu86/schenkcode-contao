<?php

declare(strict_types=1);

$GLOBALS['TL_DCA']['tl_content']['palettes']['schenkcode'] = '{type_legend},type,headline;{schenkcode_legend},schenkcodeShop,schenkcodeDisplay;{template_legend:hide},customTpl;{protected_legend:hide},protected;{expert_legend:hide},cssID;{invisible_legend:hide},invisible,start,stop';
$GLOBALS['TL_DCA']['tl_content']['palettes']['__selector__'][] = 'schenkcodeDisplay';
$GLOBALS['TL_DCA']['tl_content']['subpalettes']['schenkcodeDisplay_button'] = 'schenkcodeText,schenkcodeColor';

$GLOBALS['TL_DCA']['tl_content']['fields'] += [
    'schenkcodeShop' => ['inputType' => 'text', 'eval' => ['mandatory' => true, 'maxlength' => 120, 'decodeEntities' => true, 'tl_class' => 'w50'], 'sql' => "varchar(64) NOT NULL default ''"],
    'schenkcodeDisplay' => ['inputType' => 'select', 'options' => ['shop', 'button'], 'reference' => &$GLOBALS['TL_LANG']['tl_content']['schenkcodeDisplayOptions'], 'eval' => ['submitOnChange' => true, 'tl_class' => 'w50'], 'sql' => "varchar(8) NOT NULL default 'shop'"],
    'schenkcodeText' => ['inputType' => 'text', 'eval' => ['maxlength' => 80, 'tl_class' => 'w50'], 'sql' => "varchar(80) NOT NULL default ''"],
    'schenkcodeColor' => ['inputType' => 'text', 'eval' => ['maxlength' => 6, 'colorpicker' => true, 'isHexColor' => true, 'decodeEntities' => true, 'tl_class' => 'w50 wizard'], 'sql' => "varchar(6) NOT NULL default ''"],
];
