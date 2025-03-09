<?php

namespace App\Controller;

class CitiesController extends AppController
{
    public function index()
    {
        $query = $this->Cities->find();
        $cities = $this->paginate($query);
        $this->set(compact('cities'));
    }

    public function view($id = null)
    {
        $city = $this->Cities->get($id, ['contain' => []]);
        $this->set(compact('city'));
    }

    public function add()
    {
        $city = $this->Cities->newEmptyEntity();
        if ($this->request->is('post')) {
            $city = $this->Cities->patchEntity($city, $this->request->getData());
            if ($this->Cities->save($city)) {
                $this->Flash->success(__('The new city has been saved'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('Error. The city could not be saved. '));
        }
        $this->set(compact('city'));
    }

    public function edit($id = null)
    {
        $city = $this->Cities->get($id, ['contain' => []]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $city = $this->Cities->patchEntity($city, $this->request->getData());
            if ($this->Cities->save($city)) {
                $this->Flash->success(__('The city has been saved.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('Error. The city could not be saved.'));
        }
        $this->set(compact('city'));
    }

    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $city = $this->Cities->get($id);
        if ($this->Cities->delete($city)) {
            $this->Flash->success(__('The city has been deleted.'));
        } else {
            $this->Flash->error(__('Error. The city could not be deleted.'));
        }
        return $this->redirect(['action' => 'index']);
    }

    public function details($id = null)
    {
        $city = $this->Cities->get($id);
        if (!$city) {
            throw new \Cake\Datasource\Exception\RecordNotFoundException(__('City not found'));
        }

        $cities = $this->Cities->find()
            ->where(['Cities.country' => $city->country])
            ->all();

        $this->set(compact('city', 'cities'));
    }
}
