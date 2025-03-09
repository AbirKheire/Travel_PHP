<?php


namespace App\Model\Entity;

use Cake\ORM\Entity;
use Authentication\PasswordHasher\DefaultPasswordHasher;

class User extends Entity
{
    protected array $_accessible = [
        'username' => true,
        'password' => true, 
        'created' => true,
        'modified' => true
    ];

    protected function _setPassword(string $password): ?string
    {
        return (new DefaultPasswordHasher())->hash($password);
    }
}
