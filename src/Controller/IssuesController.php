<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Issues Controller
 *
 * @property \App\Model\Table\IssuesTable $Issues
 */
class IssuesController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Issues->find()
            ->contain(['Projects']);
        $issues = $this->paginate($query);

        $this->set(compact('issues'));
    }

    /**
     * View method
     *
     * @param string|null $slug Issue slug.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($slug = null)
    {
        $issue = $this->Issues->findBySlug($slug)
            ->contain(['Projects', 'Labels', 'IssueActivities', 'IssueComments'])
            ->firstOrFail();
        $this->set(compact('issue'));
    }
    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $issue = $this->Issues->newEmptyEntity();
        if ($this->request->is('post')) {
            $issue = $this->Issues->patchEntity($issue, $this->request->getData());
            if ($this->Issues->save($issue)) {
                $this->Flash->success(__('The issue has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The issue could not be saved. Please, try again.'));
        }
        $projects = $this->Issues->Projects->find('list', limit: 200)->all();
        $labels = $this->Issues->Labels->find('list', limit: 200)->all();
        $this->set(compact('issue', 'projects', 'labels'));
    }

    /**
     * Edit method
     *
     * @param string|null $slug Issue slug.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($slug = null)
    {
        $issue = $this->Issues->findBySlug($slug)
            ->contain(['Labels'])
            ->firstOrFail();
        if ($this->request->is(['patch', 'post', 'put'])) {
            $issue = $this->Issues->patchEntity($issue, $this->request->getData());
            if ($this->Issues->save($issue)) {
                $this->Flash->success(__('The issue has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The issue could not be saved. Please, try again.'));
        }
        $projects = $this->Issues->Projects->find('list', limit: 200)->all();
        $labels = $this->Issues->Labels->find('list', limit: 200)->all();
        $this->set(compact('issue', 'projects', 'labels'));
    }
    /**
     * Delete method
     *
     * @param string|null $slug Issue slug.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($slug = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $issue = $this->Issues->findBySlug($slug)->firstOrFail();
        if ($this->Issues->delete($issue)) {
            $this->Flash->success(__('The issue has been deleted.'));
        } else {
            $this->Flash->error(__('The issue could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * Delete confirm method
     *
     * @param string|null $slug Issue slug.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function deleteConfirm($slug = null)
    {
        $issue = $this->Issues->findBySlug($slug)->firstOrFail();
        $this->set('issue', $issue);
    }
}
