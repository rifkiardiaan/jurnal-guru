<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Students Controller
 *
 * @property \App\Model\Table\StudentsTable $Students
 * @method \App\Model\Entity\Student[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class StudentsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Users'],
        ];
        $students = $this->paginate($this->Students);

        $this->set(compact('students'));
    }

    /**
     * View method
     *
     * @param string|null $id Student id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $student = $this->Students->get($id, [
            'contain' => ['Users', 'StudentGroups'],
        ]);

        $this->set(compact('student'));
    }


    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
 


    public function add()
{
    $student = $this->Students->newEmptyEntity();

    if ($this->request->is(['patch','post','put'])) {

        $datas = $this->request->getData();
        $photo = $this->request->getData('photo');

        // Kalau ada file diupload
        if ($photo && $photo->getError() === 0) {

            $filetype = $photo->getClientMediaType();

            // VALIDASI BENAR
            if (!in_array($filetype, ['image/jpeg','image/png','image/jpg','image/gif'])) {
                $this->Flash->error(__('File harus berupa gambar JPG, PNG, atau GIF.'));
                return $this->redirect(['action' => 'add']);
            }

            $filename = $photo->getClientFilename();
            $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

            $tempName = str_replace(" ", "-", $datas['name']);
            $filename = "student_" . strtolower($tempName) . "_" . time() . '.' . $extension;

            $targetPath = WWW_ROOT . 'img' . DS . 'students' . DS . $filename;

            $photo->moveTo($targetPath);
            $datas['photo'] = $filename;
        }

        $student = $this->Students->patchEntity($student, $datas);

        if ($this->Students->save($student)) {
            $this->Flash->success(__('The {0} has been saved.', 'Student'));
            return $this->redirect(['action' => 'index']);
        }

        $this->Flash->error(__('The {0} could not be saved. Please, try again.', 'Student'));
    }

    $users = $this->Students->Users->find('list', ['limit' => 200]);
    $this->set(compact('student', 'users'));
}

    /**
     * Edit method
     *
     * @param string|null $id Student id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $student = $this->Students->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $student = $this->Students->patchEntity($student, $this->request->getData());
            if ($this->Students->save($student)) {
                $this->Flash->success(__('The {0} has been saved.', 'Student'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The {0} could not be saved. Please, try again.', 'Student'));
        }
        $users = $this->Students->Users->find('list', ['limit' => 200]);
        $this->set(compact('student', 'users'));
    }


    /**
     * Delete method
     *
     * @param string|null $id Student id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $student = $this->Students->get($id);
        if ($this->Students->delete($student)) {
            $this->Flash->success(__('The {0} has been deleted.', 'Student'));
        } else {
            $this->Flash->error(__('The {0} could not be deleted. Please, try again.', 'Student'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
