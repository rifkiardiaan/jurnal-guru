<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * StudentGroups Controller
 *
 * @property \App\Model\Table\StudentGroupsTable $StudentGroups
 * @method \App\Model\Entity\StudentGroup[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class StudentGroupsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Students', 'UserGroups'],
        ];
        $studentGroups = $this->paginate($this->StudentGroups);

        $this->set(compact('studentGroups'));
    }

    /**
     * View method
     *
     * @param string|null $id Student Group id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $studentGroup = $this->StudentGroups->get($id, [
            'contain' => ['Students', 'UserGroups'],
        ]);

        $this->set(compact('studentGroup'));
    }


    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $studentGroup = $this->StudentGroups->newEmptyEntity();
        if ($this->request->is('post')) {
            $studentGroup = $this->StudentGroups->patchEntity($studentGroup, $this->request->getData());
            if ($this->StudentGroups->save($studentGroup)) {
                $this->Flash->success(__('The {0} has been saved.', 'Student Group'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The {0} could not be saved. Please, try again.', 'Student Group'));
        }
        $students = $this->StudentGroups->Students->find('list', ['limit' => 200]);
        $userGroups = $this->StudentGroups->UserGroups->find('list', ['limit' => 200]);
        $this->set(compact('studentGroup', 'students', 'userGroups'));
    }


    /**
     * Edit method
     *
     * @param string|null $id Student Group id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $studentGroup = $this->StudentGroups->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $studentGroup = $this->StudentGroups->patchEntity($studentGroup, $this->request->getData());
            if ($this->StudentGroups->save($studentGroup)) {
                $this->Flash->success(__('The {0} has been saved.', 'Student Group'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The {0} could not be saved. Please, try again.', 'Student Group'));
        }
        $students = $this->StudentGroups->Students->find('list', ['limit' => 200]);
        $userGroups = $this->StudentGroups->UserGroups->find('list', ['limit' => 200]);
        $this->set(compact('studentGroup', 'students', 'userGroups'));
    }


    /**
     * Delete method
     *
     * @param string|null $id Student Group id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $studentGroup = $this->StudentGroups->get($id);
        if ($this->StudentGroups->delete($studentGroup)) {
            $this->Flash->success(__('The {0} has been deleted.', 'Student Group'));
        } else {
            $this->Flash->error(__('The {0} could not be deleted. Please, try again.', 'Student Group'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
