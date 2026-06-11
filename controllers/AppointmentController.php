<?php

class AppointmentController
{
    public function create()
    {
        Auth::requireRole('patient');

        $doctorModel = new DoctorModel();
        $doctors = $doctorModel->getAll();

        require_once 'views/appointments/create.php';
    }

    public function store()
    {
        Auth::requireRole('patient');

        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            $_SESSION['flash'] = [
                'type' => 'danger',
                'message' => 'Invalid request.'
            ];

            redirect('index.php?page=appointments&action=create');
        }

        $doctorModel = new DoctorModel();
        $appointmentModel = new AppointmentModel();

        $doctorId = (int)$_POST['doctor_id'];
        $doctor = $doctorModel->findById($doctorId);
        if (!$doctor) {
            redirect('index.php?page=appointments&action=create');
        }
        $date = $_POST['appt_date'];
        $time = $_POST['appt_time'];

        if (strtotime($date) < strtotime(date('Y-m-d'))) {
            $_SESSION['flash'] = [
                'type' => 'danger',
                'message' => 'Date cannot be in the past.'
            ];

            redirect('index.php?page=appointments&action=create');
        }

        $availableDays = $doctorModel->getAvailableDays($doctorId);
        $selectedDay = date('D', strtotime($date));

        if (!in_array($selectedDay, $availableDays)) {
            $_SESSION['flash'] = [
                'type' => 'danger',
                'message' => 'Doctor is unavailable that day.'
            ];

            redirect('index.php?page=appointments&action=create');
        }

        if ($appointmentModel->hasConflict($doctorId, $date, $time)) {
            $_SESSION['flash'] = [
                'type' => 'danger',
                'message' => 'This slot is already booked.'
            ];

            redirect('index.php?page=appointments&action=create');
        }

        $data = [
            'patient_id' => Auth::currentUser()['id'],
            'doctor_id' => $doctorId,
            'appt_date' => $date,
            'appt_time' => $time,
            'reason' => trim($_POST['reason'])
        ];

        $appointmentModel->book($data);

        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => 'Appointment booked successfully.'
        ];

        redirect('index.php?page=appointments&action=my');
    }

    public function myAppointments()
    {
        Auth::requireRole('patient');

        $appointmentModel = new AppointmentModel();

        $page = isset($_GET['p']) ? (int)$_GET['p'] : 1;
        $page = max(1, $page);

        $filters = [
            'status' => $_GET['status'] ?? '',
            'start_date' => $_GET['start_date'] ?? '',
            'end_date' => $_GET['end_date'] ?? ''
        ];

        $total = $appointmentModel->countPatientAppointments(
            Auth::currentUser()['id'],
            $filters
        );

        $paginator = new Paginator(
            $total,
            ITEMS_PER_PAGE,
            $page
        );

        $filters['offset'] = $paginator->offset();

        $appointments = $appointmentModel->getByPatient(
            Auth::currentUser()['id'],
            $filters
        );

        require_once 'views/appointments/my.php';
    }

    public function cancel()
    {
        Auth::requireRole('patient');

        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            redirect('index.php?page=appointments&action=my');
        }

        $appointmentModel = new AppointmentModel();

        $appointment = $appointmentModel->findById($_POST['id']);

        if (!$appointment) {
            redirect('index.php?page=appointments&action=my');
        }

        if (
            $appointment['patient_id'] != Auth::currentUser()['id'] ||
            $appointment['status'] !== 'pending'
        ) {
            redirect('index.php?page=appointments&action=my');
        }

        $appointmentModel->updateStatus(
            $appointment['id'],
            'cancelled'
        );

        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => 'Appointment cancelled.'
        ];

        redirect('index.php?page=appointments&action=my');
    }

    public function doctorSchedule()
    {
        Auth::requireRole('doctor');

        $doctorModel = new DoctorModel();
        $appointmentModel = new AppointmentModel();

        $doctor = $doctorModel->findByUserId(
            Auth::currentUser()['id']
        );

        if (!$doctor) {
            redirect('index.php?page=dashboard');
        }

        $filters = [
            'status' => $_GET['status'] ?? '',
            'start_date' => $_GET['start_date'] ?? '',
            'end_date' => $_GET['end_date'] ?? ''
        ];

        $appointments = $appointmentModel->getByDoctor(
            $doctor['id'],
            $filters
        );

        require_once 'views/appointments/doctor.php';
    }

    public function updateStatus()
    {
        Auth::requireRole('doctor');

        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            redirect('index.php?page=appointments&action=doctor');
        }

        $doctorModel = new DoctorModel();
        $appointmentModel = new AppointmentModel();

        $doctor = $doctorModel->findByUserId(
            Auth::currentUser()['id']
        );

        $appointment = $appointmentModel->findById(
            $_POST['id']
        );

        if (!$doctor || !$appointment) {
            redirect('index.php?page=appointments&action=doctor');
        }

        if ($appointment['doctor_id'] != $doctor['id']) {
            redirect('index.php?page=appointments&action=doctor');
        }

        $allowedStatuses = ['confirmed', 'completed', 'cancelled'];

        if (!in_array($_POST['status'], $allowedStatuses)) {
            redirect('index.php?page=appointments&action=doctor');
        }

        $doctorNotes = trim($_POST['doctor_notes'] ?? '');

        $appointmentModel->updateStatus(
            $appointment['id'],
            $_POST['status'],
            $doctorNotes
        );

        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => 'Appointment updated successfully.'
        ];

        redirect('index.php?page=appointments&action=doctor');
    }
}