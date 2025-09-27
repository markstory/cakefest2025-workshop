<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\CallbackStream;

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

    /**
     * Issue Stream method
     *
     * Used as a SSE endpoint to receive updates about an issue. Will eventually timeout
     * and expect the client to reconnect.
     *
     * @param string|null $id Issue id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function stream($id = null)
    {
        // XXX This is horribly insecure and should never be used.
        $response = $this->response
            ->withHeader('Connection', 'keep-alive')
            ->withHeader('Content-Type', 'text/event-stream')
            ->withDisabledCache();

        $view = $this->viewBuilder()
            ->build($this->request, $response);

        $start = time();
        $stream = new CallbackStream(function () use ($id, $view, $start) {
            // Only have 30 second request duration
            $end = $start + 29;
            $i = 0;
            while (true) {
                if (connection_aborted()) {
                    break;
                }
                $remaining = $end - time();
                if ($remaining < 5) {
                    break;
                }
                if ($i > 0 && $remaining > 5) {
                    sleep(5);
                }
                $issue = $this->Issues->get($id, contain: ['IssueActivities', 'IssueComments']);
                $content = str_replace(["\n", "\r"], '', $view->element('components/issue-stream', ['issue' => $issue]));

                // Wait 10 seconds on a drop
                echo "retry: 10000\n";
                echo "event: update\n";
                echo 'data: ' . time() . $content . "\n\n";

                $i++;
            }
        });

        return $response->withBody($stream);
    }
}
