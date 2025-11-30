<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * StudentsFixture
 */
class StudentsFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'name' => 'Lorem ipsum dolor sit amet',
                'nis' => 'Lorem ipsum dolor ',
                'addres' => 'Lorem ipsum dolor sit amet',
                'phone' => 'Lorem ipsum dolor ',
                'created' => '2025-11-30 04:28:32',
                'modified' => '2025-11-30 04:28:32',
                'user_id' => 1,
            ],
        ];
        parent::init();
    }
}
