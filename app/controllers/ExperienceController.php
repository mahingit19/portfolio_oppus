<?php

class ExperienceController extends Controller
{

    public function __construct()
    {
        $this->requireAuth();
    }

    public function index()
    {
        $model = new Experience();
        $data = [
            'pageTitle' => 'Manage Experience',
            'settings' => $this->getAllSettings(),
            'experiences' => $model->findAll('sort_order ASC')
        ];
        $this->render('admin/experiences/index', $data, 'admin');
    }

    public function create()
    {
        $data = [
            'pageTitle' => 'Add New Experience',
            'settings' => $this->getAllSettings()
        ];
        $this->render('admin/experiences/form', $data, 'admin');
    }

    public function store()
    {
        if (!$this->isPost())
            $this->redirect('admin/experiences');

        $model = new Experience();
        $model->create([
            'title' => $this->sanitize($_POST['title'] ?? ''),
            'company' => $this->sanitize($_POST['company'] ?? ''),
            'location' => $this->sanitize($_POST['location'] ?? ''),
            'start_date' => $_POST['start_date'] ?? null,
            'end_date' => !empty($_POST['end_date']) ? $_POST['end_date'] : null,
            'is_current' => isset($_POST['is_current']) ? 1 : 0,
            'description' => $this->sanitize($_POST['description'] ?? ''),
            'type' => $this->sanitize($_POST['type'] ?? 'work'),
            'sort_order' => (int)($_POST['sort_order'] ?? 0),
            'status' => $this->sanitize($_POST['status'] ?? 'active')
        ]);

        Session::setFlash('success', 'Experience created successfully!');
        $this->redirect('admin/experiences');
    }

    public function edit($id = '')
    {
        $model = new Experience();
        $experience = $model->findById($id);
        if (!$experience) {
            Session::setFlash('error', 'Experience not found.');
            $this->redirect('admin/experiences');
        }

        $data = [
            'pageTitle' => 'Edit Experience',
            'settings' => $this->getAllSettings(),
            'experience' => $experience
        ];
        $this->render('admin/experiences/form', $data, 'admin');
    }

    public function update($id = '')
    {
        if (!$this->isPost())
            $this->redirect('admin/experiences');

        $model = new Experience();
        $model->update($id, [
            'title' => $this->sanitize($_POST['title'] ?? ''),
            'company' => $this->sanitize($_POST['company'] ?? ''),
            'location' => $this->sanitize($_POST['location'] ?? ''),
            'start_date' => $_POST['start_date'] ?? null,
            'end_date' => !empty($_POST['end_date']) ? $_POST['end_date'] : null,
            'is_current' => isset($_POST['is_current']) ? 1 : 0,
            'description' => $this->sanitize($_POST['description'] ?? ''),
            'type' => $this->sanitize($_POST['type'] ?? 'work'),
            'sort_order' => (int)($_POST['sort_order'] ?? 0),
            'status' => $this->sanitize($_POST['status'] ?? 'active')
        ]);

        Session::setFlash('success', 'Experience updated successfully!');
        $this->redirect('admin/experiences');
    }

    public function delete($id = '')
    {
        $model = new Experience();
        $model->delete($id);
        Session::setFlash('success', 'Experience deleted successfully!');
        $this->redirect('admin/experiences');
    }
}
