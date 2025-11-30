<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * SchedulesFixture
 */
class SchedulesFixture extends TestFixture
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
                'day' => 'Lorem ipsum d',
                'start_time' => '04:27:22',
                'end_time' => '04:27:22',
                'teacher_id' => 1,
                'class_id' => 1,
                'subject_id' => 1,
                'classroom_id' => 1,
            ],
        ];
        parent::init();
    }
}
