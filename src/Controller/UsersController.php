<?php



namespace App\Controller;

class UsersController extends AppController
{
    public function beforeFilter(\Cake\Event\EventInterface $event)
    {
        parent::beforeFilter($event);
        $this->Authentication->addUnauthenticatedActions(['login', 'add']);
    }

    public function login()
    {
        $this->request->allowMethod(['get', 'post']);
        $result = $this->Authentication->getResult();

        if ($result && $result->isValid()) {
            $redirect = $this->request->getQuery('redirect', [
                'controller' => 'Trips',
                'action' => 'index',
            ]);
            return $this->redirect($redirect);
        }

        if ($this->request->is('post') && !$result->isValid()) {
            $this->Flash->error(__('Invalid username or password'));
        }
    }

    public function logout()
    {
        $result = $this->Authentication->getResult();

        if ($result && $result->isValid()) {
            $this->Authentication->logout();
            $this->Flash->success(__('See you soon :)'));
        }

        return $this->redirect(['controller' => 'Users', 'action' => 'login']);
    }

    public function index()
    {
        $query = $this->Users->find();
        $users = $this->paginate($query);
        $this->set(compact('users'));
    }

    public function view($id = null)
    {
        $user = $this->Users->get($id, ['contain' => ['Trips']]);
        $this->set(compact('user'));
    }

    public function add()
{
    $user = $this->Users->newEmptyEntity();
    if ($this->request->is('post')) {
        $data = $this->request->getData();

        // Ensure a password is provided
        if (empty($data['password'])) {
            $this->Flash->error(__('Password is required.'));
        } else {
            $user = $this->Users->patchEntity($user, $data);
            if ($this->Users->save($user)) {
                $this->Flash->success(__('The user has been saved.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('Error. The user could not be saved.'));
        }
    }
    $this->set(compact('user'));
}


public function edit($id = null)
{
    $user = $this->Users->get($id, ['contain' => []]);
    if ($this->request->is(['patch', 'post', 'put'])) {
        $data = $this->request->getData();

        // Do not update password if left blank
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user = $this->Users->patchEntity($user, $data);
        if ($this->Users->save($user)) {
            $this->Flash->success(__('The user has been saved.'));
            return $this->redirect(['action' => 'index']);
        }
        $this->Flash->error(__('Error. The user could not be saved.'));
    }
    $this->set(compact('user'));
}


    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $user = $this->Users->get($id);
        if ($this->Users->delete($user)) {
            $this->Flash->success(__('The user has been deleted.'));
        } else {
            $this->Flash->error(__('Error.The user could not be deleted.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
