<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\UiFormElements\Api\Settings;

/**
 * Why a value was not taken
 *
 * @api
 */
enum SettingRefusalReason: string
{
    /** No setting has the name */
    case Unknown = 'unknown';

    /** The setting cannot take the value: another kind, no such option, outside the limits */
    case WrongValue = 'wrong_value';
}
