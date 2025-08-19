echo "<script>

            navigator.geolocation.watchPosition(success, errorr);
            console.log("after nav called");
            
            function success(pos) {
              const lat = pos.coords.latitude;
              const lng = pos.coords.longitude;
              const accuracy = pos.coords.accuracy;
              console.log(lat, lng, accuracy);
              <?php
              require_once("includes/function");
              
              redirect("student_dashbord/index.php");
              ?>
              window.location.href = 'student_dashbord/index.php';
            }

            function errorr(err) {
                if (err.code === 1) {
                    alert('Please allow geolocation access for us!');
                } else {
                    alert('Cannot get current location');
                }
            }

</script>