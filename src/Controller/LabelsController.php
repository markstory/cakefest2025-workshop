<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Labels Controller
 *
 * @property \App\Model\Table\LabelsTable $Labels
 */
class LabelsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Labels->find()
            ->contain(['Organizations']);
        $labels = $this->paginate($query);

        $this->set(compact('labels'));
    }

    /**
     * View method
     *
     * @param string|null $slug Label slug.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($slug = null)
    {
        $label = $this->Labels->findBySlug($slug)
            ->contain(['Organizations', 'Issues'])
            ->firstOrFail();
        $this->set(compact('label'));
    }
    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $label = $this->Labels->newEmptyEntity();
        if ($this->request->is('post')) {
            $label = $this->Labels->patchEntity($label, $this->request->getData());
            if ($this->Labels->save($label)) {
                $this->Flash->success(__('The label has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The label could not be saved. Please, try again.'));
        }
        $organizations = $this->Labels->Organizations->find('list', limit: 200)->all();
        $issues = $this->Labels->Issues->find('list', limit: 200)->all();
        $this->set(compact('label', 'organizations', 'issues'));
    }

    /**
     * Edit method
     *
     * @param string|null $slug Label slug.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($slug = null)
    {
        $label = $this->Labels->findBySlug($slug)
            ->contain(['Issues'])
            ->firstOrFail();
        if ($this->request->is(['patch', 'post', 'put'])) {
            $label = $this->Labels->patchEntity($label, $this->request->getData());
            if ($this->Labels->save($label)) {
                $this->Flash->success(__('The label has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The label could not be saved. Please, try again.'));
        }
        $organizations = $this->Labels->Organizations->find('list', limit: 200)->all();
        $issues = $this->Labels->Issues->find('list', limit: 200)->all();
        $this->set(compact('label', 'organizations', 'issues'));
    }
    /**
     * Delete method
     *
     * @param string|null $slug Label slug.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($slug = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $label = $this->Labels->findBySlug($slug)->firstOrFail();
        if ($this->Labels->delete($label)) {
            $this->Flash->success(__('The label has been deleted.'));
        } else {
            $this->Flash->error(__('The label could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * Delete confirm method
     *
     * @param string|null $slug Label slug.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function deleteConfirm($slug = null)
    {
        $label = $this->Labels->findBySlug($slug)->firstOrFail();
        $this->set('label', $label);
    }
}
