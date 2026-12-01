<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerTest\Zed\MerchantProductDataImport\Business\CombinedMerchantProduct\Step;

use Codeception\Test\Unit;
use PHPUnit\Framework\MockObject\MockObject;
use ReflectionMethod;
use Spryker\Zed\MerchantProductDataImport\Business\CombinedMerchantProduct\Repository\MerchantCombinedProductRepositoryInterface;
use Spryker\Zed\MerchantProductDataImport\Business\CombinedMerchantProduct\Step\MerchantCombinedProductStockWriterStep;
use Spryker\Zed\MerchantProductDataImport\Dependency\Facade\MerchantProductDataImportToStoreFacadeInterface;
use Spryker\Zed\Stock\Business\StockFacadeInterface;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group MerchantProductDataImport
 * @group Business
 * @group CombinedMerchantProduct
 * @group Step
 * @group MerchantCombinedProductStockWriterStepTest
 * Add your own group annotations below this line
 */
class MerchantCombinedProductStockWriterStepTest extends Unit
{
    /**
     * @var string
     */
    protected const STORE_NAME_DE = 'DE';

    /**
     * @var string
     */
    protected const STORE_NAME_AT = 'AT';

    /**
     * @var array<string, array<string>>
     */
    protected const STORE_TO_WAREHOUSE_MAPPING = [
        self::STORE_NAME_DE => ['Warehouse1', 'Warehouse2'],
        self::STORE_NAME_AT => ['Warehouse2'],
    ];

    public function testGetStoreWarehousesReadsTheStoreToWarehouseMappingOnlyOnceForManyRowsAndStores(): void
    {
        // Arrange
        $stockFacadeMock = $this->createStockFacadeMock();
        $stockFacadeMock->expects($this->once())
            ->method('getStoreToWarehouseMapping')
            ->willReturn(static::STORE_TO_WAREHOUSE_MAPPING);

        $merchantCombinedProductStockWriterStep = $this->createMerchantCombinedProductStockWriterStep($stockFacadeMock);

        // Act
        $warehousesPerCall = [];
        for ($row = 0; $row < 3; $row++) {
            $warehousesPerCall[] = $this->callGetStoreWarehouses($merchantCombinedProductStockWriterStep, static::STORE_NAME_DE);
            $warehousesPerCall[] = $this->callGetStoreWarehouses($merchantCombinedProductStockWriterStep, static::STORE_NAME_AT);
        }

        // Assert
        $this->assertSame(['Warehouse1', 'Warehouse2'], $warehousesPerCall[4]);
        $this->assertSame(['Warehouse2'], $warehousesPerCall[5]);
    }

    public function testGetStoreWarehousesReturnsEmptyArrayForStoreWithoutWarehouses(): void
    {
        // Arrange
        $stockFacadeMock = $this->createStockFacadeMock();
        $stockFacadeMock->expects($this->once())
            ->method('getStoreToWarehouseMapping')
            ->willReturn(static::STORE_TO_WAREHOUSE_MAPPING);

        $merchantCombinedProductStockWriterStep = $this->createMerchantCombinedProductStockWriterStep($stockFacadeMock);

        // Act
        $warehouses = $this->callGetStoreWarehouses($merchantCombinedProductStockWriterStep, 'US');

        // Assert
        $this->assertSame([], $warehouses);
    }

    public function testGetStoreWarehousesReadsTheMappingAgainInANewStepInstance(): void
    {
        // Arrange
        $stockFacadeMock = $this->createStockFacadeMock();
        $stockFacadeMock->expects($this->exactly(2))
            ->method('getStoreToWarehouseMapping')
            ->willReturnOnConsecutiveCalls(
                static::STORE_TO_WAREHOUSE_MAPPING,
                [static::STORE_NAME_DE => ['Warehouse1', 'Warehouse2', 'Warehouse3']],
            );

        // Act
        $warehousesOfFirstImport = $this->callGetStoreWarehouses(
            $this->createMerchantCombinedProductStockWriterStep($stockFacadeMock),
            static::STORE_NAME_DE,
        );
        $warehousesOfSecondImport = $this->callGetStoreWarehouses(
            $this->createMerchantCombinedProductStockWriterStep($stockFacadeMock),
            static::STORE_NAME_DE,
        );

        // Assert
        $this->assertSame(['Warehouse1', 'Warehouse2'], $warehousesOfFirstImport);
        $this->assertSame(['Warehouse1', 'Warehouse2', 'Warehouse3'], $warehousesOfSecondImport);
    }

    protected function createStockFacadeMock(): StockFacadeInterface&MockObject
    {
        return $this->getMockBuilder(StockFacadeInterface::class)->getMock();
    }

    protected function createMerchantCombinedProductStockWriterStep(StockFacadeInterface $stockFacade): MerchantCombinedProductStockWriterStep
    {
        return new MerchantCombinedProductStockWriterStep(
            $this->getMockBuilder(MerchantCombinedProductRepositoryInterface::class)->getMock(),
            $this->getMockBuilder(MerchantProductDataImportToStoreFacadeInterface::class)->getMock(),
            $stockFacade,
        );
    }

    /**
     * @return array<string>
     */
    protected function callGetStoreWarehouses(
        MerchantCombinedProductStockWriterStep $merchantCombinedProductStockWriterStep,
        string $storeName
    ): array {
        return (new ReflectionMethod($merchantCombinedProductStockWriterStep, 'getStoreWarehouses'))
            ->invoke($merchantCombinedProductStockWriterStep, $storeName);
    }
}
