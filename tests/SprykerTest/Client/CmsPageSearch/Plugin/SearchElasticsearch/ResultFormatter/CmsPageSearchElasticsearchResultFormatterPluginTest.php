<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace SprykerTest\Client\CmsPageSearch\Plugin\SearchElasticsearch\ResultFormatter;

use Codeception\Test\Unit;
use Elastica\Query;
use Elastica\Response;
use Elastica\Result;
use Elastica\ResultSet;
use Generated\Shared\Search\PageIndexMap;
use Spryker\Client\CmsPageSearch\Plugin\SearchElasticsearch\ResultFormatter\PaginatedCmsPageResultFormatterPlugin;
use Spryker\Client\CmsPageSearch\Plugin\SearchElasticsearch\ResultFormatter\RawCmsPageSearchResultFormatterPlugin;
use Spryker\Client\CmsPageSearch\Plugin\SearchElasticsearch\ResultFormatter\SortedCmsPageSearchResultFormatterPlugin;
use SprykerTest\Client\CmsPageSearch\CmsPageSearchClientTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Client
 * @group CmsPageSearch
 * @group Plugin
 * @group SearchElasticsearch
 * @group ResultFormatter
 * @group CmsPageSearchElasticsearchResultFormatterPluginTest
 * Add your own group annotations below this line
 */
class CmsPageSearchElasticsearchResultFormatterPluginTest extends Unit
{
    /**
     * @uses \Spryker\Client\CmsPageSearch\Config\CmsPageSortConfigBuilder::DEFAULT_SORT_PARAM_KEY
     */
    protected const string SORT_PARAMETER_KEY = 'sort';

    /**
     * @uses \Spryker\Client\CmsPageSearch\CmsPageSearchConfig::SORT_PARAMETER_NAME_ASC
     */
    protected const string SORT_PARAMETER_NAME_ASC = 'name_asc';

    /**
     * @uses \Spryker\Client\CmsPageSearch\CmsPageSearchConfig::SORT_PARAMETER_NAME_DESC
     */
    protected const string SORT_PARAMETER_NAME_DESC = 'name_desc';

    /**
     * @uses \Spryker\Client\CmsPageSearch\CmsPageSearchConfig::PAGINATION_PARAMETER_NAME_PAGE
     */
    protected const string PAGINATION_PARAMETER_NAME_PAGE = 'page';

    /**
     * @uses \Spryker\Client\CmsPageSearch\CmsPageSearchConfig::PAGINATION_DEFAULT_ITEMS_PER_PAGE
     */
    protected const int PAGINATION_DEFAULT_ITEMS_PER_PAGE = 12;

    protected CmsPageSearchClientTester $tester;

    public function testRawCmsPageSearchResultFormatterPluginReturnsSearchResultDataOfEveryDocument(): void
    {
        // Arrange
        $searchResultData = [['id_cms_page' => 1], ['id_cms_page' => 2]];

        // Act
        $cmsPages = (new RawCmsPageSearchResultFormatterPlugin())->formatResult($this->createResultSet($searchResultData));

        // Assert
        $this->assertSame($searchResultData, $cmsPages);
    }

    public function testSortedCmsPageSearchResultFormatterPluginReturnsRequestedSortAndAllSortParameterNames(): void
    {
        // Arrange
        $requestParameters = [static::SORT_PARAMETER_KEY => static::SORT_PARAMETER_NAME_DESC];

        // Act
        $sortSearchResultTransfer = (new SortedCmsPageSearchResultFormatterPlugin())->formatResult($this->createResultSet([]), $requestParameters);

        // Assert
        $this->assertSame([static::SORT_PARAMETER_NAME_ASC, static::SORT_PARAMETER_NAME_DESC], $sortSearchResultTransfer->getSortParamNames());
        $this->assertSame(static::SORT_PARAMETER_NAME_DESC, $sortSearchResultTransfer->getCurrentSortParam());
    }

    public function testPaginatedCmsPageResultFormatterPluginLimitsCurrentPageToMaxPage(): void
    {
        // Arrange
        $resultSet = $this->createResultSet([], 30);

        // Act
        $paginationSearchResultTransfer = (new PaginatedCmsPageResultFormatterPlugin())
            ->formatResult($resultSet, [static::PAGINATION_PARAMETER_NAME_PAGE => 10]);

        // Assert
        $this->assertSame(30, $paginationSearchResultTransfer->getNumFound());
        $this->assertSame(3, $paginationSearchResultTransfer->getMaxPage());
        $this->assertSame(3, $paginationSearchResultTransfer->getCurrentPage());
        $this->assertSame(static::PAGINATION_DEFAULT_ITEMS_PER_PAGE, $paginationSearchResultTransfer->getCurrentItemsPerPage());
    }

    /**
     * @param array<array<string, mixed>> $searchResultData
     */
    protected function createResultSet(array $searchResultData, int $totalHits = 0): ResultSet
    {
        $results = array_map(
            fn (array $data): Result => new Result(['_source' => [PageIndexMap::SEARCH_RESULT_DATA => $data]]),
            $searchResultData,
        );

        return new ResultSet(new Response(['hits' => ['total' => ['value' => $totalHits]]]), new Query(), $results);
    }
}
