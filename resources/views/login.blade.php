
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | TETSD</title>

    <link rel="icon" href="{{ asset('assets/img/favicon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&family=EB+Garamond:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        rel="stylesheet">

    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}"
        rel="stylesheet">

    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}"
        rel="stylesheet">

    <link href="{{ asset('assets/vendor/aos/aos.css') }}"
        rel="stylesheet">

    <link href="{{ asset('assets/vendor/swiper/swiper-bundle.min.css') }}"
        rel="stylesheet">

    <link href="{{ asset('assets/css/all.min.css') }}"
        rel="stylesheet">

    <style>
        .login-page-wrap {
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
            position: fixed;
            inset: 0;
            min-height: 100vh;
            width: 100%;
        }

        .login-page-content {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            padding: 30px;
        }

        .login-box {
            width: 470px;
            max-width: 100%;
            padding: 4rem 3rem;
            border-radius: 4px;
            background: #fff;
            box-shadow: 0 5px 49px rgba(0,0,0,.5);
        }

        .item-logo {
            text-align: center;
            margin-bottom: 35px;
        }

        .item-logo img {
            height: 70px;
            width: auto;
            max-width: 100%;
        }

        .form-group {
            position: relative;
            margin-bottom: 18px;
        }

        .form-group label {
            font-size: 15px;
            font-weight: 500;
            color: #444;
            margin-bottom: 10px;
        }

        .form-control {
            height: 50px;
            border: 1px solid #c2c2c2;
            border-radius: 4px;
            padding: 5px 35px 5px 15px;
        }

        .form-group i {
            position: absolute;
            top: 43px;
            right: 18px;
            color: #999;
        }

        .login-btn {
            width: 100%;
            margin-top: 15px;
            padding: 15px;
            border: none;
            border-radius: 4px;
            background: linear-gradient(to top, #042954, #0b4776);
            color: #fff;
            font-weight: 700;
        }

        .sign-up {
            margin-top: 25px;
            color: #fff;
        }

        .sign-up a {
            color: #fff;
            text-decoration: none;
        }

        @media(max-width: 576px) {
            .login-box {
                padding: 3rem 1.5rem;
            }

            .login-page-content {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<div class="login-page-wrap"
     style="background-image: url('{{ asset('assets/images/login-bg.jpg') }}');">

    <div class="login-page-content">

        <div class="login-box">

            <div class="item-logo">
                <img src="{{ asset('assets/images/logo-2.png') }}" alt="TETSD Logo">
            </div>

            <form method="POST"
                  action="{{ route('login.authenticate') }}"
                  class="login-form">

                @csrf

                <!-- Email -->
                <div class="form-group">

                    <label for="email">Username</label>

                    <input
                        id="email"
                        name="email"
                        type="email"
                        placeholder="Enter email"
                        value="{{ old('email') }}"
                        class="form-control @error('email') is-invalid @enderror"
                        required>

                    <i class="far fa-envelope"></i>

                    @error('email')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror

                </div>

                <!-- Password -->
                <div class="form-group">

                    <label for="password">Password</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter password"
                        class="form-control @error('password') is-invalid @enderror"
                        required>

                    <i class="fas fa-lock"></i>

                    @error('password')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror

                </div>

                <!-- CAPTCHA -->
                <div class="form-group">

                    <label for="captcha-input">Captcha</label>

                    <div class="d-flex align-items-center gap-2 flex-wrap">

                        <img
                            src="{{ captcha_src('flat') }}"
                            id="captcha-image"
                            alt="Captcha">

                        <button
                            type="button"
                            class="btn btn-sm btn-outline-secondary"
                            id="reload">
                            ⟳ Reload
                        </button>
                        <button type="button" onclick="reloadCaptcha()">
                            Refresh CAPTCHA
                        </button>

                    </div>

                    <input
                        id="captcha-input"
                        type="text"
                        class="form-control mt-2 @error('captcha') is-invalid @enderror"
                        name="captcha"
                        placeholder="Enter captcha"
                        autocomplete="off"
                        required>

                    @error('captcha')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror

                </div>

                <!-- Authentication Error -->
                @error('authenticate')
                    <div class="text-danger small mb-2">
                        {{ $message }}
                    </div>
                @enderror

                <!-- Login Button -->
                <div class="form-group">

                    <button type="submit" class="login-btn">
                        Login
                    </button>

                </div>

            </form>

        </div>

        <div class="sign-up">
            <a href="{{ route('home') }}">
                <i class="fa fa-long-arrow-left"></i>
                Back to Home
            </a>
        </div>

    </div>

</div>

<script src="{{ asset('assets/js/jquery-3.1.1.min.js') }}"></script>

<script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

<script>
    const captchaUrl = "{{ url('/captcha/flat') }}";

    $('#reload').on('click', function () {
        $('#captcha-image').attr(
            'src',
            captchaUrl + '?' + Date.now()
        );
    });
    function reloadCaptcha() {
        document.getElementById('captcha-image').src =
            "{{ captcha_src('flat') }}" + "?" + Date.now();
    }
</script>

</body>
</html>
