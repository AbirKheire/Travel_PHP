<?php


namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;


class CitiesTable extends Table
{
    public function initialize(array $config): void
{
    parent::initialize($config);

    $this->setTable('cities');
    $this->setPrimaryKey('id');

    $this->addBehavior('Timestamp');

    // ✅ Ensure many-to-many relationship with Trips
    $this->belongsToMany('Trips', [
        'foreignKey' => 'city_id',
        'targetForeignKey' => 'trip_id',
        'joinTable' => 'trips_cities'
    ]);
}


    public function validationDefault(Validator $validator): Validator {

        $validator
            ->scalar('name')
            ->maxLength('name', 100)
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

        $validator
            ->scalar('country')
            ->maxLength('country', 100)
            ->requirePresence('country', 'create')
            ->notEmptyString('country');

        return $validator;
    }
}
