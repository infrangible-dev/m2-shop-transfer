<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\ShopTransfer\Test\Unit\Model;

use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Stores;
use Infrangible\ShopTransfer\Model\Options;
use Infrangible\ShopTransfer\Model\StoreCodes;
use Magento\Framework\Exception\LocalizedException;
use Magento\Store\Model\Store;
use PHPUnit\Framework\TestCase;

/**
 * Tests converting the store views.
 */
class StoreCodesTest extends TestCase
{
    /**
     * The IDs are converted to codes and back, with other codes if set.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testConversion(): void
    {
        $storeCodes = $this->createStoreCodes();

        $this->assertSame(['admin'], $storeCodes->getCodes(['0']));
        $this->assertSame(['default', 'de'], $storeCodes->getCodes(['3', '1', '99']));
        $this->assertSame([3], $storeCodes->getIds(['de'], new Options()));
        $this->assertSame([3], $storeCodes->getIds(['german'], new Options(false, false, ['german' => 'de'])));
    }

    /**
     * A missing store view is an error.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testMissingStoreView(): void
    {
        $this->expectException(LocalizedException::class);

        $this->createStoreCodes()->getIds(['fr'], new Options());
    }

    /**
     * The pairs can be separated by commas or line breaks.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testParseMap(): void
    {
        $storeCodes = $this->createStoreCodes();

        $this->assertSame(['a' => 'b', 'c' => 'd', 'e' => 'f'], $storeCodes->parseMap(" a=b,c=d\r\ne=f\n"));
        $this->assertSame([], $storeCodes->parseMap(''));

        $this->expectException(LocalizedException::class);

        $storeCodes->parseMap('a');
    }

    /**
     * Creates the class with three store views.
     *
     * @return StoreCodes
     */
    private function createStoreCodes(): StoreCodes
    {
        $storeHelper = $this->createStub(Stores::class);
        $storeHelper->method('getStores')->willReturn(
            [$this->createStore(0, 'admin'), $this->createStore(1, 'default'), $this->createStore(3, 'de')]
        );

        return new StoreCodes($storeHelper, new Variables());
    }

    /**
     * Creates a store view.
     *
     * @param int $storeId
     * @param string $code
     *
     * @return Store
     */
    private function createStore(int $storeId, string $code): Store
    {
        $store = $this->createStub(Store::class);
        $store->method('getId')->willReturn((string)$storeId);
        $store->method('getCode')->willReturn($code);

        return $store;
    }
}
