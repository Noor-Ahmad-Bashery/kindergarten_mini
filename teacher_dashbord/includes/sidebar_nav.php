<nav class="sidebar sidebar-offcanvas" id="sidebar">
  <ul class="nav">
    <li class="nav-item active">
      <a class="nav-link" href="index.php">
        <i class="fas fa-home text-white mr-3"></i>
        <span class="menu-title">Teacher Dashbord</span>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="index.php?teacher=s_r">
        <i class="fas fa-graduation-cap mr-3"></i>
        <span class="menu-title">Student Information</span>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" data-toggle="collapse" href="#student_att" aria-expanded="false" aria-controls="student_att">
        <i class="fas fa-check-circle mr-3"></i>
        <span class="menu-title">Student Precance</span>
        <i class="menu-arrow pr-3"></i>
      </a>
      <div class="collapse" id="student_att">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"><a href="index.php?teacher=s_att" class="nav-link">Take Precance</a></li>
          <li class="nav-item"><a href="index.php?teacher=s_att_r" class="nav-link">Precance Records</a></li>
        </ul>
      </div>
    </li>
   
    <li class="nav-item">
      <a class="nav-link" href="index.php?teacher=s_lth_port">
        <i class="fas fa-user-nurse mr-3"></i>
        <span class="menu-title">Student health report</span>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="index.php?teacher=t_att_r">
        <i class="fas fa-check-circle mr-3"></i>
        <span class="menu-title">Teacher Presence</span>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" data-toggle="collapse" href="#plan_book" aria-expanded="false" aria-controls="student_att">
        <i class="fas fa-check-circle mr-3"></i>
        <span class="menu-title">Plan Book</span>
        <i class="menu-arrow pr-3"></i>
      </a>
      <div class="collapse" id="plan_book">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"><a href="index.php?teacher=p_b" class="nav-link">Add Plane book</a></li>
          <li class="nav-item"><a href="index.php?teacher=p_b_r" class="nav-link">Plane book Records</a></li>
        </ul>
      </div>
    </li>
  
    <li class="nav-item">
      <a class="nav-link" href="index.php?teacher=t_pro&pro_t_id=<?php echo $_SESSION["user_id"]; ?>">
        <i class="fas fa-user-alt mr-3"></i>
        <span class="menu-title">Profile</span>
      </a>
    </li>
  </ul>
</nav>