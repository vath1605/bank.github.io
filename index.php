<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>
<body>
    <main class="container-fluid d-flex justify-content-center align-items-center" style="height: 100vh;">
        <form action="controller.php" method="post" class="container col-md-3 shadow p-5 rounded-3">
            <div class="mb-4 text-center">
                <h4 class="fw-bold">Vathana Bank</h4>
                <p class="text-secondary">Welcome to Vathana Bank , Kon Khmer Bank.</p>
            </div>
            <div class="mb-4">
                <label class="form-label fs-5">Input User Name <span class="text-danger">*</span></label>
                <div class="p-3 ps-4">
                    <input type="text" name="nameInput" placeholder="User Name" class="form-control shadow-none border-0 border-bottom rounded-0 border-dark border-2">
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label fs-5">Input Password <span class="text-danger">*</span></label>
                <div class="p-3 ps-4">
                    <input type="password" name="passInput" placeholder="Password" class="form-control shadow-none border-0 border-bottom rounded-0 border-dark border-2">
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label fs-5">Input Repeat Password <span class="text-danger">*</span></label>
                <div class="p-3 ps-4">
                    <input type="password" name="repassInput" placeholder="Repeat Password" class="form-control shadow-none border-0 border-bottom rounded-0 border-dark border-2">
                </div>
            </div>
                <button type="submit" name="btnRegister" class="btn btn-primary w-100 mb-3 py-2 fw-bold">Register</button>
        </form> 
    </main>
</body>
</html>