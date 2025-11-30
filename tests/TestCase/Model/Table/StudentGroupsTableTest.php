<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\StudentGroupsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\StudentGroupsTable Test Case
 */
class StudentGroupsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\StudentGroupsTable
     */
    protected $StudentGroups;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected $fixtures = [
        'app.StudentGroups',
        'app.Students',
        'app.UserGroups',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('StudentGroups') ? [] : ['className' => StudentGroupsTable::class];
        $this->StudentGroups = $this->getTableLocator()->get('StudentGroups', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->StudentGroups);

        parent::tearDown();
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @uses \App\Model\Table\StudentGroupsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
