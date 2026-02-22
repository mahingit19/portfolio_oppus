<?php

class SkillController extends Controller
{

    public function __construct()
    {
        $this->requireAuth();
    }

    public function index()
    {
        $model = new Skill();
        $data = [
            'pageTitle' => 'Manage Skills',
            'settings' => $this->getAllSettings(),
            'skills' => $model->findAll('sort_order ASC')
        ];
        $this->render('admin/skills/index', $data, 'admin');
    }

    public function create()
    {
        $data = [
            'pageTitle' => 'Add New Skill',
            'settings' => $this->getAllSettings()
        ];
        $this->render('admin/skills/form', $data, 'admin');
    }

    public function store()
    {
        if (!$this->isPost())
            $this->redirect('admin/skills');

        $model = new Skill();
        $model->create([
            'name' => $this->sanitize($_POST['name'] ?? ''),
            'percentage' => (int)($_POST['percentage'] ?? 0),
            'category' => $this->sanitize($_POST['category'] ?? 'General'),
            'icon' => $this->sanitize($_POST['icon'] ?? ''),
            'sort_order' => (int)($_POST['sort_order'] ?? 0),
            'status' => $this->sanitize($_POST['status'] ?? 'active')
        ]);

        Session::setFlash('success', 'Skill created successfully!');
        $this->redirect('admin/skills');
    }

    public function edit($id = '')
    {
        $model = new Skill();
        $skill = $model->findById($id);
        if (!$skill) {
            Session::setFlash('error', 'Skill not found.');
            $this->redirect('admin/skills');
        }

        $data = [
            'pageTitle' => 'Edit Skill',
            'settings' => $this->getAllSettings(),
            'skill' => $skill
        ];
        $this->render('admin/skills/form', $data, 'admin');
    }

    public function update($id = '')
    {
        if (!$this->isPost())
            $this->redirect('admin/skills');

        $model = new Skill();
        $model->update($id, [
            'name' => $this->sanitize($_POST['name'] ?? ''),
            'percentage' => (int)($_POST['percentage'] ?? 0),
            'category' => $this->sanitize($_POST['category'] ?? 'General'),
            'icon' => $this->sanitize($_POST['icon'] ?? ''),
            'sort_order' => (int)($_POST['sort_order'] ?? 0),
            'status' => $this->sanitize($_POST['status'] ?? 'active')
        ]);

        Session::setFlash('success', 'Skill updated successfully!');
        $this->redirect('admin/skills');
    }

    public function delete($id = '')
    {
        $model = new Skill();
        $model->delete($id);
        Session::setFlash('success', 'Skill deleted successfully!');
        $this->redirect('admin/skills');
    }
}
