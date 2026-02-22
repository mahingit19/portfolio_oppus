<?php

class HomeController extends Controller
{

    public function index()
    {
        $projectModel = new Project();
        $skillModel = new Skill();
        $serviceModel = new Service();
        $experienceModel = new Experience();
        $testimonialModel = new Testimonial();

        $data = [
            'settings' => $this->getAllSettings(),
            'projects' => $projectModel->getActive(),
            'featuredProjects' => $projectModel->getFeatured(),
            'skills' => $skillModel->getByCategory(),
            'services' => $serviceModel->getActive(),
            'workExperience' => $experienceModel->getWorkExperience(),
            'education' => $experienceModel->getEducation(),
            'testimonials' => $testimonialModel->getActive(),
            'pageTitle' => 'Home'
        ];

        $this->render('home/index', $data, 'main');
    }

    public function contact()
    {
        if ($this->isPost()) {
            $name = $this->sanitize($_POST['name'] ?? '');
            $email = $this->sanitize($_POST['email'] ?? '');
            $subject = $this->sanitize($_POST['subject'] ?? '');
            $message = $this->sanitize($_POST['message'] ?? '');

            // Validation
            $errors = [];
            if (empty($name))
                $errors[] = 'Name is required.';
            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL))
                $errors[] = 'Valid email is required.';
            if (empty($message))
                $errors[] = 'Message is required.';

            if ($this->isAjax()) {
                if (!empty($errors)) {
                    $this->jsonResponse(['success' => false, 'errors' => $errors], 422);
                }

                $messageModel = new Message();
                $messageModel->create([
                    'name' => $name,
                    'email' => $email,
                    'subject' => $subject,
                    'message' => $message
                ]);

                $this->jsonResponse(['success' => true, 'message' => 'Thank you! Your message has been sent successfully.']);
            }

            if (!empty($errors)) {
                Session::setFlash('error', implode(' ', $errors));
                $this->redirect('');
            }

            $messageModel = new Message();
            $messageModel->create([
                'name' => $name,
                'email' => $email,
                'subject' => $subject,
                'message' => $message
            ]);

            Session::setFlash('success', 'Thank you! Your message has been sent successfully.');
            $this->redirect('');
        }

        $this->redirect('');
    }

    public function project($slug = '')
    {
        if (empty($slug)) {
            $this->redirect('');
        }

        $projectModel = new Project();
        $project = $projectModel->findBySlug($slug);

        if (!$project) {
            $this->redirect('');
        }

        $data = [
            'settings' => $this->getAllSettings(),
            'project' => $project,
            'pageTitle' => $project->title
        ];

        $this->render('home/project', $data, 'main');
    }
}
