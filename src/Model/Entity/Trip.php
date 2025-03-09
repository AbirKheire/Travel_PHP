<?php


namespace App\Model\Entity;

use Cake\ORM\Entity;

class Trip extends Entity
{
       protected array $_accessible = [
        'created' => true,
        'modified' => true,
        'title' => true,
        'user_id' => true,
        'user' => true,
    ];
}
