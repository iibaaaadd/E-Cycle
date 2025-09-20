<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Cycle</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.ico') }}">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&amp;display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="assets/css/bootstrap.css">
    <link rel="stylesheet" href="assets/vendors/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/app.css">
    <link rel="stylesheet" href="assets/css/pages/auth.css">
</head>

<body>
    <div id="auth">
        <div class="row h-100">
            <div class="col-lg-5 col-12 d-flex align-items-center">
                <div id="auth-left">
                    <div class="auth-logo text-center">
                        <a href=""><img src="{{ asset('assets/images/gambar/E-Cycle-removebg-preview.png') }}" style="width: 150px; height: auto;"
                                alt="Logo"></a>
                    </div>
                    <h5 class="auth-title text-center" style="color: rgb(50, 50, 50);">Login</h5>
                    <!-- Laravel Blade Form -->
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <!-- Email Address -->
                        <div class="form-group position-relative has-icon-left mb-4">
                            <x-input-label for="email" :value="__('Email')" />
                            <input id="email" type="email" class="form-control form-control-xl" name="email"
                                value="{{ old('email') }}" required autofocus autocomplete="username" />
                            <div class="form-control-icon">
                                <i class="bi bi-person"></i>
                            </div>
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <!-- Password -->
                        <div class="form-group position-relative has-icon-left mb-4">
                            <x-input-label for="password" :value="__('Password')" />
                            <input id="password" type="password" class="form-control form-control-xl" name="password"
                                required autocomplete="current-password" />
                            <div class="form-control-icon">
                                <i class="bi bi-shield-lock"></i>
                            </div>
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <!-- Remember Me -->
                        <div class="form-check form-check-lg d-flex align-items-end">
                            <input class="form-check-input me-2" type="checkbox" name="remember" id="remember_me"
                                value="1" />
                            <label class="form-check-label text-gray-600" for="remember_me">
                                Keep me logged in
                            </label>
                        </div>

                        <!-- Log in Button -->
                        <button type="submit" class="btn btn-success btn-block btn-lg shadow-lg mt-5">Log in</button>
                    </form>

                    <div class="text-center mt-5 text-lg fs-4">                       
                        <p><a class="font-bold" href="{{ route('password.request') }}" style="color: rgb(50, 50, 50);">Forgot password?</a>.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-7 d-none d-lg-block">
                <div id="auth-right">
                    <img src="{{ asset('assets/images/gambar/Login-page.jpg') }}" alt="Login Background">
                </div>
            </div>
        </div>
    </div>
</body>
<style>
    <style>
    #auth-left {
        padding: 20px;
        max-width: 400px;
        margin: auto;
    }

    #auth-right img {
        width: 100%;
        height: 140vh;
        object-fit: cover;
    }


    .auth-title {
        font-size: 18px;
    }

    form {
        width: 100%;
    }
</style>

</style>

</html>
