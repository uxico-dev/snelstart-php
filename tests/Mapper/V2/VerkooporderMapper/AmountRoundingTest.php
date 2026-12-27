<?php
/**
 * @author  IntoWebDevelopment <info@intowebdevelopment.nl>
 * @project SnelstartApiPHP
 */

declare(strict_types=1);

namespace SnelstartPHP\Tests\Mapper\V2\VerkooporderMapper;

use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use SnelstartPHP\Mapper\V2\VerkooporderMapper;
use SnelstartPHP\Utils;

class AmountRoundingTest extends TestCase
{
    /**
     * Most decimal amounts have no exact float representation: 19.99 * 100 is
     * 1998.9999999999998. Truncating that loses a cent.
     *
     * @return array<string, array{float, string}>
     */
    public function amounts(): array
    {
        return [
            "19.99" => [19.99, "1999"],
            "1.15" => [1.15, "115"],
            "exact amount" => [10.5, "1050"],
            "zero" => [0.0, "0"],
            "-19.99" => [-19.99, "-1999"],
            "-1.15" => [-1.15, "-115"],
            "negative exact amount" => [-10.5, "-1050"],
        ];
    }

    /**
     * @dataProvider amounts
     */
    public function testAmountsKeepEveryCent(float $amount, string $expectedCents): void
    {
        $verkooporderResponse = new Response(200, [], Utils::jsonEncode([
            "id" => "9d4c47d5-54ca-4960-9a9d-4f6f74811d24",
            "relatie" => [
                "id" => "44d237a9-3bbb-4b6c-8e7c-f57665c7dc16",
            ],
            "procesStatus" => "Order",
            "incassomachtiging" => null,
            "afleveradres" => null,
            "factuuradres" => null,
            "kostenplaats" => null,
            "regels" => [[
                "artikel" => null,
                "omschrijving" => "Handmatige regel",
                "stuksprijs" => $amount,
                "aantal" => 1,
                "kortingsPercentage" => 0,
                "totaal" => $amount,
            ]],
            "factuurkorting" => null,
            "totaalExclusiefBtw" => $amount,
            "totaalInclusiefBtw" => $amount,
            "verkoopfactuur" => null,
            "verkoopordersjabloon" => null,
            "verkooporderBtwIngaveModel" => null,
            "verkoopOrderStatus" => null,
        ]));

        $verkooporder = (new VerkooporderMapper())->find($verkooporderResponse);

        $this->assertSame($expectedCents, $verkooporder->getTotaalExclusiefBtw()->getAmount());
        $this->assertSame($expectedCents, $verkooporder->getTotaalInclusiefBtw()->getAmount());
        $this->assertSame($expectedCents, $verkooporder->getRegels()[0]->getStuksprijs()->getAmount());
        $this->assertSame($expectedCents, $verkooporder->getRegels()[0]->getTotaal()->getAmount());
    }
}
