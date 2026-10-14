<?php

namespace Tests\Unit;

use App\Actions\Messages\ParseSearchSyntaxAction;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ParseSearchSyntaxArrayTest extends TestCase
{
    private const EMPTY_SHAPE = [
        'query'          => '',
        'channel'        => '',
        'is_direct'      => false,
        'from'           => '',
        'from_sender_id' => null,
        'has_file'       => false,
        'is_pinned'      => false,
        'days'           => null,
    ];

    public static function nonStringQueries(): array
    {
        return [
            'array'        => [['x']],
            'nested array' => [['a' => ['b']]],
            'integer'      => [5],
            'bool'         => [true],
            'null'         => [null],
        ];
    }

    #[DataProvider('nonStringQueries')]
    public function test_a_q_that_is_not_a_string_gives_the_empty_query_shape(mixed $q): void
    {
        $this->assertSame(self::EMPTY_SHAPE, ParseSearchSyntaxAction::execute(['q' => $q]));
    }

    public function test_a_query_param_that_is_an_array_gives_the_empty_query_shape(): void
    {
        $this->assertSame(self::EMPTY_SHAPE, ParseSearchSyntaxAction::execute(['query' => ['x']]));
    }

    public function test_array_values_for_the_other_text_params_are_ignored_not_cast(): void
    {
        $parsed = ParseSearchSyntaxAction::execute(['q' => 'budget', 'channel' => ['x'], 'from' => ['y'], 'user' => ['z']]);

        $this->assertSame('budget', $parsed['query']);
        $this->assertSame('', $parsed['channel']);
        $this->assertSame('', $parsed['from']);
    }

    public function test_a_string_q_is_still_parsed_as_before(): void
    {
        $parsed = ParseSearchSyntaxAction::execute(['q' => '  in:#General has:file budget ']);

        $this->assertSame('General', $parsed['channel']);
        $this->assertTrue($parsed['has_file']);
        $this->assertSame('budget', $parsed['query']);
    }
}
