<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * IssuesLabels Controller
 *
 * @property \App\Model\Table\IssuesLabelsTable $IssuesLabels
 */
class IssuesLabelsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->IssuesLabels->find()
            ->contain(['Issues', 'Labels']);
        $issuesLabels = $this->paginate($query);

        $this->set(compact('issuesLabels'));
    }

    /**
     * View method
     *
     * @param string|null $id Issues Label id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $issuesLabel = $this->IssuesLabels->get($id, contain: ['Issues', 'Labels']);
        $this->set(compact('issuesLabel'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $issuesLabel = $this->IssuesLabels->newEmptyEntity();
        if ($this->request->is('post')) {
            $issuesLabel = $this->IssuesLabels->patchEntity($issuesLabel, $this->request->getData());
            if ($this->IssuesLabels->save($issuesLabel)) {
                $this->Flash->success(__('The issues label has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The issues label could not be saved. Please, try again.'));
        }
        $issues = $this->IssuesLabels->Issues->find('list', limit: 200)->all();
        $labels = $this->IssuesLabels->Labels->find('list', limit: 200)->all();
        $this->set(compact('issuesLabel', 'issues', 'labels'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Issues Label id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $issuesLabel = $this->IssuesLabels->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $issuesLabel = $this->IssuesLabels->patchEntity($issuesLabel, $this->request->getData());
            if ($this->IssuesLabels->save($issuesLabel)) {
                $this->Flash->success(__('The issues label has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The issues label could not be saved. Please, try again.'));
        }
        $issues = $this->IssuesLabels->Issues->find('list', limit: 200)->all();
        $labels = $this->IssuesLabels->Labels->find('list', limit: 200)->all();
        $this->set(compact('issuesLabel', 'issues', 'labels'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Issues Label id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $issuesLabel = $this->IssuesLabels->get($id);
        if ($this->IssuesLabels->delete($issuesLabel)) {
            $this->Flash->success(__('The issues label has been deleted.'));
        } else {
            $this->Flash->error(__('The issues label could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * Delete confirm method
     *
     * @param string|null $id Issues Label id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function deleteConfirm($id = null)
    {
        $issuesLabel = $this->IssuesLabels->get($id);
        $this->set('issuesLabel', $issuesLabel);
    }
}
