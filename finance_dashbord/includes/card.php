            <div class="col-md-6 grid-margin stretch-card">
              <div class="card tale-bg">
                <div class="card-people mt-auto">
                  <img src="images/dashboard/people.svg" alt="people">
                  <div class="weather-info">
                    <div class="d-flex">
                      <div>
                        <h2 class="mb-0 font-weight-normal">Kabul<sup>Afghanistan</sup></h2>
                      </div>
                      <div class="ml-2">
                        <h4 class="location font-weight-normal">Today’s</h4>
                        <h6 class="font-weight-normal"><?php echo date("d/m/Y") ?></h6>
                        <h4 class="location font-weight-normal">Kabul Time</h4>
                        <h6 class="font-weight-normal" id="demo"></h6>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-6 grid-margin transparent">
              <div class="row">
                <div class="col-md-6 mb-4 stretch-card transparent">
                  <div class="card card-tale">
                    <div class="card-body">
                      <p class="mb-4">Teachers</p>
                      <p class="fs-30 mb-2"><?php echo $resultSetTeacher; ?></p>
                    </div>
                  </div>
                </div>
                <div class="col-md-6 mb-4 stretch-card transparent">
                  <div class="card card-dark-blue">
                    <div class="card-body">
                      <p class="mb-4">Students</p>
                      <p class="fs-30 mb-2"><?php echo $resultSetStudent; ?></p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-6 mb-4 mb-lg-0 stretch-card transparent">
                  <div class="card card-light-blue">
                    <div class="card-body">
                      <p class="mb-4">Employees</p>
                      <p class="fs-30 mb-2"><?php echo $resultSetEmployee; ?></p>
                    </div>
                  </div>
                </div>
                <div class="col-md-6 stretch-card transparent">
                  <div class="card card-light-danger">
                    <div class="card-body">
                      <p class="mb-4">Admins</p>
                      <p class="fs-30 mb-2"><?php echo $resultSetAdmin ?></p>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <script>
              // set interval
                function showTime(){
        const date = new Date();
        document.getElementById("demo").innerHTML = date.toLocaleTimeString();

    }
    setInterval(showTime,1000);
            </script>