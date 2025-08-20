<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin SotoKuy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
      body {
          background-color:#f4d8b2;
          margin: 0;
          padding: 0;
          font-family: Arial, sans-serif;
      }
      .container {
          display: flex;
          justify-content: center;
          align-items: center;
          height: 100vh;
          
      }
      .row {
          background-color: white;
          width: 75%;
          display: flex;
          border-radius: 1rem;
          box-shadow: 0 0 10px rgb(0, 0, 0);
          overflow: hidden;
      }
      .image {
          flex: 1;
          background-image: url('images/soto3.jpg');
          background-size: cover;
          background-position: center;
          border-top-left-radius: 1rem;
          border-bottom-left-radius: 1rem;
      }

      .form {
          flex: 1;
          padding: 2rem;
          text-align: center;
      }

      a[type="submit"] {
          background-color: #c7af77;
          color: #ffffff;
          cursor: pointer;
          border-radius: 15px;
          border: 1px solid #cccccc;
          margin-left: 5%;
      }
      a[type="submit"]:hover {
          background-color: #c2a378;
          border: #cccccc
      }
      h3 {
          margin-bottom: 3rem;
      }

  </style>
</head>

<body>
  <div class="container">
    <div class="row">
        <div class="image">
        </div>
        <div class="form">
            <h3>Selamat Datang di RM Surabaya 2</h3>
            <a href="/login" class="btn btn-primary" type="submit">Login</a>
            <a href="/register" class="btn btn-primary" type="submit">register</a>
        </div>
    </div>
</div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>   
  </body>
</html>