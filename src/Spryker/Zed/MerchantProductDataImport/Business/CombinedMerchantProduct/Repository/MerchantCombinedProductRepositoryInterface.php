<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace Spryker\Zed\MerchantProductDataImport\Business\CombinedMerchantProduct\Repository;

use Orm\Zed\Product\Persistence\SpyProduct;
use Orm\Zed\Product\Persistence\SpyProductAbstract;

interface MerchantCombinedProductRepositoryInterface
{
    public function addProductAbstract(SpyProductAbstract $productAbstractEntity): void;

    public function addProductConcrete(SpyProduct $productEntity, ?string $abstractSku = null): void;

    public function getIdProductBySku(string $sku): int;

    public function getIdProductAbstractByAbstractSku(string $sku): int;

    public function findIdProductAbstractByAbstractSku(string $sku): ?int;

    public function findIdProductBySku(string $sku): ?int;

    /**
     * @return array<string>
     */
    public function getSkuProductConcreteList(): array;

    public function getAbstractSkuByConcreteSku(string $sku): string;

    public function isProductUrlAvailable(string $productUrl): bool;

    public function markProductUrlUnavailable(string $productUrl): void;
}
