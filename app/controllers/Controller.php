<?php

class Controller
{

    protected function view($view, $data = [])
    {
        extract($data);
        $viewFile = BASE_PATH . '/app/views/' . $view . '.php';
        if (file_exists($viewFile)) {
            ob_start();
            require $viewFile;
            $content = ob_get_clean();
            return $content;
        }
        else {
            die("View '{$view}' not found.");
        }
    }

    protected function render($view, $data = [], $layout = 'main')
    {
        extract($data);
        $viewFile = BASE_PATH . '/app/views/' . $view . '.php';
        $layoutFile = BASE_PATH . '/app/views/layouts/' . $layout . '.php';

        if (!file_exists($viewFile)) {
            die("View '{$view}' not found.");
        }
        if (!file_exists($layoutFile)) {
            die("Layout '{$layout}' not found.");
        }

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        require $layoutFile;
    }

    protected function redirect($url)
    {
        header('Location: ' . APP_URL . '/' . ltrim($url, '/'));
        exit;
    }

    protected function isPost()
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    protected function isAjax()
    {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
    }

    protected function jsonResponse($data, $statusCode = 200)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function requireAuth()
    {
        if (!Session::isLoggedIn()) {
            Session::setFlash('error', 'Please login to access this page.');
            $this->redirect('admin/login');
        }
    }

    protected function sanitize($data)
    {
        if (is_array($data)) {
            return array_map([$this, 'sanitize'], $data);
        }
        return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
    }

    protected function uploadFile($file, $directory = '', $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'])
    {
        if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
            return false;
        }

        $fileName = $file['name'];
        $fileTmp = $file['tmp_name'];
        $fileSize = $file['size'];
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (!in_array($fileExt, $allowedTypes)) {
            Session::setFlash('error', 'Invalid file type. Allowed: ' . implode(', ', $allowedTypes));
            return false;
        }

        if ($fileSize > 5 * 1024 * 1024) { // 5MB limit
            Session::setFlash('error', 'File size must be less than 5MB.');
            return false;
        }

        $uploadDir = UPLOAD_PATH . ($directory ? $directory . '/' : '');
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $newFileName = uniqid() . '_' . time() . '.' . $fileExt;
        $destination = $uploadDir . $newFileName;

        if (move_uploaded_file($fileTmp, $destination)) {
            return ($directory ? $directory . '/' : '') . $newFileName;
        }

        return false;
    }

    protected function deleteFile($filePath)
    {
        $fullPath = UPLOAD_PATH . $filePath;
        if ($filePath && file_exists($fullPath)) {
            unlink($fullPath);
        }
    }

    protected function getSetting($key)
    {
        $settingModel = new Setting();
        return $settingModel->getValue($key);
    }

    protected function getAllSettings()
    {
        $settingModel = new Setting();
        return $settingModel->getAllAsArray();
    }
}
