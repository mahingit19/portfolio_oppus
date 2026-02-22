<?php

class AdminController extends Controller
{

    public function __construct()
    {
        $this->requireAuth();
    }

    public function index()
    {
        $projectModel = new Project();
        $skillModel = new Skill();
        $serviceModel = new Service();
        $messageModel = new Message();
        $testimonialModel = new Testimonial();

        $data = [
            'pageTitle' => 'Dashboard',
            'settings' => $this->getAllSettings(),
            'projectCount' => $projectModel->count(),
            'skillCount' => $skillModel->count(),
            'serviceCount' => $serviceModel->count(),
            'messageCount' => $messageModel->count(),
            'unreadMessages' => $messageModel->getUnreadCount(),
            'testimonialCount' => $testimonialModel->count(),
            'recentMessages' => $messageModel->getAll(),
        ];

        $this->render('admin/dashboard', $data, 'admin');
    }
}
