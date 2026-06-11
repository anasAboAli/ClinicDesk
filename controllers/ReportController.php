<?php

class ReportController
{
    public function index()
    {
        Auth::requireRole('admin');

        $doctorModel = new DoctorModel();
        $appointmentModel = new AppointmentModel();

        $doctors = $doctorModel->getAll();
        $reportData = [];

        if (!empty($_GET['start_date']) && !empty($_GET['end_date'])) {
            $reportData = $appointmentModel->getReportData(
                $_GET['start_date'],
                $_GET['end_date'],
                $_GET['doctor_id'] ?? null
            );
        }

        if (!empty($_GET['start_date']) && !empty($_GET['end_date'])) {
            if ($_GET['start_date'] > $_GET['end_date']) {
                $_SESSION['flash'] = [
                    'type' => 'danger',
                    'message' => 'Invalid date range.'
                ];

                redirect('index.php?page=reports');
            }
        }

        require_once 'views/reports/index.php';
    }

    public function exportCsv()
    {
        $startDate = $_GET['start_date'] ?? '';
        $endDate = $_GET['end_date'] ?? '';
        if ($startDate > $endDate) {
            redirect('index.php?page=reports');
        }

        if (
            !preg_match('/^\d{4}-\d{2}-\d{2}$/', $startDate) ||
            !preg_match('/^\d{4}-\d{2}-\d{2}$/', $endDate)
        ) {
            redirect('index.php?page=reports');
        }
        Auth::requireRole('admin');

        $appointmentModel = new AppointmentModel();

        $reportData = $appointmentModel->getReportData(
            $startDate,
            $endDate,
            $_GET['doctor_id'] ?? null
        );

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="appointments_report.csv"');

        $output = fopen('php://output', 'w');

        fputcsv($output, [
            'Patient',
            'Doctor',
            'Specialization',
            'Date',
            'Time',
            'Status',
            'Reason'
        ]);

        foreach ($reportData as $row) {
            fputcsv($output, [
                $this->safeCsv($row['patient_name']),
                $this->safeCsv($row['doctor_name']),
                $this->safeCsv($row['specialization_name']),
                $row['appt_date'],
                $row['appt_time'],
                $this->safeCsv($row['status']),
                $this->safeCsv($row['reason'])
            ]);
        }

        fclose($output);
        exit;
    }

    private function safeCsv($value)
    {
        if (preg_match('/^[=+\-@]/', $value)) {
            return "'" . $value;
        }

        return $value;
    }
}