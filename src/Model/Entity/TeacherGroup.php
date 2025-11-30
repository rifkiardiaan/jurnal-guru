<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * TeacherGroup Entity
 *
 * @property int $id
 * @property int $teacher_id
 * @property int $group_id
 *
 * @property \App\Model\Entity\Teacher $teacher
 * @property \App\Model\Entity\UserGroup $user_group
 */
class TeacherGroup extends Entity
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
        'teacher' => true,
        'user_group' => true,
    ];
}
