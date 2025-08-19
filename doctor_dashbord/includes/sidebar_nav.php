<nav class="sidebar sidebar-offcanvas" id="sidebar">
  <ul class="nav">
    <li class="nav-item active">
      <a class="nav-link" href="index.php">
        <i class="fas fa-home text-white mr-3"></i>
        <span class="menu-title">Doctor Dashbord</span>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="index.php?doctor=s_lth_r">
        <i class="fas fa-graduation-cap mr-3"></i>
        <span class="menu-title">Student Health Info</span>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="index.php?doctor=d_att_r">
        <i class="fas fa-check-circle mr-3"></i>
        <span class="menu-title">Doctor Presence</span>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="index.php?doctor=a_n_lth_port">
        <i class="fas fa-file-alt mr-3"></i>
        <span class="menu-title">Add New Health Report</span>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="index.php?doctor=d_pro&pro_d_id=<?php echo $_SESSION["user_id"]; ?>">
        <i class="fas fa-user-alt mr-3"></i>
        <span class="menu-title">Profile</span>
      </a>
    </li>
  </ul>
</nav>