<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * TeachersFixture
 */
class TeachersFixture extends TestFixture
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
                'nip' => 'Lorem ipsum dolor ',
                'name' => 'Lorem ipsum dolor sit amet',
                'phone' => 'Lorem ipsum dolor ',
                'created' => '2025-11-30 04:24:45',
                'modifed' => '2025-11-30 04:24:45',
                'user_id' => 1,
            ],
        ];
        parent::init();
    }
}
