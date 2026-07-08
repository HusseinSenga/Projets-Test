<?php
// index.php - Coming Soon page for Groupe Artios
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: default-src 'self'; "
  . "style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; "
  . "script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://code.jquery.com; "
  . "base-uri 'self'; frame-ancestors 'none'");
?><!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Groupe Artios — Bientôt disponible</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
  <style>
    body {background: linear-gradient(135deg,#0d6efd22,#6610f322);min-height:100vh;display:flex;align-items:center;}
    .card-coming {backdrop-filter: blur(6px);}
    .logo {font-weight:700;letter-spacing:1px}
  </style>
</head>
<body>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm card-coming mt-5">
          <div class="card-body text-center p-5">
            <div class="mb-4">
              <h1 class="logo text-primary">Groupe Artios Services</h1>
              <p class="text-muted">Interface en développement</p>
            </div>
            <h2 class="display-6">Bientôt disponible</h2>
            <p class="lead">Nous travaillons actuellement sur une nouvelle interface. Revenez bientôt pour découvrir nos nouveautés.</p>
            <div class="my-4">
              <div class="progress" style="height:12px">
                <div id="progressBar" class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width:0%">0%</div>
              </div>
            </div>
            <button id="notifyBtn" class="btn btn-primary">Me prévenir</button>
            <p class="mt-3 text-muted small">© <?php echo date('Y'); ?> Groupe Artios</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- jQuery and Bootstrap JS -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"
          integrity="sha384-1H217gwSVyLSIfaLxHbE7dRb3v4mYCKbpQvzx0cegeju1MVsGrX5xXxAvs/HgeFs" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
          integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
  <script>
    $(function(){
      var p=0;setInterval(function(){if(p<100){p+=5;$('#progressBar').css('width',p+'%').text(p+'%')}},800);
      $('#notifyBtn').on('click',function(){
        $(this).text('Merci — Vous serez notifié').prop('disabled',true);
      });
    });
  </script>
</body>
</html>
