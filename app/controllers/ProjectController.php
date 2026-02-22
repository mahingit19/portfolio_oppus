<?php

class ProjectController extends Controller
{

    public function __construct()
    {
        $this->requireAuth();
    }

    public function index()
    {
        $model = new Project();
        $data = [
            'pageTitle' => 'Manage Projects',
            'settings' => $this->getAllSettings(),
            'projects' => $model->findAll('sort_order ASC')
        ];
        $this->render('admin/projects/index', $data, 'admin');
    }

    public function create()
    {
        $data = [
            'pageTitle' => 'Add New Project',
            'settings' => $this->getAllSettings()
        ];
        $this->render('admin/projects/form', $data, 'admin');
    }

    public function store()
    {
        if (!$this->isPost())
            $this->redirect('admin/projects');

        $model = new Project();
        $projectData = [
            'title' => $this->sanitize($_POST['title'] ?? ''),
            'slug' => $model->generateSlug($_POST['title'] ?? ''),
            'description' => $_POST['description'] ?? '',
            'short_description' => $this->sanitize($_POST['short_description'] ?? ''),
            'category' => $this->sanitize($_POST['category'] ?? ''),
            'technologies' => $this->sanitize($_POST['technologies'] ?? ''),
            'live_url' => $this->sanitize($_POST['live_url'] ?? ''),
            'github_url' => $this->sanitize($_POST['github_url'] ?? ''),
            'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
            'sort_order' => (int)($_POST['sort_order'] ?? 0),
            'status' => $this->sanitize($_POST['status'] ?? 'active')
        ];

        if (!empty($_FILES['image']['name'])) {
            $uploaded = $this->uploadFile($_FILES['image'], 'projects');
            if ($uploaded)
                $projectData['image'] = $uploaded;
        }

        $model->create($projectData);
        Session::setFlash('success', 'Project created successfully!');
        $this->redirect('admin/projects');
    }

    public function edit($id = '')
    {
        $model = new Project();
        $project = $model->findById($id);
        if (!$project) {
            Session::setFlash('error', 'Project not found.');
            $this->redirect('admin/projects');
        }

        $data = [
            'pageTitle' => 'Edit Project',
            'settings' => $this->getAllSettings(),
            'project' => $project
        ];
        $this->render('admin/projects/form', $data, 'admin');
    }

    public function update($id = '')
    {
        if (!$this->isPost())
            $this->redirect('admin/projects');

        $model = new Project();
        $project = $model->findById($id);
        if (!$project) {
            Session::setFlash('error', 'Project not found.');
            $this->redirect('admin/projects');
        }

        $projectData = [
            'title' => $this->sanitize($_POST['title'] ?? ''),
            'slug' => $model->generateSlug($_POST['title'] ?? '', $id),
            'description' => $_POST['description'] ?? '',
            'short_description' => $this->sanitize($_POST['short_description'] ?? ''),
            'category' => $this->sanitize($_POST['category'] ?? ''),
            'technologies' => $this->sanitize($_POST['technologies'] ?? ''),
            'live_url' => $this->sanitize($_POST['live_url'] ?? ''),
            'github_url' => $this->sanitize($_POST['github_url'] ?? ''),
            'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
            'sort_order' => (int)($_POST['sort_order'] ?? 0),
            'status' => $this->sanitize($_POST['status'] ?? 'active')
        ];

        if (!empty($_FILES['image']['name'])) {
            $uploaded = $this->uploadFile($_FILES['image'], 'projects');
            if ($uploaded) {
                $this->deleteFile($project->image);
                $projectData['image'] = $uploaded;
            }
        }

        $model->update($id, $projectData);
        Session::setFlash('success', 'Project updated successfully!');
        $this->redirect('admin/projects');
    }

    public function delete($id = '')
    {
        $model = new Project();
        $project = $model->findById($id);
        if ($project) {
            $this->deleteFile($project->image);
            $model->delete($id);
            Session::setFlash('success', 'Project deleted successfully!');
        }
        $this->redirect('admin/projects');
    }
}
