<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace Spryker\Zed\MerchantProductDataImport\Business\CombinedMerchantProduct\Repository;

use Generated\Shared\Transfer\ProductImageSetTransfer;
use Generated\Shared\Transfer\ProductImageTransfer;
use Orm\Zed\ProductImage\Persistence\SpyProductImage;
use Orm\Zed\ProductImage\Persistence\SpyProductImageSet;
use Orm\Zed\ProductImage\Persistence\SpyProductImageSetToProductImage;

interface ProductImageRepositoryInterface
{
    public function getProductImageSetEntity(
        ProductImageSetTransfer $productImageSetTransfer
    ): SpyProductImageSet;

    public function getProductImageEntity(ProductImageTransfer $productImageTransfer): SpyProductImage;

    public function getProductImageSetToProductImageRelationEntity(
        int $productImageSetId,
        int $productImageId
    ): SpyProductImageSetToProductImage;
}
