<?php

class PrescriptionController
{
    public function create()
    {
        Auth::requireRole('doctor');

        $doctorModel = new DoctorModel();
        $appointmentModel = new AppointmentModel();
        $prescriptionModel = new PrescriptionModel();

        $doctor = $doctorModel->findByUserId(
            Auth::currentUser()['id']
        );

        $appointment = $appointmentModel->findById(
            $_GET['id']
        );

        if (!$doctor || !$appointment) {
            redirect('index.php?page=appointments&action=doctor');
        }

        if ($appointment['doctor_id'] != $doctor['id']) {
            redirect('index.php?page=appointments&action=doctor');
        }

        if ($appointment['status'] !== 'completed') {
            redirect('index.php?page=appointments&action=doctor');
        }

        $existing = $prescriptionModel->findByAppointmentId(
            $appointment['id']
        );

        if ($existing) {
            redirect('index.php?page=appointments&action=doctor');
        }

        require_once 'views/prescriptions/create.php';
    }

    public function store()
    {
        Auth::requireRole('doctor');

        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            redirect('index.php?page=appointments&action=doctor');
        }

        $doctorModel = new DoctorModel();
        $appointmentModel = new AppointmentModel();
        $prescriptionModel = new PrescriptionModel();

        $doctor = $doctorModel->findByUserId(
            Auth::currentUser()['id']
        );

        $appointment = $appointmentModel->findById(
            $_POST['appointment_id']
        );

        if (!$doctor || !$appointment) {
            redirect('index.php?page=appointments&action=doctor');
        }

        if ($appointment['doctor_id'] != $doctor['id']) {
            redirect('index.php?page=error403');
        }

        if ($appointment['status'] !== 'completed') {
            redirect('index.php?page=appointments&action=doctor');
        }

        $existing = $prescriptionModel->findByAppointmentId(
            $appointment['id']
        );

        if ($existing) {
            redirect('index.php?page=appointments&action=doctor');
        }

        $filePath = null;

        if (
            isset($_FILES['prescription_file']) &&
            $_FILES['prescription_file']['error'] === UPLOAD_ERR_OK
        ) {
            if ($_FILES['prescription_file']['size'] > MAX_PDF_UPLOAD) {
                $_SESSION['flash'] = [
                    'type' => 'danger',
                    'message' => 'PDF exceeds 3MB.'
                ];

                redirect('index.php?page=appointments&action=doctor');
            }

            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file(
                $finfo,
                $_FILES['prescription_file']['tmp_name']
            );
            finfo_close($finfo);

            if ($mime !== 'application/pdf') {
                $_SESSION['flash'] = [
                    'type' => 'danger',
                    'message' => 'Only PDF files allowed.'
                ];

                redirect('index.php?page=appointments&action=doctor');
            }

            $ext = strtolower(
                pathinfo(
                    $_FILES['prescription_file']['name'],
                    PATHINFO_EXTENSION
                )
            );

            if ($ext !== 'pdf') {
                redirect('index.php?page=appointments&action=doctor');
            }

            $filename =
                'prescription_' .
                $appointment['id'] .
                '_' .
                time() .
                '.pdf';

            $destination =
                'public/uploads/prescriptions/' . $filename;

            if (!move_uploaded_file(
                $_FILES['prescription_file']['tmp_name'],
                $destination
            )) {
                $_SESSION['flash'] = [
                    'type' => 'danger',
                    'message' => 'Upload failed.'
                ];

                redirect('index.php?page=appointments&action=doctor');
            }

            $filePath = $destination;
        }

        $data = [
            'appointment_id' => $appointment['id'],
            'diagnosis' => trim($_POST['diagnosis']),
            'medications' => trim($_POST['medications']),
            'notes' => trim($_POST['notes']),
            'file_path' => $filePath
        ];

        $prescriptionModel->create($data);

        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => 'Prescription created successfully.'
        ];

        redirect('index.php?page=appointments&action=doctor');
    }

    public function myPrescriptions()
    {
        Auth::requireRole('patient');

        $prescriptionModel = new PrescriptionModel();

        $prescriptions = $prescriptionModel->getByPatient(
            Auth::currentUser()['id']
        );

        require_once 'views/prescriptions/my.php';
    }

    public function download()
    {
        Auth::requireRole('admin', 'doctor', 'patient');

        $prescriptionModel = new PrescriptionModel();
        $doctorModel = new DoctorModel();

        $prescription = $prescriptionModel->findById($_GET['id']);

        if (!$prescription || !$prescription['file_path']) {
            redirect('index.php?page=dashboard');
        }

        $role = Auth::role();
        $user = Auth::currentUser();

        if ($role === 'patient') {
            if ($prescription['patient_id'] != $user['id']) {
                redirect('index.php?page=error403');
            }
        }

        if ($role === 'doctor') {
            $doctor = $doctorModel->findByUserId($user['id']);

            if (!$doctor || $prescription['doctor_id'] != $doctor['id']) {
                redirect('index.php?page=error403');
            }
        }

        if (!file_exists($prescription['file_path'])) {
            $_SESSION['flash'] = [
                'type' => 'danger',
                'message' => 'File not found.'
            ];

            redirect('index.php?page=dashboard');
        }

        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="prescription.pdf"');

        readfile($prescription['file_path']);
        exit;
    }

}