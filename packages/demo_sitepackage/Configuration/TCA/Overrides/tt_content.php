<?php

declare(strict_types=1);

use B13\Container\Tca\ContainerConfiguration;
use B13\Container\Tca\Registry;
use TYPO3\CMS\Core\Utility\GeneralUtility;

defined('TYPO3') or die();

GeneralUtility::makeInstance(Registry::class)->configureContainer(
    new ContainerConfiguration(
        'demo_2cols',
        '2 Columns',
        'Two columns side by side',
        [
            [
                ['name' => 'Left', 'colPos' => 201],
                ['name' => 'Right', 'colPos' => 202],
            ],
        ],
    ),
);
