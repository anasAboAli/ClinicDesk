<?php
session_start();

require_once 'config/config.php';
require_once 'config/database.php';

require_once 'core/Database.php';
require_once 'core/Auth.php';
require_once 'core/CSRF.php';
require_once 'core/Paginator.php';
require_once 'core/helpers.php';

require_once 'models/BaseModel.php';
require_once 'models/UserModel.php';
require_once 'models/DoctorModel.php';
require_once 'models/AppointmentModel.php';
require_once 'models/PrescriptionModel.php';
require_once 'models/SpecializationModel.php';

require_once 'controllers/AuthController.php';
require_once 'controllers/DashboardController.php';
require_once 'controllers/UserController.php';
require_once 'controllers/AppointmentController.php';
require_once 'controllers/PrescriptionController.php';
require_once 'controllers/ReportController.php';

$page = $_GET['page'] ?? 'login';

switch ($page) {
    
    case 'login':
        $controller = new AuthController();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->login();
        } else {
            $controller->showLogin();
        }
        break;

    case 'logout':
        $controller = new AuthController();
        $controller->logout();
        break;

    case 'dashboard':
        $controller = new DashboardController();
        $controller->index();
        break;

    case 'error403':
        require_once 'views/errors/403.php';
        break;

    case 'users':
        $controller = new UserController();
        $action = $_GET['action'] ?? 'index';

        if ($action === 'create') {
            $controller->create();
        }
        elseif ($action === 'store') {
            $controller->store();
        }
        else {
            $controller->index();
        }
        break;

    case 'appointments':
        $controller = new AppointmentController();
        $action = $_GET['action'] ?? 'create';

        if ($action === 'create') {
            $controller->create();
        }
        elseif ($action === 'store') {
            $controller->store();
        }
        elseif ($action === 'my') {
            $controller->myAppointments();
        }
        elseif ($action === 'cancel') {
            $controller->cancel();
        }
        elseif ($action === 'doctor') {
            $controller->doctorSchedule();
        }
        elseif ($action === 'update') {
            $controller->updateStatus();
        }
        break;

    case 'prescriptions':
        $controller = new PrescriptionController();

        $action = $_GET['action'] ?? 'create';

        if ($action === 'create') {
            $controller->create();
        }

        elseif ($action === 'store') {
            $controller->store();
        }
        elseif ($action === 'my') {
            $controller->myPrescriptions();
        }
        elseif ($action === 'download') {
            $controller->download();
        }

        break;    

    case 'reports':
        $controller = new ReportController();
        $action = $_GET['action'] ?? 'index';

        if ($action === 'export') {
            $controller->exportCsv();
        } else {
            $controller->index();
        }
        break;
        
    default:
        require_once 'views/errors/404.php';
        break;
}