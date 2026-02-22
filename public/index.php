<?php

/**
 * Portfolio Application Entry Point
 * All requests are routed through this file
 */

// Start session
session_start();

// Load configuration
require_once dirname(__DIR__) . '/config/config.php';

// Autoload core classes
require_once BASE_PATH . '/app/core/Database.php';
require_once BASE_PATH . '/app/core/Router.php';
require_once BASE_PATH . '/app/core/Session.php';
require_once BASE_PATH . '/app/core/App.php';

// Autoload models
require_once BASE_PATH . '/app/models/Model.php';
require_once BASE_PATH . '/app/models/User.php';
require_once BASE_PATH . '/app/models/Setting.php';
require_once BASE_PATH . '/app/models/Project.php';
require_once BASE_PATH . '/app/models/Skill.php';
require_once BASE_PATH . '/app/models/Service.php';
require_once BASE_PATH . '/app/models/Experience.php';
require_once BASE_PATH . '/app/models/Testimonial.php';
require_once BASE_PATH . '/app/models/Message.php';

// Autoload controllers
require_once BASE_PATH . '/app/controllers/Controller.php';
require_once BASE_PATH . '/app/controllers/HomeController.php';
require_once BASE_PATH . '/app/controllers/AuthController.php';
require_once BASE_PATH . '/app/controllers/AdminController.php';
require_once BASE_PATH . '/app/controllers/ProjectController.php';
require_once BASE_PATH . '/app/controllers/SkillController.php';
require_once BASE_PATH . '/app/controllers/ServiceController.php';
require_once BASE_PATH . '/app/controllers/ExperienceController.php';
require_once BASE_PATH . '/app/controllers/TestimonialController.php';
require_once BASE_PATH . '/app/controllers/MessageController.php';
require_once BASE_PATH . '/app/controllers/SettingController.php';

// Run the application
$app = new App();
$app->run();
