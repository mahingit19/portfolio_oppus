<?php

class SettingController extends Controller
{

    public function __construct()
    {
        $this->requireAuth();
    }

    public function index()
    {
        $data = [
            'pageTitle' => 'Site Settings',
            'settings' => $this->getAllSettings()
        ];
        $this->render('admin/settings/index', $data, 'admin');
    }

    public function update()
    {
        if (!$this->isPost())
            $this->redirect('admin/settings');

        $settingModel = new Setting();
        $fields = [
            'site_title', 'site_tagline', 'hero_title', 'hero_subtitle', 'hero_description',
            'about_title', 'about_description', 'about_experience_years', 'about_projects_completed',
            'about_happy_clients', 'about_awards', 'resume_url',
            'email', 'phone', 'address',
            'github_url', 'linkedin_url', 'twitter_url', 'facebook_url', 'instagram_url', 'youtube_url',
            'footer_text', 'meta_description', 'meta_keywords'
        ];

        foreach ($fields as $field) {
            if (isset($_POST[$field])) {
                $value = ($field === 'hero_title' || $field === 'about_description' || $field === 'hero_description')
                    ? $_POST[$field]
                    : $this->sanitize($_POST[$field]);
                $settingModel->setValue($field, $value);
            }
        }

        // Handle hero image upload
        if (!empty($_FILES['hero_image']['name'])) {
            $uploaded = $this->uploadFile($_FILES['hero_image'], 'settings');
            if ($uploaded) {
                $oldImage = $settingModel->getValue('hero_image');
                if ($oldImage)
                    $this->deleteFile($oldImage);
                $settingModel->setValue('hero_image', $uploaded);
            }
        }

        // Handle about image upload
        if (!empty($_FILES['about_image']['name'])) {
            $uploaded = $this->uploadFile($_FILES['about_image'], 'settings');
            if ($uploaded) {
                $oldImage = $settingModel->getValue('about_image');
                if ($oldImage)
                    $this->deleteFile($oldImage);
                $settingModel->setValue('about_image', $uploaded);
            }
        }

        Session::setFlash('success', 'Settings updated successfully!');
        $this->redirect('admin/settings');
    }

    public function profile()
    {
        $userModel = new User();
        $user = $userModel->findById(Session::get('user_id'));

        $data = [
            'pageTitle' => 'My Profile',
            'settings' => $this->getAllSettings(),
            'user' => $user
        ];
        $this->render('admin/settings/profile', $data, 'admin');
    }

    public function updateProfile()
    {
        if (!$this->isPost())
            $this->redirect('admin/profile');

        $userModel = new User();
        $userId = Session::get('user_id');
        $user = $userModel->findById($userId);

        $userData = [
            'name' => $this->sanitize($_POST['name'] ?? ''),
            'email' => $this->sanitize($_POST['email'] ?? '')
        ];

        // Handle avatar upload
        if (!empty($_FILES['avatar']['name'])) {
            $uploaded = $this->uploadFile($_FILES['avatar'], 'avatars');
            if ($uploaded) {
                $this->deleteFile($user->avatar);
                $userData['avatar'] = $uploaded;
                Session::set('user_avatar', $uploaded);
            }
        }

        // Handle password change
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (!empty($newPassword)) {
            if (!password_verify($currentPassword, $user->password)) {
                Session::setFlash('error', 'Current password is incorrect.');
                $this->redirect('admin/profile');
                return;
            }
            if ($newPassword !== $confirmPassword) {
                Session::setFlash('error', 'New passwords do not match.');
                $this->redirect('admin/profile');
                return;
            }
            if (strlen($newPassword) < 6) {
                Session::setFlash('error', 'Password must be at least 6 characters.');
                $this->redirect('admin/profile');
                return;
            }
            $userData['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        $userModel->update($userId, $userData);
        Session::set('user_name', $userData['name']);
        Session::set('user_email', $userData['email']);
        Session::setFlash('success', 'Profile updated successfully!');
        $this->redirect('admin/profile');
    }
}
