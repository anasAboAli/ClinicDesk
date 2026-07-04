<template>
  <aside class="sidebar">
    <div class="logo">
      <i class="bi bi-hospital"></i>
      <span>ClinicDesk</span>
    </div>

    <nav>
      <a href="#" class="active">
        <i class="bi bi-grid-1x2-fill"></i>
        Dashboard
      </a>

      <a href="#">
        <i class="bi bi-calendar-check"></i>
        Appointments
      </a>

      <a href="#">
        <i class="bi bi-person-badge"></i>
        Doctors
      </a>

      <a href="#">
        <i class="bi bi-people"></i>
        Patients
      </a>

      <a href="#">
        <i class="bi bi-file-earmark-medical"></i>
        Prescriptions
      </a>

      <a href="#">
        <i class="bi bi-bar-chart"></i>
        Reports
      </a>

      <a href="#">
        <i class="bi bi-gear"></i>
        Settings
      </a>
    </nav>
  </aside>
</template>

<style scoped>
.sidebar{
    width:270px;
    min-height:100vh;
    background:#ffffff;
    border-right:1px solid #e5e7eb;
    padding:25px;
}

.logo{
    display:flex;
    align-items:center;
    gap:12px;
    font-size:24px;
    font-weight:bold;
    color:#4F46E5;
    margin-bottom:40px;
}

nav{
    display:flex;
    flex-direction:column;
    gap:8px;
}

nav a{
    color:#475569;
    text-decoration:none;
    padding:14px 16px;
    border-radius:12px;
    display:flex;
    align-items:center;
    gap:12px;
    transition:.25s;
}

nav a:hover{
    background:#EEF2FF;
    color:#4F46E5;
}

.active{
    background:#4F46E5;
    color:white !important;
}
</style>