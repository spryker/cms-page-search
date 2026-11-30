<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Client\CmsPageSearch\ResultFormatter;

use Generated\Shared\Transfer\PaginationSearchResultTransfer;
use Generated\Shared\Transfer\SortSearchResultTransfer;

interface CmsPageSearchResultFormatterInterface
{
    /**
     * @param array<array<string, mixed>> $documentSources
     *
     * @return array<array<string, mixed>>
     */
    public function formatRawCmsPageSearchResult(array $documentSources): array;

    /**
     * @param array<string, mixed> $requestParameters
     */
    public function formatSortSearchResult(array $requestParameters): SortSearchResultTransfer;

    /**
     * @param array<string, mixed> $requestParameters
     */
    public function formatPaginationSearchResult(int $totalHits, array $requestParameters): PaginationSearchResultTransfer;
}
