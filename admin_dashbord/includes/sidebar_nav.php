<nav class="sidebar sidebar-offcanvas" id="sidebar">
  <ul class="nav">
    <li class="nav-item active">
      <a href="index.php" class="nav-link">
        <i class="fas fa-home text-white mr-3"></i>
        <span class="menu-title">Admin Dashborad</span>
      </a>
    </li>
    <li class="nav-item">
      <a href="#attendance" class="nav-link" data-toggle="collapse" aria-expanded="false" aria-controls="attendance">
        <i class="fas fa-check-circle mr-3"></i>
        <span class="menu-title">Attendance</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse" id="attendance">
        <ul class="nav flex-column sub-menu">
          <!-- 
                  add -> a
                  teacher -> t
                  classes -> c
                  new -> n
                  timetable -> time
                  record -> r
                  profile ->pro
                  Attendance ->att
                  message -> m
                  form -> f
                  Attendance -> att
                 -->
          <li class="nav-item"> <a href="index.php?attendance=a_n_t_att" class="nav-link">Teachers Attendance</a></li>
          <li class="nav-item"> <a href="index.php?attendance=t_att_r" class="nav-link">Teachers Records</a></li>
          <li class="nav-item"> <a href="index.php?attendance=a_n_f_att" class="nav-link">Finance Attendance</a></li>
          <li class="nav-item"> <a href="index.php?attendance=f_att_r" class="nav-link">Finance Records</a></li>
          <li class="nav-item"> <a href="index.php?attendance=a_n_doc_att" class="nav-link">Doctor Attendance</a></li>
          <li class="nav-item"> <a href="index.php?attendance=doc_att_r" class="nav-link">Doctor Records</a></li>
          <li class="nav-item"> <a href="index.php?attendance=a_n_emp_att" class="nav-link">Employee Attendance</a></li>
          <li class="nav-item"> <a href="index.php?attendance=emp_att_r" class="nav-link">Employee Records</a></li>
        </ul>
      </div>
    </li>
    <!-- Haider Made clasess(active, i-active) -->
    <li class="nav-item">
      <a href="#teacher" class="nav-link" data-toggle="collapse" aria-expanded="false" aria-controls="teacher">
        <i class="fas fa-chalkboard-teacher mr-3"></i>
        <span class="menu-title">Teachers</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse" id="teacher">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"> <a href="index.php?teacher=t_r" class="nav-link">Teachers Records</a></li>
          <li class="nav-item"> <a href="index.php?teacher=a_n_t" class="nav-link">Add new teacher</a></li>
          <li class="nav-item"> <a href="index.php?teacher=t_pro" class="nav-link">Teachers profiles</a></li>
          <li class="nav-item"> <a href="index.php?teacher=create_t_pro" class="nav-link">Create Teacher Profile</a></li>
        </ul>
      </div>
    </li>
    <li class="nav-item">
      <a class="nav-link" data-toggle="collapse" href="#student" aria-expanded="false" aria-controls="student">
        <i class="fas fa-graduation-cap mr-3"></i>
        <span class="menu-title">Students</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse" id="student">
        <ul class="nav flex-column sub-menu">
          <!-- Student -> s -->
          <li class="nav-item"><a href="index.php?student=a_n_s" class="nav-link">Add new student</a></li>
          <li class="nav-item"><a href="index.php?student=s_r" class="nav-link">Students Records</a></li>
          <li class="nav-item"><a href="index.php?student=s_pro" class="nav-link">Students Profiles</a></li>
          <li class="nav-item"><a href="index.php?student=create_s_pro" class="nav-link">Create Student Profile</a></li>

        </ul>
      </div>
    </li>
    <li class="nav-item">
      <a class="nav-link" data-toggle="collapse" href="#finance" aria-expanded="false" aria-controls="student">
      <i class="fas fa-chalkboard-teacher mr-3"></i>
        <span class="menu-title">Finance</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse" id="finance">
        <ul class="nav flex-column sub-menu">
          <!-- finance -> s -->
          <li class="nav-item"><a href="index.php?finance=a_n_f" class="nav-link">Add new Finance</a></li>
          <li class="nav-item"><a href="index.php?finance=f_r" class="nav-link">Finance Records</a></li>
          <li class="nav-item"><a href="index.php?finance=f_pro" class="nav-link">finance Profiles</a></li>
          <li class="nav-item"><a href="index.php?finance=create_f_pro" class="nav-link">Create Finance Profile</a></li>
        </ul>
      </div>
    </li>
   
    <li class="nav-item">
      <a class="nav-link" data-toggle="collapse" href="#employee" aria-expanded="false" aria-controls="employee">
        <i class="fas fa-users mr-3"></i>
        <span class="menu-title">Employees</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse" id="employee">
        <ul class="nav flex-column sub-menu">
          <!-- 
            Employee -> emp
           -->
          <li class="nav-item"><a href="index.php?employee=emp_r" class="nav-link">Employees Records</a></li>
          <li class="nav-item"><a href="index.php?employee=a_n_emp" class="nav-link">Add new Employee</a></li>
        </ul>
      </div>
    </li>
    <li class="nav-item">
      <a class="nav-link" data-toggle="collapse" href="#health" aria-expanded="false" aria-controls="health">
        <i class="fas fa-user-nurse mr-3"></i>
        <span class="menu-title">Doctor</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse" id="health">
        <!--
          Doctor -> doc
          Health -> lth
          Report -> port
         -->
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"><a href="index.php?doctor=a_n_doc" class="nav-link">Add new doctor</a></li>
          <li class="nav-item"><a href="index.php?doctor=doc_r" class="nav-link">Doctors Records</a></li> 
          <li class="nav-item"><a href="index.php?doctor=doc_pro" class="nav-link">Doctor Profiles</a></li>
          <li class="nav-item"><a href="index.php?doctor=create_doc_pro" class="nav-link">Create Doctor Profile</a></li>
          <li class="nav-item"><a href="index.php?doctor=lth_port_r" class="nav-link">Health Report Records</a></li>
        </ul>
      </div>
    </li>
    <li class="nav-item">
      <a class="nav-link" data-toggle="collapse" href="#report" aria-expanded="false" aria-controls="report">
        <i class="fas fa-file-alt mr-3"></i>
        <span class="menu-title">Reports</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse" id="report">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"><a href="index.php?report=t_port" class="nav-link">Teachers Report</a></li>
          <li class="nav-item"><a href="index.php?report=s_port" class="nav-link">Students Report</a></li>
          <li class="nav-item"><a href="index.php?report=emp_port" class="nav-link">Employees Report</a></li>
          <li class="nav-item"><a href="index.php?report=s_lth_port" class="nav-link">Students Health Report</a></li>
          <li class="nav-item"><a href="index.php?report=c_port" class="nav-link">Classes Report</a></li>
        </ul>
      </div>
    </li>
    <li class="nav-item">
      <a class="nav-link" data-toggle="collapse" href="#class" aria-expanded="false" aria-controls="class">
        <i class="fas fa-school mr-3"></i>
        <span class="menu-title">Classes</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse" id="class">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"><a href="index.php?class=a_n_c_show_r" class="nav-link">Add new class</a></li>
          <li class="nav-item"> <a href="index.php?class=a_n_time" class="nav-link">Add timetable to Class</a></li>
        </ul>
      </div>
    </li>
    <li class="nav-item">
      <a class="nav-link" data-toggle="collapse" href="#profile" aria-expanded="false" aria-controls="profile">
        <i class="fas fa-user-alt mr-3"></i>
        <span class="menu-title">Profile</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse" id="profile">
        <ul class="nav flex-column sub-menu">
          <!-- Admin ->  min -->
          <li class="nav-item"> <a href="index.php?admin=min_r" class="nav-link">Admin Records</a></li>
          <li class="nav-item"> <a href="index.php?admin=a_n_min" class="nav-link">Add new admin</a></li>
          <li class="nav-item"> <a href="index.php?admin=min_pro" class="nav-link">admin profiles</a></li>
          <li class="nav-item"> <a href="index.php?admin=create_min_pro" class="nav-link">Create admin profile</a></li>
        </ul>
      </div>
    </li>
  </ul>
</nav>