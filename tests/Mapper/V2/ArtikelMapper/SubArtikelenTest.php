<?php
/**
 * @author  IntoWebDevelopment <info@intowebdevelopment.nl>
 * @project SnelstartApiPHP
 */

declare(strict_types=1);

namespace SnelstartPHP\Tests\Mapper\V2\ArtikelMapper;

use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use SnelstartPHP\Mapper\V2\ArtikelMapper;
use SnelstartPHP\Utils;

class SubArtikelenTest extends TestCase
{
    public function testSubArtikelenAreSetOnArtikel(): void
    {
        $subArtikelData = [
            "id" => "2a8c5b0e-6f0d-4c39-9d8e-0f6f4c1f7a11",
            "artikelcode" => "SUB-1",
            "aantal" => 2.5,
        ];
        $response = new Response(200, [], Utils::jsonEncode(["subartikelen" => [$subArtikelData]]));

        $subArtikelen = (new ArtikelMapper())->find($response)->getSubArtikelen();

        $this->assertCount(1, $subArtikelen);
        $this->assertSame($subArtikelData["id"], $subArtikelen[0]->getId()->toString());
        $this->assertSame($subArtikelData["artikelcode"], $subArtikelen[0]->getArtikelcode());
        $this->assertSame($subArtikelData["aantal"], $subArtikelen[0]->getAantal());
    }
}
