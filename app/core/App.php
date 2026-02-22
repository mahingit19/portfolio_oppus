<?php

class App
{
    private $router;

    public function __construct()
    {
        $this->router = new Router();
        $this->loadRoutes();
    }

    private function loadRoutes()
    {
        // Frontend Routes
        $this->router->add('', ['controller' => 'home', 'action' => 'index']);
        $this->router->add('contact', ['controller' => 'home', 'action' => 'contact']);
        $this->router->add('project/{slug}', ['controller' => 'home', 'action' => 'project']);

        // Auth Routes
        $this->router->add('admin/login', ['controller' => 'auth', 'action' => 'login']);
        $this->router->add('admin/logout', ['controller' => 'auth', 'action' => 'logout']);

        // Admin Dashboard
        $this->router->add('admin', ['controller' => 'admin', 'action' => 'index']);
        $this->router->add('admin/dashboard', ['controller' => 'admin', 'action' => 'index']);

        // Admin Projects
        $this->router->add('admin/projects', ['controller' => 'project', 'action' => 'index']);
        $this->router->add('admin/projects/create', ['controller' => 'project', 'action' => 'create']);
        $this->router->add('admin/projects/store', ['controller' => 'project', 'action' => 'store']);
        $this->router->add('admin/projects/edit/{id}', ['controller' => 'project', 'action' => 'edit']);
        $this->router->add('admin/projects/update/{id}', ['controller' => 'project', 'action' => 'update']);
        $this->router->add('admin/projects/delete/{id}', ['controller' => 'project', 'action' => 'delete']);

        // Admin Skills
        $this->router->add('admin/skills', ['controller' => 'skill', 'action' => 'index']);
        $this->router->add('admin/skills/create', ['controller' => 'skill', 'action' => 'create']);
        $this->router->add('admin/skills/store', ['controller' => 'skill', 'action' => 'store']);
        $this->router->add('admin/skills/edit/{id}', ['controller' => 'skill', 'action' => 'edit']);
        $this->router->add('admin/skills/update/{id}', ['controller' => 'skill', 'action' => 'update']);
        $this->router->add('admin/skills/delete/{id}', ['controller' => 'skill', 'action' => 'delete']);

        // Admin Services
        $this->router->add('admin/services', ['controller' => 'service', 'action' => 'index']);
        $this->router->add('admin/services/create', ['controller' => 'service', 'action' => 'create']);
        $this->router->add('admin/services/store', ['controller' => 'service', 'action' => 'store']);
        $this->router->add('admin/services/edit/{id}', ['controller' => 'service', 'action' => 'edit']);
        $this->router->add('admin/services/update/{id}', ['controller' => 'service', 'action' => 'update']);
        $this->router->add('admin/services/delete/{id}', ['controller' => 'service', 'action' => 'delete']);

        // Admin Experiences
        $this->router->add('admin/experiences', ['controller' => 'experience', 'action' => 'index']);
        $this->router->add('admin/experiences/create', ['controller' => 'experience', 'action' => 'create']);
        $this->router->add('admin/experiences/store', ['controller' => 'experience', 'action' => 'store']);
        $this->router->add('admin/experiences/edit/{id}', ['controller' => 'experience', 'action' => 'edit']);
        $this->router->add('admin/experiences/update/{id}', ['controller' => 'experience', 'action' => 'update']);
        $this->router->add('admin/experiences/delete/{id}', ['controller' => 'experience', 'action' => 'delete']);

        // Admin Testimonials
        $this->router->add('admin/testimonials', ['controller' => 'testimonial', 'action' => 'index']);
        $this->router->add('admin/testimonials/create', ['controller' => 'testimonial', 'action' => 'create']);
        $this->router->add('admin/testimonials/store', ['controller' => 'testimonial', 'action' => 'store']);
        $this->router->add('admin/testimonials/edit/{id}', ['controller' => 'testimonial', 'action' => 'edit']);
        $this->router->add('admin/testimonials/update/{id}', ['controller' => 'testimonial', 'action' => 'update']);
        $this->router->add('admin/testimonials/delete/{id}', ['controller' => 'testimonial', 'action' => 'delete']);

        // Admin Messages
        $this->router->add('admin/messages', ['controller' => 'message', 'action' => 'index']);
        $this->router->add('admin/messages/view/{id}', ['controller' => 'message', 'action' => 'show']);
        $this->router->add('admin/messages/delete/{id}', ['controller' => 'message', 'action' => 'delete']);

        // Admin Settings
        $this->router->add('admin/settings', ['controller' => 'setting', 'action' => 'index']);
        $this->router->add('admin/settings/update', ['controller' => 'setting', 'action' => 'update']);
        $this->router->add('admin/profile', ['controller' => 'setting', 'action' => 'profile']);
        $this->router->add('admin/profile/update', ['controller' => 'setting', 'action' => 'updateProfile']);
    }

    public function run()
    {
        $url = $_GET['url'] ?? '';
        $this->router->dispatch($url);
    }
}
