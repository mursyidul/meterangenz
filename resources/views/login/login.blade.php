<!DOCTYPE html>
<html lang="en" data-menu-color="dark">

<head>
    <?php
    $title = "Log In";?>
    <meta charset="utf-8" />
    <title><?php isset($title) ? print $title : ''; ?> | Velonic - Bootstrap 5 Admin & Dashboard Template</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="A fully responsive admin theme which can be used to build CRM, CMS,ERP etc." name="description" />
    <meta content="Techzaa" name="author" />

    <!-- App favicon -->
    <link rel="shortcut icon" href="{{asset('template')}}/src/assets/images/favicon.ico">

    <!-- Theme Config Js -->
    <script src="{{asset('template')}}/src/assets/js/config.js"></script>

    <!-- Icons css -->
    <link href="{{asset('template')}}/src/assets/css/icons.min.css" rel="stylesheet" type="text/css" />

    <!-- App css -->
    <link href="{{asset('template')}}/src/assets/css/app.min.css" rel="stylesheet" type="text/css" id="app-style" />
    
</head>

<body class="authentication-bg position-relative">
    <div class="account-pages pt-2 pt-sm-5 pb-4 pb-sm-5 position-relative">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xxl-8 col-lg-10">
                    <div class="card overflow-hidden">
                        <div class="row g-0">
                            <div class="col-lg-6 d-none d-lg-block p-2">
                                <img src="{{asset('template')}}/src/assets/images/auth-img.jpg" alt="" class="img-fluid rounded h-100">
                            </div>
                            <div class="col-lg-6">
                                <div class="d-flex flex-column h-100">
                                    <div class="auth-brand p-4">
                                        <a href="index.php" class="logo-light">
                                            <img src="{{asset('template')}}/src/assets/images/logo.png" alt="logo" height="22">
                                        </a>
                                        <a href="index.php" class="logo-dark">
                                            <img src="{{asset('template')}}/src/assets/images/logo-dark.png" alt="dark logo" height="22">
                                        </a>
                                    </div>
                                    <div class="p-4 my-auto">
                                        <h4 class="fs-20">Sign In</h4>
                                        <p class="text-muted mb-3">Enter your email address and password to access
                                            account.
                                        </p>

                                        <!-- form -->
                                        <form id="loginForm">
                                            <meta name="csrf-token" content="{{ csrf_token() }}">
                                            <div class="mb-3">
                                                <label for="emailaddress" class="form-label">Email address</label>
                                                <input class="form-control" type="email" id="emailaddress" placeholder="Enter your email" value="<?php echo ($_POST['email'] ?? 'bumdem@gmail.com') ?>">
                                                <span class="text-danger"></span>
                                            </div>
                                            <div class="mb-3">
                                                <a href="auth-forgotpw.php" class="text-muted float-end"><small>Forgot
                                                        your
                                                        password?</small></a>
                                                <label for="password" class="form-label">Password</label>
                                                <input class="form-control" type="password" id="password" placeholder="Enter your password">
                                            </div>
                                            <div class="mb-3">
                                                <div class="form-check">
                                                    <input type="checkbox" class="form-check-input" id="checkbox-signin">
                                                    <label class="form-check-label" for="checkbox-signin">Remember
                                                        me</label>
                                                </div>
                                            </div>
                                            <div class="mb-0 text-start">
                                                <button class="btn btn-soft-primary w-100" type="submit"><i class="ri-login-circle-fill me-1"></i> <span class="fw-bold">Log
                                                        In</span> </button>
                                            </div>
                                            <p id="message" class="text-danger mt-2"></p>

                                            <div class="text-center mt-4">
                                                <p class="text-muted fs-16">Sign in with</p>
                                                <div class="d-flex gap-2 justify-content-center mt-3">
                                                    <a href="javascript: void(0);" class="btn btn-soft-primary"><i class="ri-facebook-circle-fill"></i></a>
                                                    <a href="javascript: void(0);" class="btn btn-soft-danger"><i class="ri-google-fill"></i></a>
                                                    <a href="javascript: void(0);" class="btn btn-soft-info"><i class="ri-twitter-fill"></i></a>
                                                    <a href="javascript: void(0);" class="btn btn-soft-dark"><i class="ri-github-fill"></i></a>
                                                </div>
                                            </div>
                                        </form>
                                        <!-- end form-->
                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div>
                    </div>
                </div>
                <!-- end row -->
            </div>
            <div class="row">
                <div class="col-12 text-center">
                    <p class="text-dark-emphasis">Don't have an account? <a href="auth-register.php" class="text-dark fw-bold ms-1 link-offset-3 text-decoration-underline"><b>Sign up</b></a>
                    </p>
                </div> <!-- end col -->
            </div>
            <!-- end row -->
        </div>
        <!-- end container -->
    </div>
    <!-- end page -->

    <footer class="footer footer-alt fw-medium">
        <span class="text-dark">
            <script>
                document.write(new Date().getFullYear())
            </script> © Velonic - Theme by Techzaa
        </span>
    </footer>
    <!-- Vendor js -->
    <script src="{{asset('template')}}/src/assets/js/vendor.min.js"></script>

    <!-- App js -->
    <script src="{{asset('template')}}/src/assets/js/app.min.js"></script>
    <script>
        document.getElementById("loginForm").addEventListener("submit", async function (e) {
        e.preventDefault();

        let email = document.getElementById("emailaddress").value;
        let password = document.getElementById("password").value;
        let messageBox = document.getElementById("message");
        
        messageBox.textContent = "Processing...";

        try {
            // 1. API LOGIN
            const apiResponse = await fetch("http://localhost:8000/api/login", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ email, password })
            });

            const apiData = await apiResponse.json();

            if (!apiResponse.ok) {
                messageBox.textContent = apiData.message ?? "Login API Gagal";
                return;
            }

            // 2. BRIDGE ke Session Laravel
            // ... di dalam event listener submit ...
            const bridgeResponse = await fetch("/bridge-login", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                },
                credentials: 'include', // WAJIB: agar cookie session diterima browser
                body: JSON.stringify({
                    user: apiData.user,
                    token: apiData.access_token
                })
            });

            const result = await bridgeResponse.json();
            console.log("Bridge Result:", result);

            if (result.status === 'ok' && result.check === true) {
                console.log("Login sukses, mengalihkan...");
                window.location.href = "/dashboard";
            } else {
                document.getElementById("message").textContent = "Gagal sinkronisasi session.";
            }

        } catch (err) {
            console.error("Login error:", err);
            messageBox.textContent = "Terjadi kesalahan koneksi.";
        }
    });
    </script>


</body>

</html>