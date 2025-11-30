<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\TeacherGroupsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\TeacherGroupsTable Test Case
 */
class TeacherGroupsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\TeacherGroupsTable
     */
    protected $TeacherGroups;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected $fixtures = [
        'app.TeacherGroups',
        'app.Teachers',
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
        $config = $this->getTableLocator()->exists('TeacherGroups') ? [] : ['className' => TeacherGroupsTable::class];
        $this->TeacherGroups = $this->getTableLocator()->get('TeacherGroups', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->TeacherGroups);

        parent::tearDown();
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @uses \App\Model\Table\TeacherGroupsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
