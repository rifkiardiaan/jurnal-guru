<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * TeacherGroups Controller
 *
 * @property \App\Model\Table\TeacherGroupsTable $TeacherGroups
 * @method \App\Model\Entity\TeacherGroup[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class TeacherGroupsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Teachers', 'UserGroups'],
        ];
        $teacherGroups = $this->paginate($this->TeacherGroups);

        $this->set(compact('teacherGroups'));
    }

    /**
     * View method
     *
     * @param string|null $id Teacher Group id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $teacherGroup = $this->TeacherGroups->get($id, [
            'contain' => ['Teachers', 'UserGroups'],
        ]);

        $this->set(compact('teacherGroup'));
    }


    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $teacherGroup = $this->TeacherGroups->newEmptyEntity();
        if ($this->request->is('post')) {
            $teacherGroup = $this->TeacherGroups->patchEntity($teacherGroup, $this->request->getData());
            if ($this->TeacherGroups->save($teacherGroup)) {
                $this->Flash->success(__('The {0} has been saved.', 'Teacher Group'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The {0} could not be saved. Please, try again.', 'Teacher Group'));
        }
        $teachers = $this->TeacherGroups->Teachers->find('list', ['limit' => 200]);
        $userGroups = $this->TeacherGroups->UserGroups->find('list', ['limit' => 200]);
        $this->set(compact('teacherGroup', 'teachers', 'userGroups'));
    }


    /**
     * Edit method
     *
     * @param string|null $id Teacher Group id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $teacherGroup = $this->TeacherGroups->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $teacherGroup = $this->TeacherGroups->patchEntity($teacherGroup, $this->request->getData());
            if ($this->TeacherGroups->save($teacherGroup)) {
                $this->Flash->success(__('The {0} has been saved.', 'Teacher Group'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The {0} could not be saved. Please, try again.', 'Teacher Group'));
        }
        $teachers = $this->TeacherGroups->Teachers->find('list', ['limit' => 200]);
        $userGroups = $this->TeacherGroups->UserGroups->find('list', ['limit' => 200]);
        $this->set(compact('teacherGroup', 'teachers', 'userGroups'));
    }


    /**
     * Delete method
     *
     * @param string|null $id Teacher Group id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $teacherGroup = $this->TeacherGroups->get($id);
        if ($this->TeacherGroups->delete($teacherGroup)) {
            $this->Flash->success(__('The {0} has been deleted.', 'Teacher Group'));
        } else {
            $this->Flash->error(__('The {0} could not be deleted. Please, try again.', 'Teacher Group'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
