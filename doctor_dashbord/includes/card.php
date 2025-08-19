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
                  <div class="card card-dark-blue">
                    <div class="card-body">
                      <p class="mb-4">Total Student Examine</p>
                      <p class="fs-30 mb-2"><?php echo $resultSetDoctorCount; ?></p>
                    </div>
                  </div>
                </div>
                <div class="col-md-6 stretch-card transparent">
                  <div class="card card-light-danger">
                    <div class="card-body">
                      <p class="mb-4">Total Absents Day At Work</p>
                      <p class="fs-30 mb-2"><?php echo $resultSetCountAbsentDays ?></p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-6 mb-4 mb-lg-0 stretch-card transparent">
                  <div class="card card-light-blue">
                    <div class="card-body">
                      <p class="mb-4">Total Present Day At Work</p>
                      <p class="fs-30 mb-2"><?php echo $resultSetCountPresentsDays; ?></p>
                    </div>
                  </div>
                </div>
              </div>
            </div>