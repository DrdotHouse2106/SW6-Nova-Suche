<?php declare(strict_types=1);

namespace Nova\Search\Tests\Unit;

use Nova\Search\Rules\SearchRules;
use PHPUnit\Framework\TestCase;

final class SearchRulesTest extends TestCase
{
    public function testReplacePhraseAsWholeWords(): void
    {
        self::assertSame('batterie 6v', SearchRules::replacePhrase('Batterie  6Volt', 'batterie 6volt', 'batterie 6v'));
        self::assertSame('neue batterie 6v kaufen', SearchRules::replacePhrase('neue batterie 6volt kaufen', 'batterie 6volt', 'batterie 6v'));
        self::assertSame('batterie 6volts', SearchRules::replacePhrase('batterie 6volts', 'batterie 6volt', 'batterie 6v'), 'nur ganze Wörter');
    }
}
