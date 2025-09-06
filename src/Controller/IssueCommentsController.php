<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * IssueComments Controller
 *
 * @property \App\Model\Table\IssueCommentsTable $IssueComments
 */
class IssueCommentsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->IssueComments->find()
            ->contain(['Issues', 'Users']);
        $issueComments = $this->paginate($query);

        $this->set(compact('issueComments'));
    }

    /**
     * View method
     *
     * @param string|null $id Issue Comment id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $issueComment = $this->IssueComments->get($id, contain: ['Issues', 'Users']);
        $this->set(compact('issueComment'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $issueComment = $this->IssueComments->newEmptyEntity();
        if ($this->request->is('post')) {
            $issueComment = $this->IssueComments->patchEntity($issueComment, $this->request->getData());
            if ($this->IssueComments->save($issueComment)) {
                $this->Flash->success(__('The issue comment has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The issue comment could not be saved. Please, try again.'));
        }
        $issues = $this->IssueComments->Issues->find('list', limit: 200)->all();
        $users = $this->IssueComments->Users->find('list', limit: 200)->all();
        $this->set(compact('issueComment', 'issues', 'users'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Issue Comment id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $issueComment = $this->IssueComments->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $issueComment = $this->IssueComments->patchEntity($issueComment, $this->request->getData());
            if ($this->IssueComments->save($issueComment)) {
                $this->Flash->success(__('The issue comment has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The issue comment could not be saved. Please, try again.'));
        }
        $issues = $this->IssueComments->Issues->find('list', limit: 200)->all();
        $users = $this->IssueComments->Users->find('list', limit: 200)->all();
        $this->set(compact('issueComment', 'issues', 'users'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Issue Comment id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $issueComment = $this->IssueComments->get($id);
        if ($this->IssueComments->delete($issueComment)) {
            $this->Flash->success(__('The issue comment has been deleted.'));
        } else {
            $this->Flash->error(__('The issue comment could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * Delete confirm method
     *
     * @param string|null $id Issue Comment id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function deleteConfirm($id = null)
    {
        $issueComment = $this->IssueComments->get($id);
        $this->set('issueComment', $issueComment);
    }
}
