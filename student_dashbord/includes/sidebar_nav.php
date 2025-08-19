<nav class="sidebar sidebar-offcanvas" id="sidebar">
  <ul class="nav">
    <li class="nav-item active">
      <a class="nav-link" href="index.php">
        <i class="fas fa-home text-white mr-3"></i>
        <span class="menu-title">Student Dashbord</span>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="index.php?student=s_r">
        <i class="fas fa-graduation-cap mr-3"></i>
        <span class="menu-title">Your Informaion</span>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="index.php?student=s_att_r">
        <i class="fas fa-check-circle mr-3"></i>
        <span class="menu-title">Your Presence</span>
      </a>
    </li>
    <li class="nav-item">
      <!-- 
        paid -> p

       -->
      <a class="nav-link" href="index.php?student=p_fee">
        <i class="fas fa-money-bill mr-3"></i>
        <span class="menu-title">Paid Fee Informaion</span>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="index.php?student=c_table">
        <i class="fas fa-school mr-3"></i>
        <span class="menu-title">Class Timetable</span>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="index.php?student=s_lth_port">
        <i class="fas fa-user-nurse mr-3"></i>
        <span class="menu-title">Your health report</span>
      </a>
    </li>
 
    <li class="nav-item">
      <a class="nav-link" href="index.php?student=s_pro&pro_s_id=<?php echo $_SESSION["user_id"]; ?>">
        <i class="fas fa-user-alt mr-3"></i>
        <span class="menu-title">Profile</span>
      </a>
    </li>
  </ul>
</nav>