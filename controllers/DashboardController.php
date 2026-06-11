<?php

class DashboardController
{
    public function index()
    {
        Auth::requireRole('admin', 'doctor', 'patient');

        $role = Auth::role();

        if ($role === 'admin') {

            $userModel = new UserModel();
            $appointmentModel = new AppointmentModel();

            $roleCounts = $userModel->countByRole();
            $todayAppointments = $appointmentModel->countToday();
            $recentAppointments = $appointmentModel->recentAppointments();

            require_once 'views/dashboard/admin.php';
        }

        elseif ($role === 'doctor') {

            $doctorModel = new DoctorModel();
            $appointmentModel = new AppointmentModel();

            $doctor = $doctorModel->findByUserId(
                Auth::currentUser()['id']
            );

            $totalAppointments = $appointmentModel->countByDoctorStatus($doctor['id']);
            $pendingAppointments = $appointmentModel->countByDoctorStatus($doctor['id'], 'pending');
            $completedAppointments = $appointmentModel->countByDoctorStatus($doctor['id'], 'completed');
            $upcomingAppointments = $appointmentModel->upcomingByDoctor($doctor['id']);

            require_once 'views/dashboard/doctor.php';
        }

        else {

            $appointmentModel = new AppointmentModel();
            $prescriptionModel = new PrescriptionModel();

            $patientId = Auth::currentUser()['id'];

            $activeAppointments = $appointmentModel->countByPatientStatus(
                $patientId,
                ['pending', 'confirmed']
            );

            $completedAppointments = $appointmentModel->countByPatientStatus(
                $patientId,
                'completed'
            );

            $totalPrescriptions = $prescriptionModel->countByPatient(
                $patientId
            );

            $nextAppointment = $appointmentModel->nextAppointment(
                $patientId
            );

            require_once 'views/dashboard/patient.php';
        }
    }
}