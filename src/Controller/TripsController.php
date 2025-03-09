<?php


namespace App\Controller;

class TripsController extends AppController
{
    public function index()
    {
        $query = $this->Trips->find()
            ->contain(['Users', 'Cities']);
        $trips = $this->paginate($query);

        $this->set(compact('trips'));
    }


    public function view($id = null)
    {
        $trip = $this->Trips->get($id, ['contain' => ['Users']]);
        $this->set(compact('trip'));
    }


    public function add()
{
    $trip = $this->Trips->newEmptyEntity();
    if ($this->request->is('post')) {
        $data = $this->request->getData();

        // ✅ Assign the logged-in user's ID
        $data['user_id'] = $this->Authentication->getIdentity()->get('id');

        $trip = $this->Trips->patchEntity($trip, $data, [
            'associated' => ['Cities']
        ]);

        if ($this->Trips->save($trip)) {
            $this->Flash->success(__('The trip has been saved.'));
            return $this->redirect(['action' => 'index']);
        }
        $this->Flash->error(__('Error. The trip could not be saved.'));
    }

    $cities = $this->Trips->Cities->find('list')->all();
    $this->set(compact('trip', 'cities'));
}



    public function edit($id = null)
    {
        $trip = $this->Trips->get($id, ['contain' => []]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $trip = $this->Trips->patchEntity($trip, $this->request->getData());
            if ($this->Trips->save($trip)) {
                $this->Flash->success(__('The trip has been saved.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('Error. The trip could not be saved'));
        }

        $users = $this->Trips->Users->find('list', limit: 200)->all();
        $this->set(compact('trip', 'users'));
    }

    
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $trip = $this->Trips->get($id);
        if ($this->Trips->delete($trip)) {
            $this->Flash->success(__('The trip has been deleted.'));
        } else {
            $this->Flash->error(__('Error. The trip could not be deleted.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
