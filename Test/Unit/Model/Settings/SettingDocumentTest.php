<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\UiFormElements\Test\Unit\Model\Settings;

use Hryvinskyi\UiFormElements\Api\Settings\SettingKindInterface;
use Hryvinskyi\UiFormElements\Model\Settings\SettingDocument;
use Hryvinskyi\UiFormElements\Test\Unit\Fake\PlainSettings;
use PHPUnit\Framework\TestCase;

/**
 * The form in which a browser gets the description of settings
 */
class SettingDocumentTest extends TestCase
{
    public function testABrowserGetsEverythingAControlIsDrawnFrom(): void
    {
        $settings = PlainSettings::factory();

        $document = (new SettingDocument())->describe([
            $settings->setting(
                'engine',
                SettingKindInterface::SELECT,
                'Moved by',
                'shop',
                [
                    $settings->option('shop', 'The shop’s setting'),
                    $settings->option(
                        'other',
                        'Another one',
                        'With a library of its own.',
                        'bolt',
                        'It adds 13 KB.',
                        [$settings->condition('source', ['products'])]
                    ),
                ],
                help: 'What turns the items.',
                group: 'general',
                shownWhen: [$settings->condition('loop', [true])],
                unavailable: 'Nothing to choose from.'
            ),
            $settings->setting(
                'shade',
                SettingKindInterface::RANGE,
                'Strength',
                35,
                limits: $settings->limits(0, 80, 5),
                placeholder: 'As the shop',
                suffix: '%',
                monospace: true
            ),
        ]);

        self::assertSame([
            [
                'code' => 'engine',
                'kind' => 'select',
                'label' => 'Moved by',
                'default' => 'shop',
                'options' => [
                    [
                        'value' => 'shop',
                        'label' => 'The shop’s setting',
                        'description' => '',
                        'icon' => '',
                        'note' => '',
                        'shownWhen' => [],
                    ],
                    [
                        'value' => 'other',
                        'label' => 'Another one',
                        'description' => 'With a library of its own.',
                        'icon' => 'bolt',
                        'note' => 'It adds 13 KB.',
                        'shownWhen' => [['setting' => 'source', 'values' => ['products']]],
                    ],
                ],
                'limits' => null,
                'help' => 'What turns the items.',
                'placeholder' => '',
                'suffix' => '',
                'monospace' => false,
                'group' => 'general',
                'shownWhen' => [['setting' => 'loop', 'values' => [true]]],
                'unavailable' => 'Nothing to choose from.',
            ],
            [
                'code' => 'shade',
                'kind' => 'range',
                'label' => 'Strength',
                'default' => 35,
                'options' => [],
                'limits' => ['least' => 0, 'most' => 80, 'step' => 5],
                'help' => '',
                'placeholder' => 'As the shop',
                'suffix' => '%',
                'monospace' => true,
                'group' => '',
                'shownWhen' => [],
                'unavailable' => null,
            ],
        ], $document);
    }
}
