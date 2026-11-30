<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Client\CmsPageSearch\Plugin\SearchElasticsearch\ResultFormatter;

use Elastica\ResultSet;
use Generated\Shared\Transfer\SortSearchResultTransfer;
use Spryker\Client\SearchElasticsearch\Plugin\ResultFormatter\AbstractElasticsearchResultFormatterPlugin;

/**
 * @method \Spryker\Client\CmsPageSearch\CmsPageSearchFactory getFactory()
 */
class SortedCmsPageSearchResultFormatterPlugin extends AbstractElasticsearchResultFormatterPlugin
{
    public const string NAME = 'sort';

    /**
     * {@inheritDoc}
     *
     * @api
     */
    public function getName(): string
    {
        return static::NAME;
    }

    /**
     * @param array<string, mixed> $requestParameters
     */
    protected function formatSearchResult(ResultSet $searchResult, array $requestParameters): SortSearchResultTransfer
    {
        return $this->getFactory()
            ->createCmsPageSearchResultFormatter()
            ->formatSortSearchResult($requestParameters);
    }
}
