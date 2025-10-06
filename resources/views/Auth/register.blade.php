<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

       
    <style>
        form{
            width: 35%;
            background-color: white;
            box-shadow: 0px 0px 5px black;
            padding: 32px;
            border-radius: 8px ;
        }
    </style>
</head>
<body>
    <div class="container-fluid d-flex justify-content-center align-items-center vh-100 ">
        <form action="{{route('register')}}" method="post">
            @csrf
            <h3 class="text-center">Form Register</h3>

            <div class="form-group my-3">
                <label for="name" class="form-label">Full name</label>
                <input type="text" name="name" id="name" class="form-control" required>
            </div>
            <div class="form-group my-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control" required>
            </div>
            <div class="form-group my-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>
            <div class="form-group my-3 d-flex justify-content-center py-3">
                <a class="text-decoration-none " href="{{route('login')}}">Already have account ?</a>
            </div>

            <div class="my-3 d-flex justify-content-end">
                    <button class="btn btn-primary px-4">Register</button>
            </div>
            
        </form>
    </div>
</body>
</html>