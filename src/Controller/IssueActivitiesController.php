<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * IssueActivities Controller
 *
 * @property \App\Model\Table\IssueActivitiesTable $IssueActivities
 */
class IssueActivitiesController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->IssueActivities->find()
            ->contain(['Issues']);
        $issueActivities = $this->paginate($query);

        $this->set(compact('issueActivities'));
    }

    /**
     * View method
     *
     * @param string|null $id Issue Activity id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $issueActivity = $this->IssueActivities->get($id, contain: ['Issues']);
        $this->set(compact('issueActivity'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $issueActivity = $this->IssueActivities->newEmptyEntity();
        if ($this->request->is('post')) {
            $issueActivity = $this->IssueActivities->patchEntity($issueActivity, $this->request->getData());
            if ($this->IssueActivities->save($issueActivity)) {
                $this->Flash->success(__('The issue activity has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The issue activity could not be saved. Please, try again.'));
        }
        $issues = $this->IssueActivities->Issues->find('list', limit: 200)->all();
        $this->set(compact('issueActivity', 'issues'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Issue Activity id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $issueActivity = $this->IssueActivities->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $issueActivity = $this->IssueActivities->patchEntity($issueActivity, $this->request->getData());
            if ($this->IssueActivities->save($issueActivity)) {
                $this->Flash->success(__('The issue activity has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The issue activity could not be saved. Please, try again.'));
        }
        $issues = $this->IssueActivities->Issues->find('list', limit: 200)->all();
        $this->set(compact('issueActivity', 'issues'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Issue Activity id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $issueActivity = $this->IssueActivities->get($id);
        if ($this->IssueActivities->delete($issueActivity)) {
            $this->Flash->success(__('The issue activity has been deleted.'));
        } else {
            $this->Flash->error(__('The issue activity could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * Delete confirm method
     *
     * @param string|null $id Issue Activity id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function deleteConfirm($id = null)
    {
        $issueActivity = $this->IssueActivities->get($id);
        $this->set('issueActivity', $issueActivity);
    }
}
