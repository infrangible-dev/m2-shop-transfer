<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\ShopTransfer\Test\Unit\Model;

use Infrangible\ShopTransfer\Model\Exporter;
use Infrangible\ShopTransfer\Model\Importer;
use Infrangible\ShopTransfer\Model\Options;
use Infrangible\ShopTransfer\Model\Result;
use Infrangible\ShopTransfer\Model\ResultFactory;
use Infrangible\ShopTransfer\Model\Type\TypeInterface;
use Infrangible\ShopTransfer\Model\TypePool;
use Magento\Framework\Exception\LocalizedException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests the import of a file.
 */
class ImporterTest extends TestCase
{
    /**
     * An entry that fails does not stop the following ones.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testFailure(): void
    {
        $results = $this->createImporter()->import(
            $this->createJson(['test' => [['name' => 'broken'], ['name' => 'fine']], 'other' => [['name' => 'x']]]),
            null,
            new Options()
        );

        $this->assertCount(2, $results);
        $this->assertSame(Result::FAILED, $results[ 0 ]->status);
        $this->assertSame('The entry has no store view.', $results[ 0 ]->message);
        $this->assertSame(Result::CREATED, $results[ 1 ]->status);
        $this->assertSame('fine', $results[ 1 ]->name);
    }

    /**
     * Other files are rejected.
     *
     * @param string $json
     *
     * @dataProvider getInvalidFiles
     * @return void
     * @throws LocalizedException
     */
    #[DataProvider('getInvalidFiles')]
    public function testInvalidFile(string $json): void
    {
        $this->expectException(LocalizedException::class);

        $this->createImporter()->import($json, null, new Options());
    }

    /**
     * Returns invalid files.
     *
     * @return array<string, array{string}>
     */
    public static function getInvalidFiles(): array
    {
        return [
            'no JSON'       => ['<xml/>'],
            'other JSON'    => ['{"data": {}}'],
            'other version' => ['{"format": "infrangible-shop-transfer", "version": 99, "data": {}}']
        ];
    }

    /**
     * Creates the content of a file.
     *
     * @param array $data
     *
     * @phpstan-param array<string, mixed> $data
     *
     * @return string
     */
    private function createJson(array $data): string
    {
        return (string)json_encode(['format' => Exporter::FORMAT, 'version' => Exporter::VERSION, 'data' => $data]);
    }

    /**
     * Creates the importer with one type.
     *
     * @return Importer
     */
    private function createImporter(): Importer
    {
        $type = $this->createStub(TypeInterface::class);
        $type->method('getName')->willReturnCallback(static fn (array $entry): string => (string)$entry[ 'name' ]);
        $type->method('import')->willReturnCallback(
            static fn (array $entry): string => $entry[ 'name' ] === 'broken' ?
                throw new LocalizedException(__('The entry has no store view.')) : Result::CREATED
        );

        $resultFactory = $this->createStub(ResultFactory::class);
        $resultFactory->method('create')->willReturnCallback(
            static fn (array $data): Result => new Result(
                $data[ 'type' ],
                $data[ 'name' ],
                $data[ 'status' ],
                $data[ 'message' ]
            )
        );

        return new Importer(new TypePool(['test' => $type]), $resultFactory);
    }
}
