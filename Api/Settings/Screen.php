<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\UiFormElements\Api\Settings;

/**
 * The three screens a setting can have a value for, from the widest
 *
 * @api
 */
enum Screen: string
{
    case Desktop = 'desktop';
    case Tablet = 'tablet';
    case Phone = 'phone';
}
