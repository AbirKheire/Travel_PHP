<?php


namespace App\Model\Entity;

use Cake\ORM\Entity;

class City extends Entity
{
    protected array $_accessible = [
        'created' => true,
        'modified' => true,
        'name' => true,
        'country' => true,
    ];
}
