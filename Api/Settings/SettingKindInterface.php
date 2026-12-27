<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\UiFormElements\Api\Settings;

use Hryvinskyi\UiFormElements\Api\Exception\SettingValueRefusedException;

/**
 * A kind of setting: which values it takes, and in which form it gives them
 *
 * An extension point: a module adds a kind as an item of the `kinds` argument of
 * `Hryvinskyi\UiFormElements\Model\Settings\SettingReader` in its global di.xml, under the code the descriptions
 * name. The page that draws such a setting needs a control for that code. The constants are the kinds of this module,
 * each with the value it gives.
 *
 * @api
 */
interface SettingKindInterface
{
    /** A choice in a list that opens: the value of an option */
    public const SELECT = 'select';

    /** A choice among a few in one row: the value of an option */
    public const SEGMENTED = 'segmented';

    /** A choice among cards with a description: the value of an option */
    public const RADIO = 'radio';

    /** A choice among cards with a picture: the value of an option */
    public const PICTURE_CHOICE = 'picture_choice';

    /** Yes or no: a bool */
    public const SWITCH = 'switch';

    /** A value nobody can change, drawn with a lock: the default */
    public const FIXED = 'fixed';

    /** A typed number: an int, or a float where the limits allow parts */
    public const NUMBER = 'number';

    /** A number on a slider: as `number` */
    public const RANGE = 'range';

    /** A text of one line: a string */
    public const TEXT = 'text';

    /** A text of several lines: a string */
    public const LONG = 'long';

    /** Rules of a stylesheet: a string, which the owner of the setting has to check before it prints it */
    public const CSS = 'css';

    /** Words a person adds one by one: a list of strings, each once, none empty */
    public const TAGS = 'tags';

    /** One category: its id, or null for none */
    public const CATEGORY = 'category';

    /** Chosen categories: their ids in the chosen order, each once */
    public const CATEGORIES = 'categories';

    /** Chosen products: their ids in the chosen order, each once */
    public const PRODUCTS = 'products';

    /**
     * Conditions made in the expression builder: the tree as the JSON text the builder gives, '' for none
     *
     * Only the outside of the tree is looked at here; its fields and operators are the vocabulary of who asks.
     */
    public const CONDITIONS = 'conditions';

    /** A folder of the media gallery: its path from the media directory, without a slash at the ends, '' for none */
    public const FOLDER = 'folder';

    /** A day: `Y-m-d`, '' for none */
    public const DATE = 'date';

    /** One of nine places in a box: a value of `Position` */
    public const POSITION = 'position';

    /** A number for each screen: the numbers by the values of `Screen`, from the widest */
    public const SCREENS = 'screens';

    /** A choice for each screen: the values of options by the values of `Screen`, from the widest */
    public const SCREEN_CHOICE = 'screen_choice';

    /**
     * Read what a person gave into the form the kind gives values
     *
     * @param SettingInterface $setting
     * @param mixed $value as it came, from a decoded JSON document for example
     * @return mixed
     * @throws SettingValueRefusedException when the kind, the options or the limits do not allow the value
     */
    public function read(SettingInterface $setting, mixed $value): mixed;
}
