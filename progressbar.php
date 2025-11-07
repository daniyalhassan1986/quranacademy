<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Real-Time Progress Bar</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

  <div class="container mt-5">
    <h3>Real-Time Progress Bar</h3>

    <!-- Progress Bar -->
    <div class="progress mb-3">
      <div id="progressBar" class="progress-bar" role="progressbar" style="width: 0%;"></div>
    </div>

    <!-- Button to Start Loading -->
    <button class="btn btn-primary" id="startLoadingBtn">Start Loading</button>
  </div>

  <script>
    document.getElementById('startLoadingBtn').addEventListener('click', function () {
      const progressBar = document.getElementById('progressBar');
      
      // Simulate a file loading or data fetching using XMLHttpRequest
      const xhr = new XMLHttpRequest();
      xhr.open('GET', 'https://jsonplaceholder.typicode.com/photos'); // Dummy API request
      
      // Track the progress of the request
      xhr.onprogress = function (event) {
        if (event.lengthComputable) {
          let percentComplete = (event.loaded / event.total) * 100;
          progressBar.style.width = percentComplete + '%';
          progressBar.innerText = Math.floor(percentComplete) + '%';
        }
      };

      // Complete the progress when the request is done
      xhr.onload = function () {
        if (xhr.status === 200) {
          progressBar.style.width = '100%';
          progressBar.innerText = '100%';
        }
      };

      // Send the request
      xhr.send();
    });
  </script>

</body>
</html>
