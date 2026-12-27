<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\UiFormElements\Api\Settings;

/**
 * The form in which a browser gets the description of settings
 *
 * @api
 */
interface SettingDocumentInterface
{
    /**
     * Describe settings as plain data, ready to be encoded as JSON
     *
     * Every setting has every member. A condition is `{"setting": <code or fact>, "values": [...]}`, and all the
     * conditions of `shownWhen` have to be met.
     *
     * @param list<SettingInterface> $settings
     * @return list<array{
     *     code: string,
     *     kind: string,
     *     label: string,
     *     default: mixed,
     *     options: list<array{
     *         value: string,
     *         label: string,
     *         description: string,
     *         icon: string,
     *         note: string,
     *         shownWhen: list<array{setting: string, values: list<string|bool|int>}>
     *     }>,
     *     limits: array{least: int|float|null, most: int|float|null, step: int|float|null}|null,
     *     help: string,
     *     placeholder: string,
     *     suffix: string,
     *     monospace: bool,
     *     group: string,
     *     shownWhen: list<array{setting: string, values: list<string|bool|int>}>,
     *     unavailable: string|null
     * }>
     */
    public function describe(array $settings): array;
}
