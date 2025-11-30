<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Schedule Entity
 *
 * @property int $id
 * @property string $day
 * @property \Cake\I18n\Time $start_time
 * @property \Cake\I18n\Time $end_time
 * @property int $teacher_id
 * @property int $class_id
 * @property int $subject_id
 * @property int $classroom_id
 *
 * @property \App\Model\Entity\Teacher $teacher
 * @property \App\Model\Entity\UserGroup $user_group
 * @property \App\Model\Entity\Subject $subject
 * @property \App\Model\Entity\Classroom $classroom
 */
class Schedule extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected $_accessible = [
        'day' => true,
        'start_time' => true,
        'end_time' => true,
        'teacher_id' => true,
        'class_id' => true,
        'subject_id' => true,
        'classroom_id' => true,
        'teacher' => true,
        'user_group' => true,
        'subject' => true,
        'classroom' => true,
    ];
}
