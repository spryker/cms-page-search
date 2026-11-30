<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Client\CmsPageSearch\ResultFormatter;

use Generated\Shared\Search\PageIndexMap;
use Generated\Shared\Transfer\PaginationSearchResultTransfer;
use Generated\Shared\Transfer\SortSearchResultTransfer;
use Spryker\Client\CmsPageSearch\Config\PaginationConfigBuilderInterface;
use Spryker\Client\CmsPageSearch\Config\SortConfigBuilderInterface;

class CmsPageSearchResultFormatter implements CmsPageSearchResultFormatterInterface
{
    public function __construct(
        protected SortConfigBuilderInterface $sortConfigBuilder,
        protected PaginationConfigBuilderInterface $paginationConfigBuilder
    ) {
    }

    /**
     * @param array<array<string, mixed>> $documentSources
     *
     * @return array<array<string, mixed>>
     */
    public function formatRawCmsPageSearchResult(array $documentSources): array
    {
        $cmsPages = [];

        foreach ($documentSources as $documentSource) {
            $cmsPages[] = $documentSource[PageIndexMap::SEARCH_RESULT_DATA];
        }

        return $cmsPages;
    }

    /**
     * @param array<string, mixed> $requestParameters
     */
    public function formatSortSearchResult(array $requestParameters): SortSearchResultTransfer
    {
        $sortParamName = $this->sortConfigBuilder->getActiveParamName($requestParameters);

        return (new SortSearchResultTransfer())
            ->setSortParamNames(array_keys($this->sortConfigBuilder->getAllSortConfigTransfers()))
            ->setCurrentSortParam($sortParamName)
            ->setCurrentSortOrder($this->sortConfigBuilder->getSortDirection($sortParamName));
    }

    /**
     * @param array<string, mixed> $requestParameters
     */
    public function formatPaginationSearchResult(int $totalHits, array $requestParameters): PaginationSearchResultTransfer
    {
        $itemsPerPage = $this->paginationConfigBuilder->getCurrentItemsPerPage($requestParameters);
        $maxPage = (int)ceil($totalHits / $itemsPerPage);
        $currentPage = min($this->paginationConfigBuilder->getCurrentPage($requestParameters), $maxPage);

        return (new PaginationSearchResultTransfer())
            ->setNumFound($totalHits)
            ->setCurrentPage($currentPage)
            ->setMaxPage($maxPage)
            ->setCurrentItemsPerPage($itemsPerPage)
            ->setConfig(clone $this->paginationConfigBuilder->getPaginationConfigTransfer());
    }
}
