<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\UiFormElements\Test\Unit\Fake;

use Hryvinskyi\UiFormElements\Api\Settings\SettingConditionInterface;
use Hryvinskyi\UiFormElements\Api\Settings\SettingConditionInterfaceFactory;
use Hryvinskyi\UiFormElements\Api\Settings\SettingFactoryInterface;
use Hryvinskyi\UiFormElements\Api\Settings\SettingInterface;
use Hryvinskyi\UiFormElements\Api\Settings\SettingInterfaceFactory;
use Hryvinskyi\UiFormElements\Api\Settings\SettingLimitsInterface;
use Hryvinskyi\UiFormElements\Api\Settings\SettingLimitsInterfaceFactory;
use Hryvinskyi\UiFormElements\Api\Settings\SettingOptionInterface;
use Hryvinskyi\UiFormElements\Api\Settings\SettingOptionInterfaceFactory;
use Hryvinskyi\UiFormElements\Model\Settings\Setting;
use Hryvinskyi\UiFormElements\Model\Settings\SettingCondition;
use Hryvinskyi\UiFormElements\Model\Settings\SettingFactoryAdapter;
use Hryvinskyi\UiFormElements\Model\Settings\SettingLimits;
use Hryvinskyi\UiFormElements\Model\Settings\SettingOption;

/**
 * The module's own factory of descriptions, over factories that create without the container
 *
 * An argument the adapter names otherwise than the constructor does is an error here, where the container drops it.
 */
class PlainSettings
{
    /**
     * Get the factory
     *
     * @return SettingFactoryInterface
     */
    public static function factory(): SettingFactoryInterface
    {
        return new SettingFactoryAdapter(
            new class extends SettingInterfaceFactory {
                public function __construct()
                {
                }

                /**
                 * @inheritDoc
                 */
                public function create(array $data = []): SettingInterface
                {
                    return (new \ReflectionClass(Setting::class))->newInstanceArgs($data);
                }
            },
            new class extends SettingOptionInterfaceFactory {
                public function __construct()
                {
                }

                /**
                 * @inheritDoc
                 */
                public function create(array $data = []): SettingOptionInterface
                {
                    return (new \ReflectionClass(SettingOption::class))->newInstanceArgs($data);
                }
            },
            new class extends SettingConditionInterfaceFactory {
                public function __construct()
                {
                }

                /**
                 * @inheritDoc
                 */
                public function create(array $data = []): SettingConditionInterface
                {
                    return (new \ReflectionClass(SettingCondition::class))->newInstanceArgs($data);
                }
            },
            new class extends SettingLimitsInterfaceFactory {
                public function __construct()
                {
                }

                /**
                 * @inheritDoc
                 */
                public function create(array $data = []): SettingLimitsInterface
                {
                    return (new \ReflectionClass(SettingLimits::class))->newInstanceArgs($data);
                }
            }
        );
    }
}
