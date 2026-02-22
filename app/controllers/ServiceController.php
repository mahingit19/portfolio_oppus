<?php

class ServiceController extends Controller
{

    public function __construct()
    {
        $this->requireAuth();
    }

    public function index()
    {
        $model = new Service();
        $data = [
            'pageTitle' => 'Manage Services',
            'settings' => $this->getAllSettings(),
            'services' => $model->findAll('sort_order ASC')
        ];
        $this->render('admin/services/index', $data, 'admin');
    }

    public function create()
    {
        $data = [
            'pageTitle' => 'Add New Service',
            'settings' => $this->getAllSettings()
        ];
        $this->render('admin/services/form', $data, 'admin');
    }

    public function store()
    {
        if (!$this->isPost())
            $this->redirect('admin/services');

        $model = new Service();
        $model->create([
            'title' => $this->sanitize($_POST['title'] ?? ''),
            'description' => $this->sanitize($_POST['description'] ?? ''),
            'icon' => $this->sanitize($_POST['icon'] ?? ''),
            'sort_order' => (int)($_POST['sort_order'] ?? 0),
            'status' => $this->sanitize($_POST['status'] ?? 'active')
        ]);

        Session::setFlash('success', 'Service created successfully!');
        $this->redirect('admin/services');
    }

    public function edit($id = '')
    {
        $model = new Service();
        $service = $model->findById($id);
        if (!$service) {
            Session::setFlash('error', 'Service not found.');
            $this->redirect('admin/services');
        }

        $data = [
            'pageTitle' => 'Edit Service',
            'settings' => $this->getAllSettings(),
            'service' => $service
        ];
        $this->render('admin/services/form', $data, 'admin');
    }

    public function update($id = '')
    {
        if (!$this->isPost())
            $this->redirect('admin/services');

        $model = new Service();
        $model->update($id, [
            'title' => $this->sanitize($_POST['title'] ?? ''),
            'description' => $this->sanitize($_POST['description'] ?? ''),
            'icon' => $this->sanitize($_POST['icon'] ?? ''),
            'sort_order' => (int)($_POST['sort_order'] ?? 0),
            'status' => $this->sanitize($_POST['status'] ?? 'active')
        ]);

        Session::setFlash('success', 'Service updated successfully!');
        $this->redirect('admin/services');
    }

    public function delete($id = '')
    {
        $model = new Service();
        $model->delete($id);
        Session::setFlash('success', 'Service deleted successfully!');
        $this->redirect('admin/services');
    }
}
