<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\UiFormElements\Test\Unit\Model\Settings;

use Hryvinskyi\UiFormElements\Api\Settings\Screen;
use Hryvinskyi\UiFormElements\Api\Settings\SettingFactoryInterface;
use Hryvinskyi\UiFormElements\Api\Settings\SettingInterface;
use Hryvinskyi\UiFormElements\Api\Settings\SettingKindInterface as Kind;
use Hryvinskyi\UiFormElements\Api\Settings\SettingReaderInterface;
use Hryvinskyi\UiFormElements\Api\Settings\SettingRefusalInterface;
use Hryvinskyi\UiFormElements\Api\Settings\SettingRefusalReason;
use Hryvinskyi\UiFormElements\Api\Settings\SettingValuesInterface;
use Hryvinskyi\UiFormElements\Model\Settings\ReadingFactoryInterface;
use Hryvinskyi\UiFormElements\Model\Settings\SettingReader;
use Hryvinskyi\UiFormElements\Test\Unit\Fake\PlainSettings;
use Hryvinskyi\UiFormElements\Test\Unit\Fake\ShippedReader;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Values read against the description of their settings
 */
class SettingReaderTest extends TestCase
{
    /**
     * @var SettingFactoryInterface
     */
    private SettingFactoryInterface $settings;

    /**
     * @var SettingReaderInterface
     */
    private SettingReaderInterface $reader;

    /**
     * @inheritDoc
     */
    protected function setUp(): void
    {
        $this->settings = PlainSettings::factory();
        $this->reader = ShippedReader::create();
    }

    public function testNamesThatNoSettingHasAreRefusedByNameAndTheOthersAreRead(): void
    {
        $values = $this->reader->read(
            [$this->settings->setting('loop', Kind::SWITCH, 'Start again', true)],
            ['speed' => 3, 'loop' => false, 'colour' => 'red']
        );

        self::assertSame(
            [
                ['speed', SettingRefusalReason::Unknown, 'There is no setting “speed”.'],
                ['colour', SettingRefusalReason::Unknown, 'There is no setting “colour”.'],
            ],
            $this->refusals($values)
        );
        self::assertSame(['loop' => false], $values->getAll());
    }

    /**
     * @param \Closure(SettingFactoryInterface):SettingInterface $describe
     * @param mixed $given
     * @param string $sentence
     */
    #[DataProvider('valuesOfTheWrongKind')]
    public function testAValueItsKindCannotTakeIsRefusedByNameAndTheDefaultStands(
        \Closure $describe,
        mixed $given,
        string $sentence = '“Thing” cannot take this value.'
    ): void {
        $setting = $describe($this->settings);
        $values = $this->reader->read([$setting], ['thing' => $given]);

        self::assertSame(
            [['thing', SettingRefusalReason::WrongValue, $sentence]],
            $this->refusals($values)
        );
        self::assertSame($setting->getDefault(), $values->get('thing'));
    }

    /**
     * @return iterable<string,array{0: \Closure(SettingFactoryInterface):SettingInterface, 1: mixed, 2?: string}>
     */
    public static function valuesOfTheWrongKind(): iterable
    {
        foreach ([Kind::SELECT, Kind::SEGMENTED, Kind::RADIO, Kind::PICTURE_CHOICE] as $kind) {
            yield $kind . ': no option has the value' => [self::choice($kind), 'huge'];
        }
        yield 'switch: a word for yes' => [self::plain(Kind::SWITCH, false), 'yes'];
        yield 'fixed: anything but the value it has' => [self::plain(Kind::FIXED, 'Always shown'), 'Hidden'];
        yield 'number: digits in a text' => [self::plain(Kind::NUMBER, 6), '6'];
        yield 'number: one under the least' => [
            self::number(Kind::NUMBER, 8, 1, 48, 1),
            0,
            '“Thing” takes a number from 1 to 48.',
        ];
        yield 'number: one over the most' => [
            self::number(Kind::NUMBER, 8, 1, 48, 1),
            49,
            '“Thing” takes a number from 1 to 48.',
        ];
        yield 'number: under the least with no most' => [
            self::number(Kind::NUMBER, 6, 2, null, null),
            1.5,
            '“Thing” takes a number of 2 or more.',
        ];
        yield 'number: over the most with no least' => [
            self::number(Kind::NUMBER, 6, null, 9, null),
            10,
            '“Thing” takes a number of 9 or less.',
        ];
        yield 'number: a part of one where the steps are whole' => [
            self::number(Kind::NUMBER, 8, 1, 48, 1),
            7.5,
            '“Thing” takes whole numbers only.',
        ];
        yield 'range: over the most' => [
            self::number(Kind::RANGE, 35, 0, 80, 5),
            81,
            '“Thing” takes a number from 0 to 80.',
        ];
        yield 'text: a number' => [self::plain(Kind::TEXT, ''), 5];
        yield 'text: one character too many' => [
            static fn (SettingFactoryInterface $settings): SettingInterface => $settings->setting(
                'thing',
                Kind::TEXT,
                'Thing',
                '',
                limits: $settings->limits(null, 3)
            ),
            'Осін',
            '“Thing” takes 3 characters at most.',
        ];
        yield 'long: a list' => [self::plain(Kind::LONG, ''), ['a']];
        yield 'css: nothing in place of an empty text' => [self::plain(Kind::CSS, ''), null];
        yield 'tags: one text' => [self::plain(Kind::TAGS, []), 'New, Sale'];
        yield 'tags: a list with a number in it' => [self::plain(Kind::TAGS, []), ['New', 7]];
        yield 'category: an id in a text' => [self::plain(Kind::CATEGORY, null), '12'];
        yield 'category: no category has the id 0' => [self::plain(Kind::CATEGORY, null), 0];
        yield 'categories: one id outside a list' => [self::plain(Kind::CATEGORIES, []), 12];
        yield 'products: a list with a SKU in it' => [self::plain(Kind::PRODUCTS, []), [12, 'HW-01']];
        yield 'products: ids by a key' => [self::plain(Kind::PRODUCTS, []), ['first' => 12]];
        yield 'conditions: a tree outside a text' => [self::plain(Kind::CONDITIONS, ''), ['type' => 'group']];
        yield 'conditions: a text that is no tree' => [self::plain(Kind::CONDITIONS, ''), '{"type":'];
        yield 'conditions: a tree without a type' => [self::plain(Kind::CONDITIONS, ''), '{"conditions":[]}'];
        yield 'folder: a number' => [self::plain(Kind::FOLDER, ''), 1];
        yield 'folder: a way up' => [self::plain(Kind::FOLDER, ''), 'wysiwyg/../../etc'];
        yield 'folder: from the root of the server' => [self::plain(Kind::FOLDER, ''), '/etc'];
        yield 'folder: a backslash' => [self::plain(Kind::FOLDER, ''), 'wysiwyg\\..\\etc'];
        yield 'date: another way to write a day' => [self::plain(Kind::DATE, ''), '26.11.2026'];
        yield 'date: a day the calendar does not have' => [self::plain(Kind::DATE, ''), '2026-02-30'];
        yield 'position: none of the nine' => [self::plain(Kind::POSITION, 'middle'), 'left'];
        yield 'screens: one number for all' => [self::numbersByScreen(), 4];
        yield 'screens: a screen is missing' => [self::numbersByScreen(), ['desktop' => 4, 'tablet' => 2]];
        yield 'screens: a screen nobody knows' => [
            self::numbersByScreen(),
            ['desktop' => 4, 'tablet' => 2, 'phone' => 1, 'watch' => 1],
        ];
        yield 'screens: a number over the most on one of them' => [
            self::numbersByScreen(),
            ['desktop' => 9, 'tablet' => 2, 'phone' => 1.3],
            '“Thing” takes a number from 1 to 8.',
        ];
        yield 'screen_choice: no option has the value on one of them' => [
            self::choiceByScreen(),
            ['desktop' => 'small', 'tablet' => 'large', 'phone' => 'huge'],
        ];
    }

    /**
     * @param \Closure(SettingFactoryInterface):SettingInterface $describe
     * @param mixed $given
     * @param mixed $expected
     */
    #[DataProvider('valuesOfTheRightKind')]
    public function testAValueOfItsKindIsTaken(\Closure $describe, mixed $given, mixed $expected): void
    {
        $values = $this->reader->read([$describe($this->settings)], ['thing' => $given]);

        self::assertSame([], $this->refusals($values));
        self::assertSame($expected, $values->get('thing'));
    }

    /**
     * @return iterable<string,array{\Closure(SettingFactoryInterface):SettingInterface, mixed, mixed}>
     */
    public static function valuesOfTheRightKind(): iterable
    {
        foreach ([Kind::SELECT, Kind::SEGMENTED, Kind::RADIO, Kind::PICTURE_CHOICE] as $kind) {
            yield $kind => [self::choice($kind), 'large', 'large'];
        }
        yield 'switch' => [self::plain(Kind::SWITCH, false), true, true];
        yield 'fixed: the value it has' => [self::plain(Kind::FIXED, 'Always shown'), 'Always shown', 'Always shown'];
        yield 'number: the least' => [self::number(Kind::NUMBER, 8, 1, 48, 1), 1, 1];
        yield 'number: the most' => [self::number(Kind::NUMBER, 8, 1, 48, 1), 48, 48];
        yield 'number: a whole one written with a point' => [self::number(Kind::NUMBER, 8, 1, 48, 1), 12.0, 12];
        yield 'number: a part of one where the steps allow it' => [self::plain(Kind::NUMBER, 6), 6.5, 6.5];
        yield 'range: between two steps' => [self::number(Kind::RANGE, 35, 0, 80, 5), 37, 37];
        yield 'text: as long as it may be, counted in characters' => [
            static fn (SettingFactoryInterface $settings): SettingInterface => $settings->setting(
                'thing',
                Kind::TEXT,
                'Thing',
                '',
                limits: $settings->limits(null, 5)
            ),
            'Осінь',
            'Осінь',
        ];
        yield 'long' => [self::plain(Kind::LONG, ''), "One line\nand another", "One line\nand another"];
        yield 'css' => [self::plain(Kind::CSS, ''), '.a { color: red }', '.a { color: red }'];
        yield 'tags: without empty ones, spaces around and repeats' => [
            self::plain(Kind::TAGS, []),
            [' New ', '', 'Sale', 'New'],
            ['New', 'Sale'],
        ];
        yield 'category' => [self::plain(Kind::CATEGORY, null), 12, 12];
        yield 'category: none' => [self::plain(Kind::CATEGORY, 3), null, null];
        yield 'categories: in the order given, each once' => [
            self::plain(Kind::CATEGORIES, []),
            [30, 12, 30],
            [30, 12],
        ];
        yield 'products' => [self::plain(Kind::PRODUCTS, []), [7, 5], [7, 5]];
        yield 'conditions' => [
            self::plain(Kind::CONDITIONS, ''),
            '{"type":"group","conditions":[]}',
            '{"type":"group","conditions":[]}',
        ];
        yield 'conditions: none' => [self::plain(Kind::CONDITIONS, 'x'), '', ''];
        yield 'folder' => [self::plain(Kind::FOLDER, ''), 'wysiwyg/lookbook-autumn', 'wysiwyg/lookbook-autumn'];
        yield 'folder: none' => [self::plain(Kind::FOLDER, 'wysiwyg'), '', ''];
        yield 'date' => [self::plain(Kind::DATE, ''), '2028-02-29', '2028-02-29'];
        yield 'date: none' => [self::plain(Kind::DATE, '2026-11-26'), '', ''];
        yield 'position' => [self::plain(Kind::POSITION, 'middle'), 'bottom-left', 'bottom-left'];
        yield 'screens: each screen its number, from the widest' => [
            self::numbersByScreen(),
            ['phone' => 1.3, 'tablet' => 3, 'desktop' => 8],
            ['desktop' => 8, 'tablet' => 3, 'phone' => 1.3],
        ];
        yield 'screen_choice' => [
            self::choiceByScreen(),
            ['desktop' => 'large', 'tablet' => 'small', 'phone' => 'large'],
            ['desktop' => 'large', 'tablet' => 'small', 'phone' => 'large'],
        ];
    }

    public function testASettingWithoutAValueTakesItsDefault(): void
    {
        $values = $this->reader->read(
            [
                $this->settings->setting('loop', Kind::SWITCH, 'Start again', true),
                $this->settings->setting(
                    'cols',
                    Kind::SCREENS,
                    'Items in view',
                    ['desktop' => 4, 'tablet' => 3, 'phone' => 1.3]
                ),
                $this->settings->setting('seconds', Kind::NUMBER, 'Each one stays for', 6),
            ],
            ['seconds' => 9]
        );

        self::assertSame([], $this->refusals($values));
        self::assertTrue($values->isOn('loop'));
        self::assertSame(1.3, $values->getNumberFor('cols', Screen::Phone));
        self::assertSame(9, $values->getWhole('seconds'));
    }

    /**
     * @param array<string,mixed> $given
     * @param array<string,mixed> $facts
     * @param bool $offered
     */
    #[DataProvider('whenTheCardIsOffered')]
    public function testASettingIsOfferedOnlyWhenAllItsConditionsAreMetAndKeepsItsValueMeanwhile(
        array $given,
        array $facts,
        bool $offered
    ): void {
        $values = $this->reader->read(
            [
                $this->settings->setting('own', Kind::SWITCH, 'Of its own', true),
                $this->settings->setting(
                    'card',
                    Kind::TEXT,
                    'Card',
                    '',
                    shownWhen: [
                        $this->settings->condition('own', [true]),
                        $this->settings->condition('source', ['products', 'bundles']),
                    ]
                ),
            ],
            $given + ['card' => 'theme'],
            $facts
        );

        self::assertSame($offered, $values->isOffered('card'));
        self::assertSame('theme', $values->getText('card'));
        self::assertTrue($values->isOffered('own'));
    }

    /**
     * @return iterable<string,array{array<string,mixed>, array<string,mixed>, bool}>
     */
    public static function whenTheCardIsOffered(): iterable
    {
        yield 'both met, one by a default and one by a fact' => [[], ['source' => 'bundles'], true];
        yield 'the other setting has another value' => [['own' => false], ['source' => 'products'], false];
        yield 'the fact is another one' => [[], ['source' => 'reviews'], false];
        yield 'nothing is known of the fact' => [[], [], false];
        yield 'a fact never stands in for a setting' => [
            ['own' => false],
            ['own' => true, 'source' => 'products'],
            false,
        ];
    }

    /**
     * @param array<string,mixed> $given
     * @param string $expected
     */
    #[DataProvider('ordersByChoice')]
    public function testAnOptionThatIsNotOfferedGivesWayToTheFirstThatIs(array $given, string $expected): void
    {
        $values = $this->reader->read(
            [
                $this->settings->setting('from', Kind::SELECT, 'Which products', 'category', [
                    $this->settings->option('category', 'From a category'),
                    $this->settings->option('new', 'New'),
                ]),
                $this->settings->setting('order', Kind::SELECT, 'Order', 'position', [
                    $this->settings->option(
                        'position',
                        'As in the category',
                        shownWhen: [$this->settings->condition('from', ['category'])]
                    ),
                    $this->settings->option('newest', 'Newest first'),
                    $this->settings->option('name', 'By name'),
                ]),
            ],
            $given
        );

        self::assertSame([], $this->refusals($values));
        self::assertSame($expected, $values->getText('order'));
    }

    /**
     * @return iterable<string,array{array<string,mixed>, string}>
     */
    public static function ordersByChoice(): iterable
    {
        yield 'offered' => [['order' => 'position'], 'position'];
        yield 'chosen, and not offered any more' => [['from' => 'new', 'order' => 'position'], 'newest'];
        yield 'the default is not offered' => [['from' => 'new'], 'newest'];
        yield 'another one that is offered stays' => [['from' => 'new', 'order' => 'name'], 'name'];
    }

    public function testASettingThatIsNotAvailableKeepsTheValueItHas(): void
    {
        $values = $this->reader->read(
            [$this->settings->setting('fade', Kind::SWITCH, 'Fade', false, unavailable: 'The engine cannot.')],
            ['fade' => true]
        );

        self::assertSame([], $this->refusals($values));
        self::assertTrue($values->isOn('fade'));
    }

    public function testADescriptionOfAKindNobodyBringsIsAFaultOfTheProgram(): void
    {
        $this->expectException(\LogicException::class);
        $this->expectExceptionMessage('hologram');

        $this->reader->read([$this->settings->setting('thing', 'hologram', 'Thing', null)], []);
    }

    public function testAnItemOfTheListOfKindsThatIsNoKindIsRefusedByItsName(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('hologram');

        new SettingReader($this->createStub(ReadingFactoryInterface::class), ['hologram' => new \stdClass()]);
    }

    /**
     * @param \Closure(SettingValuesInterface):mixed $ask
     */
    #[DataProvider('questionsWithoutAnAnswer')]
    public function testAskingForAValueInAFormItDoesNotHaveIsAFaultOfTheProgram(\Closure $ask): void
    {
        $values = $this->reader->read(
            [
                $this->settings->setting('title', Kind::TEXT, 'Title', 'Bags'),
                $this->settings->setting('size', Kind::NUMBER, 'Size', 1.5),
            ],
            []
        );

        $this->expectException(\LogicException::class);
        $ask($values);
    }

    /**
     * @return iterable<string,array{\Closure(SettingValuesInterface):mixed}>
     */
    public static function questionsWithoutAnAnswer(): iterable
    {
        yield 'no setting of the name' => [static fn (SettingValuesInterface $values): mixed => $values->get('gone')];
        yield 'getText' => [static fn (SettingValuesInterface $values): string => $values->getText('size')];
        yield 'isOn' => [static fn (SettingValuesInterface $values): bool => $values->isOn('title')];
        yield 'getNumber' => [static fn (SettingValuesInterface $values): int|float => $values->getNumber('title')];
        yield 'getWhole' => [static fn (SettingValuesInterface $values): int => $values->getWhole('size')];
        yield 'getId' => [static fn (SettingValuesInterface $values): ?int => $values->getId('title')];
        yield 'getIds' => [static fn (SettingValuesInterface $values): array => $values->getIds('title')];
        yield 'getTexts' => [static fn (SettingValuesInterface $values): array => $values->getTexts('title')];
        yield 'getNumberFor' => [
            static fn (SettingValuesInterface $values): int|float => $values->getNumberFor('title', Screen::Phone),
        ];
        yield 'getTextFor' => [
            static fn (SettingValuesInterface $values): string => $values->getTextFor('title', Screen::Phone),
        ];
    }

    /**
     * What was refused, as plain lists
     *
     * @param SettingValuesInterface $values
     * @return list<array{string, SettingRefusalReason, string}>
     */
    private function refusals(SettingValuesInterface $values): array
    {
        return array_map(
            static fn (SettingRefusalInterface $refusal): array => [
                $refusal->getCode(),
                $refusal->getReason(),
                $refusal->getSentence(),
            ],
            $values->getRefusals()
        );
    }

    /**
     * @param string $kind
     * @param mixed $default
     * @return \Closure(SettingFactoryInterface):SettingInterface
     */
    private static function plain(string $kind, mixed $default): \Closure
    {
        return static fn (SettingFactoryInterface $settings): SettingInterface
            => $settings->setting('thing', $kind, 'Thing', $default);
    }

    /**
     * @param string $kind
     * @param mixed $default
     * @return \Closure(SettingFactoryInterface):SettingInterface
     */
    private static function choice(string $kind, mixed $default = 'small'): \Closure
    {
        return static fn (SettingFactoryInterface $settings): SettingInterface => $settings->setting(
            'thing',
            $kind,
            'Thing',
            $default,
            [$settings->option('small', 'S'), $settings->option('large', 'L')]
        );
    }

    /**
     * @param string $kind
     * @param int $default
     * @param int|null $least
     * @param int|null $most
     * @param int|null $step
     * @return \Closure(SettingFactoryInterface):SettingInterface
     */
    private static function number(string $kind, int $default, ?int $least, ?int $most, ?int $step): \Closure
    {
        return static fn (SettingFactoryInterface $settings): SettingInterface => $settings->setting(
            'thing',
            $kind,
            'Thing',
            $default,
            limits: $settings->limits($least, $most, $step)
        );
    }

    /**
     * @return \Closure(SettingFactoryInterface):SettingInterface
     */
    private static function numbersByScreen(): \Closure
    {
        return static fn (SettingFactoryInterface $settings): SettingInterface => $settings->setting(
            'thing',
            Kind::SCREENS,
            'Thing',
            ['desktop' => 4, 'tablet' => 3, 'phone' => 1.3],
            limits: $settings->limits(1, 8, 0.5)
        );
    }

    /**
     * @return \Closure(SettingFactoryInterface):SettingInterface
     */
    private static function choiceByScreen(): \Closure
    {
        return self::choice(
            Kind::SCREEN_CHOICE,
            ['desktop' => 'small', 'tablet' => 'small', 'phone' => 'small']
        );
    }
}
