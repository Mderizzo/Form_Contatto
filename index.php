<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ProvaForm</title>
  <link rel="stylesheet" href="./node_modules/bootstrap/dist/css/bootstrap.min.css">
  <script src="./node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="style.css">
</head>
<body class="bgMcolor">
  <div class="container my-5 ">
    <div class="row justify-content-center">
      <div class="col-12 col-md-6">
        <h3 class="mb-4 text-center">Compila il form di contatto</h3>

        <form action="signup.php" method="POST" class="p-4 border rounded-3 bg-light shadow-sm" autocomplete="off">

          <div class="mb-3">
            <label for="nome" class="form-label">Nome</label>
            <input id="nome" class="form-control" type="text" name="nome" required placeholder="Inserisci il tuo nome" autocomplete="off">
          </div>

          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" class="form-control" type="email" name="email" required placeholder="Inserisci la tua email"
            autocomplete="off">
          </div>

          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input id="password" class="form-control" type="password" name="password" required placeholder="Scegli una password" autocomplete="off">
          </div>

          <button type="submit" class="btn btn-outline-white btn-danger w-100">Registrati</button>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
