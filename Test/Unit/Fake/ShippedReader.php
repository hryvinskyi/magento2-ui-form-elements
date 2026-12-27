<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\UiFormElements\Test\Unit\Fake;

use Hryvinskyi\UiFormElements\Api\Settings\SettingKindInterface;
use Hryvinskyi\UiFormElements\Api\Settings\SettingReaderInterface;
use Hryvinskyi\UiFormElements\Api\Settings\SettingRefusalInterface;
use Hryvinskyi\UiFormElements\Api\Settings\SettingRefusalInterfaceFactory;
use Hryvinskyi\UiFormElements\Api\Settings\SettingValuesInterface;
use Hryvinskyi\UiFormElements\Api\Settings\SettingValuesInterfaceFactory;
use Hryvinskyi\UiFormElements\Model\Settings\Kind\Choice;
use Hryvinskyi\UiFormElements\Model\Settings\Kind\Conditions;
use Hryvinskyi\UiFormElements\Model\Settings\Kind\Day;
use Hryvinskyi\UiFormElements\Model\Settings\Kind\EachScreen;
use Hryvinskyi\UiFormElements\Model\Settings\Kind\Fixed;
use Hryvinskyi\UiFormElements\Model\Settings\Kind\Flag;
use Hryvinskyi\UiFormElements\Model\Settings\Kind\Folder;
use Hryvinskyi\UiFormElements\Model\Settings\Kind\Number;
use Hryvinskyi\UiFormElements\Model\Settings\Kind\OneId;
use Hryvinskyi\UiFormElements\Model\Settings\Kind\Place;
use Hryvinskyi\UiFormElements\Model\Settings\Kind\SeveralIds;
use Hryvinskyi\UiFormElements\Model\Settings\Kind\Tags;
use Hryvinskyi\UiFormElements\Model\Settings\Kind\Text;
use Hryvinskyi\UiFormElements\Model\Settings\ReadingFactoryAdapter;
use Hryvinskyi\UiFormElements\Model\Settings\SettingReader;
use Hryvinskyi\UiFormElements\Model\Settings\SettingRefusal;
use Hryvinskyi\UiFormElements\Model\Settings\SettingValues;

/**
 * The reader of settings with the kinds the module brings, built without the container
 */
class ShippedReader
{
    /**
     * Get the reader
     *
     * @return SettingReaderInterface
     */
    public static function create(): SettingReaderInterface
    {
        return new SettingReader(
            new ReadingFactoryAdapter(
                new class extends SettingValuesInterfaceFactory {
                    public function __construct()
                    {
                    }

                    /**
                     * @inheritDoc
                     */
                    public function create(array $data = []): SettingValuesInterface
                    {
                        return (new \ReflectionClass(SettingValues::class))->newInstanceArgs($data);
                    }
                },
                new class extends SettingRefusalInterfaceFactory {
                    public function __construct()
                    {
                    }

                    /**
                     * @inheritDoc
                     */
                    public function create(array $data = []): SettingRefusalInterface
                    {
                        return (new \ReflectionClass(SettingRefusal::class))->newInstanceArgs($data);
                    }
                }
            ),
            self::kinds()
        );
    }

    /**
     * Get the kinds, each under its code
     *
     * @return array<string,SettingKindInterface>
     */
    private static function kinds(): array
    {
        $choice = new Choice();
        $number = new Number();
        $text = new Text();
        $ids = new SeveralIds();

        return [
            SettingKindInterface::SELECT => $choice,
            SettingKindInterface::SEGMENTED => $choice,
            SettingKindInterface::RADIO => $choice,
            SettingKindInterface::PICTURE_CHOICE => $choice,
            SettingKindInterface::SWITCH => new Flag(),
            SettingKindInterface::FIXED => new Fixed(),
            SettingKindInterface::NUMBER => $number,
            SettingKindInterface::RANGE => $number,
            SettingKindInterface::TEXT => $text,
            SettingKindInterface::LONG => $text,
            SettingKindInterface::CSS => $text,
            SettingKindInterface::TAGS => new Tags(),
            SettingKindInterface::CATEGORY => new OneId(),
            SettingKindInterface::CATEGORIES => $ids,
            SettingKindInterface::PRODUCTS => $ids,
            SettingKindInterface::CONDITIONS => new Conditions(),
            SettingKindInterface::FOLDER => new Folder(),
            SettingKindInterface::DATE => new Day(),
            SettingKindInterface::POSITION => new Place(),
            SettingKindInterface::SCREENS => new EachScreen($number),
            SettingKindInterface::SCREEN_CHOICE => new EachScreen($choice),
        ];
    }
}
