<nav class="sidebar sidebar-offcanvas" id="sidebar">
  <ul class="nav">
    <li class="nav-item active">
      <a href="index.php" class="nav-link">
        <i class="fas fa-home text-white mr-3"></i>
        <span class="menu-title">Finance Dashborad</span>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="index.php?finance=f_r">
        <i class="fas fa-graduation-cap mr-3"></i>
        <span class="menu-title">Your Informaion</span>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" data-toggle="collapse" href="#admission" aria-expanded="false" aria-controls="admission">
        <i class="fas fa-money-bill mr-3"></i>
        <span class="menu-title">Admission</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse" id="admission">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"><a href="index.php?admission=n_roll_ion" class="nav-link">Enroll New Student</a></li>
          <li class="nav-item"><a href="index.php?admission=py_f_ion" class="nav-link">Full Paid Records</a></li>
          <li class="nav-item"><a href="index.php?admission=py_h_ion" class="nav-link">Half Paid Records</a></li>
          <li class="nav-item"><a href="index.php?admission=py_ex_ion" class="nav-link">Expire Admissions</a></li>
        </ul>
      </div>
    </li>
   
    <li class="nav-item">
      <a class="nav-link" href="index.php?attendance=f_att_r">
        <i class="fas fa-check-circle mr-3"></i>
        <span class="menu-title">Your Presence</span>
      </a>
    </li>
   

    <li class="nav-item">
      <a class="nav-link" href="index.php?finance=f_pro&pro_f_id=<?php echo $_SESSION["user_id"]; ?>">
        <i class="fas fa-user-alt mr-3"></i>
        <span class="menu-title">Profile</span>
      </a>
    </li>
  </ul>
</nav>