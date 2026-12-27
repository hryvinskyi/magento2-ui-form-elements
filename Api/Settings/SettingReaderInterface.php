<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\UiFormElements\Api\Settings;

/**
 * Reads the values a person gave against the description of the settings
 *
 * Nothing is thrown for a value that does not fit: it is refused by name, its setting takes the default, and the rest
 * is read. Who saves values looks at the refusals and refuses the save. Who only uses stored values goes on without
 * them, so a setting that a newer version of a module has no more does not stop a page.
 *
 * @api
 */
interface SettingReaderInterface
{
    /**
     * Read the values
     *
     * A setting without a value takes its default. Where a setting has the value of an option that is not offered
     * now, it takes the first option that is.
     *
     * @param list<SettingInterface> $settings
     * @param array<array-key,mixed> $given values by the codes of the settings
     * @param array<string,mixed> $facts what the conditions may ask about beside the settings; a setting of the same
     *     name stands before a fact
     * @return SettingValuesInterface
     * @throws \LogicException when a setting has a kind nobody registered
     */
    public function read(array $settings, array $given, array $facts = []): SettingValuesInterface;
}
