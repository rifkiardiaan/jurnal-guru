<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Schedules Controller
 *
 * @property \App\Model\Table\SchedulesTable $Schedules
 * @method \App\Model\Entity\Schedule[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class SchedulesController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Teachers', 'UserGroups', 'Subjects', 'Classrooms'],
        ];
        $schedules = $this->paginate($this->Schedules);

        $this->set(compact('schedules'));
    }

    /**
     * View method
     *
     * @param string|null $id Schedule id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $schedule = $this->Schedules->get($id, [
            'contain' => ['Teachers', 'UserGroups', 'Subjects', 'Classrooms'],
        ]);

        $this->set(compact('schedule'));
    }


    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $schedule = $this->Schedules->newEmptyEntity();
        if ($this->request->is('post')) {
            $schedule = $this->Schedules->patchEntity($schedule, $this->request->getData());
            if ($this->Schedules->save($schedule)) {
                $this->Flash->success(__('The {0} has been saved.', 'Schedule'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The {0} could not be saved. Please, try again.', 'Schedule'));
        }
        $teachers = $this->Schedules->Teachers->find('list', ['limit' => 200]);
        $userGroups = $this->Schedules->UserGroups->find('list', ['limit' => 200]);
        $subjects = $this->Schedules->Subjects->find('list', ['limit' => 200]);
        $classrooms = $this->Schedules->Classrooms->find('list', ['limit' => 200]);
        $this->set(compact('schedule', 'teachers', 'userGroups', 'subjects', 'classrooms'));
    }


    /**
     * Edit method
     *
     * @param string|null $id Schedule id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $schedule = $this->Schedules->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $schedule = $this->Schedules->patchEntity($schedule, $this->request->getData());
            if ($this->Schedules->save($schedule)) {
                $this->Flash->success(__('The {0} has been saved.', 'Schedule'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The {0} could not be saved. Please, try again.', 'Schedule'));
        }
        $teachers = $this->Schedules->Teachers->find('list', ['limit' => 200]);
        $userGroups = $this->Schedules->UserGroups->find('list', ['limit' => 200]);
        $subjects = $this->Schedules->Subjects->find('list', ['limit' => 200]);
        $classrooms = $this->Schedules->Classrooms->find('list', ['limit' => 200]);
        $this->set(compact('schedule', 'teachers', 'userGroups', 'subjects', 'classrooms'));
    }


    /**
     * Delete method
     *
     * @param string|null $id Schedule id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $schedule = $this->Schedules->get($id);
        if ($this->Schedules->delete($schedule)) {
            $this->Flash->success(__('The {0} has been deleted.', 'Schedule'));
        } else {
            $this->Flash->error(__('The {0} could not be deleted. Please, try again.', 'Schedule'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
