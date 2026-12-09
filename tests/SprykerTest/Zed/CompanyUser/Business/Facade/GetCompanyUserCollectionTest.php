<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\CompanyUser\Business\Facade;

use ArrayObject;
use Codeception\Test\Unit;
use DateTime;
use Generated\Shared\DataBuilder\CompanyUserCriteriaFilterBuilder;
use Generated\Shared\DataBuilder\CustomerBuilder;
use Generated\Shared\Transfer\CompanyUserCriteriaFilterTransfer;
use Generated\Shared\Transfer\CompanyUserTransfer;
use Generated\Shared\Transfer\CustomerTransfer;
use Generated\Shared\Transfer\FilterTransfer;
use Generated\Shared\Transfer\SortTransfer;
use Orm\Zed\CompanyUser\Persistence\Map\SpyCompanyUserTableMap;
use SprykerTest\Zed\CompanyUser\CompanyUserBusinessTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group CompanyUser
 * @group Business
 * @group Facade
 * @group GetCompanyUserCollectionTest
 * Add your own group annotations below this line
 */
class GetCompanyUserCollectionTest extends Unit
{
    /**
     * @var \SprykerTest\Zed\CompanyUser\CompanyUserBusinessTester
     */
    protected CompanyUserBusinessTester $tester;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tester->ensureCompanyUserTableIsEmpty();
    }

    public function testShouldReturnTransfer(): void
    {
        // Assign
        $companyUserTransfer = $this->tester->createCompanyUserTransfer();
        $companyUserCriteriaFilterTransfer = (new CompanyUserCriteriaFilterBuilder([
            CompanyUserCriteriaFilterTransfer::ID_COMPANY => $companyUserTransfer->getFkCompany(),
        ]))->build();

        // Act
        $companyUserCollectionTransfer = $this->tester
            ->getFacade()
            ->getCompanyUserCollection($companyUserCriteriaFilterTransfer);

        // Assert
        $this->assertCount(1, $companyUserCollectionTransfer->getCompanyUsers());
    }

    public function testKeepsAnOrderByThatNamesAColumnOfTheQueriedTables(): void
    {
        // Arrange
        $this->tester->createCompanyUserTransfer();
        $companyUserCriteriaFilterTransfer = (new CompanyUserCriteriaFilterTransfer())
            ->setFilter((new FilterTransfer())->setOrderBy(SpyCompanyUserTableMap::COL_ID_COMPANY_USER));

        // Act
        $companyUserCollectionTransfer = $this->tester
            ->getFacade()
            ->getCompanyUserCollection($companyUserCriteriaFilterTransfer);

        // Assert
        $this->assertCount(
            1,
            $companyUserCollectionTransfer->getCompanyUsers(),
            'A caller ordering by a real column of the query keeps working.',
        );
    }

    public function testDropsAnOrderByThatIsNotAColumnOfTheQueriedTables(): void
    {
        // Arrange
        $this->tester->createCompanyUserTransfer();
        $companyUserCriteriaFilterTransfer = (new CompanyUserCriteriaFilterTransfer())
            ->setFilter((new FilterTransfer())->setOrderBy('(SELECT 1); DROP TABLE spy_company_user; --'));

        // Act
        $companyUserCollectionTransfer = $this->tester
            ->getFacade()
            ->getCompanyUserCollection($companyUserCriteriaFilterTransfer);

        // Assert
        $this->assertCount(
            1,
            $companyUserCollectionTransfer->getCompanyUsers(),
            'An order-by the repository cannot resolve to a column is dropped instead of reaching Propel.',
        );
    }

    public function testIgnoresASortFieldOutsideTheSortableFieldMap(): void
    {
        // Arrange
        $this->tester->createCompanyUserTransfer();
        $companyUserCriteriaFilterTransfer = (new CompanyUserCriteriaFilterTransfer())
            ->addSort((new SortTransfer())->setField('spy_company_user.id_company_user; --'));

        // Act
        $companyUserCollectionTransfer = $this->tester
            ->getFacade()
            ->getCompanyUserCollection($companyUserCriteriaFilterTransfer);

        // Assert
        $this->assertCount(
            1,
            $companyUserCollectionTransfer->getCompanyUsers(),
            'A sort field absent from the sortable field map resolves to no column and is skipped.',
        );
    }

    public function testSearchTermMatchesTheFirstNameRegardlessOfCase(): void
    {
        // Arrange
        $this->createCompanyUserWithCustomerName('Gudrun', 'Baier');
        $this->createCompanyUserWithCustomerName('Ingrid', 'Weiss');

        // Act
        $companyUserTransfers = $this->findCompanyUsersBySearchTerm('gUDR');

        // Assert
        $this->assertCount(1, $companyUserTransfers);
        $this->assertSame('Gudrun', $companyUserTransfers->getIterator()->current()->getCustomerOrFail()->getFirstName());
    }

    public function testSearchTermMatchesTheLastNameRegardlessOfCase(): void
    {
        // Arrange
        $this->createCompanyUserWithCustomerName('Gudrun', 'Baier');
        $this->createCompanyUserWithCustomerName('Ingrid', 'Weiss');

        // Act
        $companyUserTransfers = $this->findCompanyUsersBySearchTerm('WEISS');

        // Assert
        $this->assertCount(1, $companyUserTransfers);
        $this->assertSame('Weiss', $companyUserTransfers->getIterator()->current()->getCustomerOrFail()->getLastName());
    }

    /**
     * The suggestion that consumes this filter shows the email, so a term read off that suggestion has to
     * find it. `customerName` searches the two name columns only and left the email unsearchable.
     */
    public function testSearchTermMatchesTheEmailRegardlessOfCase(): void
    {
        // Arrange
        $this->createCompanyUserWithCustomerName('Gudrun', 'Baier', 'gudrun.baier@example.com');
        $this->createCompanyUserWithCustomerName('Ingrid', 'Weiss', 'ingrid.weiss@example.com');

        // Act
        $companyUserTransfers = $this->findCompanyUsersBySearchTerm('INGRID.WEISS@EXAMPLE');

        // Assert
        $this->assertCount(1, $companyUserTransfers);
        $this->assertSame('ingrid.weiss@example.com', $companyUserTransfers->getIterator()->current()->getCustomerOrFail()->getEmail());
    }

    /**
     * The search term widens WHICH customer columns are matched, never WHICH customers are eligible. The
     * anonymized filter is a separate condition on the same joined table, so a match on any of the three
     * columns must still not surface a customer that filter excludes.
     */
    public function testSearchTermDoesNotReturnAnAnonymizedCustomerItMatchesOnTheLastName(): void
    {
        // Arrange
        $this->tester->createCompanyUserTransfer([
            CompanyUserTransfer::CUSTOMER => (new CustomerBuilder([
                CustomerTransfer::FIRST_NAME => 'Gudrun',
                CustomerTransfer::LAST_NAME => 'Baier',
                CustomerTransfer::ANONYMIZED_AT => new DateTime(),
            ]))->build(),
        ]);

        // Act
        $companyUserTransfers = $this->findCompanyUsersBySearchTerm('Baier');

        // Assert
        $this->assertCount(0, $companyUserTransfers);
    }

    /**
     * @return \ArrayObject<array-key, \Generated\Shared\Transfer\CompanyUserTransfer>
     */
    protected function findCompanyUsersBySearchTerm(string $searchTerm): ArrayObject
    {
        return $this->tester
            ->getFacade()
            ->getCompanyUserCollection(
                (new CompanyUserCriteriaFilterTransfer())->setSearchTerm($searchTerm),
            )
            ->getCompanyUsers();
    }

    protected function createCompanyUserWithCustomerName(
        string $firstName,
        string $lastName,
        ?string $email = null,
    ): void {
        $customerData = [
            CustomerTransfer::FIRST_NAME => $firstName,
            CustomerTransfer::LAST_NAME => $lastName,
        ];

        if ($email !== null) {
            $customerData[CustomerTransfer::EMAIL] = $email;
        }

        $this->tester->createCompanyUserTransfer([
            CompanyUserTransfer::CUSTOMER => (new CustomerBuilder($customerData))->build(),
        ]);
    }

    public function testIgnoresAnonymizedCustomersByDefault(): void
    {
        // Arrange
        $customerTransfer = (new CustomerBuilder([
            CustomerTransfer::ANONYMIZED_AT => new DateTime(),
        ]))->build();

        $this->tester->createCompanyUserTransfer(
            [CompanyUserTransfer::CUSTOMER => $customerTransfer],
        );

        $customerTransfer = (new CustomerBuilder())->build();

        $this->tester->createCompanyUserTransfer(
            [CompanyUserTransfer::CUSTOMER => $customerTransfer],
        );

        // Act
        $companyUserTransfers = $this->tester
            ->getFacade()
            ->getCompanyUserCollection(new CompanyUserCriteriaFilterTransfer())
            ->getCompanyUsers();

        // Assert
        $this->assertCount(1, $companyUserTransfers);
        $this->assertNull($companyUserTransfers->getIterator()->current()->getCustomer()->getAnonymizedAt());
    }

    public function testIncludesAnonymizedCustomersWhenRequested(): void
    {
        // Arrange
        $customerTransfer = (new CustomerBuilder([
            CustomerTransfer::ANONYMIZED_AT => new DateTime(),
        ]))->build();

        $this->tester->createCompanyUserTransfer(
            [CompanyUserTransfer::CUSTOMER => $customerTransfer],
        );

        $customerTransfer = (new CustomerBuilder())->build();

        $this->tester->createCompanyUserTransfer(
            [CompanyUserTransfer::CUSTOMER => $customerTransfer],
        );

        $companyUserCriteriaFilterTransfer = (new CompanyUserCriteriaFilterTransfer())->setIncludeAnonymizedCustomers(true);

        // Act
        $companyUserCollectionTransfer = $this->tester
            ->getFacade()
            ->getCompanyUserCollection($companyUserCriteriaFilterTransfer);

        // Assert
        $this->assertCount(2, $companyUserCollectionTransfer->getCompanyUsers());
    }
}
