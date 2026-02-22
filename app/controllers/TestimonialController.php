<?php

class TestimonialController extends Controller
{

    public function __construct()
    {
        $this->requireAuth();
    }

    public function index()
    {
        $model = new Testimonial();
        $data = [
            'pageTitle' => 'Manage Testimonials',
            'settings' => $this->getAllSettings(),
            'testimonials' => $model->findAll('sort_order ASC')
        ];
        $this->render('admin/testimonials/index', $data, 'admin');
    }

    public function create()
    {
        $data = [
            'pageTitle' => 'Add New Testimonial',
            'settings' => $this->getAllSettings()
        ];
        $this->render('admin/testimonials/form', $data, 'admin');
    }

    public function store()
    {
        if (!$this->isPost())
            $this->redirect('admin/testimonials');

        $model = new Testimonial();
        $testimonialData = [
            'client_name' => $this->sanitize($_POST['client_name'] ?? ''),
            'client_position' => $this->sanitize($_POST['client_position'] ?? ''),
            'client_company' => $this->sanitize($_POST['client_company'] ?? ''),
            'content' => $this->sanitize($_POST['content'] ?? ''),
            'rating' => (int)($_POST['rating'] ?? 5),
            'sort_order' => (int)($_POST['sort_order'] ?? 0),
            'status' => $this->sanitize($_POST['status'] ?? 'active')
        ];

        if (!empty($_FILES['client_image']['name'])) {
            $uploaded = $this->uploadFile($_FILES['client_image'], 'testimonials');
            if ($uploaded)
                $testimonialData['client_image'] = $uploaded;
        }

        $model->create($testimonialData);
        Session::setFlash('success', 'Testimonial created successfully!');
        $this->redirect('admin/testimonials');
    }

    public function edit($id = '')
    {
        $model = new Testimonial();
        $testimonial = $model->findById($id);
        if (!$testimonial) {
            Session::setFlash('error', 'Testimonial not found.');
            $this->redirect('admin/testimonials');
        }

        $data = [
            'pageTitle' => 'Edit Testimonial',
            'settings' => $this->getAllSettings(),
            'testimonial' => $testimonial
        ];
        $this->render('admin/testimonials/form', $data, 'admin');
    }

    public function update($id = '')
    {
        if (!$this->isPost())
            $this->redirect('admin/testimonials');

        $model = new Testimonial();
        $testimonial = $model->findById($id);

        $testimonialData = [
            'client_name' => $this->sanitize($_POST['client_name'] ?? ''),
            'client_position' => $this->sanitize($_POST['client_position'] ?? ''),
            'client_company' => $this->sanitize($_POST['client_company'] ?? ''),
            'content' => $this->sanitize($_POST['content'] ?? ''),
            'rating' => (int)($_POST['rating'] ?? 5),
            'sort_order' => (int)($_POST['sort_order'] ?? 0),
            'status' => $this->sanitize($_POST['status'] ?? 'active')
        ];

        if (!empty($_FILES['client_image']['name'])) {
            $uploaded = $this->uploadFile($_FILES['client_image'], 'testimonials');
            if ($uploaded) {
                if ($testimonial)
                    $this->deleteFile($testimonial->client_image);
                $testimonialData['client_image'] = $uploaded;
            }
        }

        $model->update($id, $testimonialData);
        Session::setFlash('success', 'Testimonial updated successfully!');
        $this->redirect('admin/testimonials');
    }

    public function delete($id = '')
    {
        $model = new Testimonial();
        $testimonial = $model->findById($id);
        if ($testimonial) {
            $this->deleteFile($testimonial->client_image);
            $model->delete($id);
            Session::setFlash('success', 'Testimonial deleted successfully!');
        }
        $this->redirect('admin/testimonials');
    }
}
