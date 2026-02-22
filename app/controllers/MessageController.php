<?php

class MessageController extends Controller
{

    public function __construct()
    {
        $this->requireAuth();
    }

    public function index()
    {
        $model = new Message();
        $data = [
            'pageTitle' => 'Messages',
            'settings' => $this->getAllSettings(),
            'messages' => $model->getAll()
        ];
        $this->render('admin/messages/index', $data, 'admin');
    }

    public function show($id = '')
    {
        $model = new Message();
        $message = $model->findById($id);
        if (!$message) {
            Session::setFlash('error', 'Message not found.');
            $this->redirect('admin/messages');
        }

        // Mark as read
        $model->markAsRead($id);

        $data = [
            'pageTitle' => 'View Message',
            'settings' => $this->getAllSettings(),
            'message' => $message
        ];
        $this->render('admin/messages/view', $data, 'admin');
    }

    public function delete($id = '')
    {
        $model = new Message();
        $model->delete($id);
        Session::setFlash('success', 'Message deleted successfully!');
        $this->redirect('admin/messages');
    }
}
