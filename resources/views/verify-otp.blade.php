
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Verify OTP | TETSD</title>

    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}"
          rel="stylesheet">

    <style>
        .height-100 {
            min-height: 100vh;
        }

        .otp-card {
            width: 400px;
            max-width: 100%;
            min-height: 430px;
            border: none;
            box-shadow: 0 5px 20px #212529;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #fff;
            padding: 30px 20px;
        }

        .otp-card h6 {
            color: #0d0e10;
            font-size: 20px;
        }

        .otp-input {
            width: 45px;
            height: 45px;
            text-align: center;
            font-size: 20px;
        }

        .validate {
            border-radius: 20px;
            height: 40px;
            background: red;
            border: 1px solid red;
            width: 140px;
            color: white;
        }

        .validate-back {
            border-radius: 20px;
            height: 40px;
            background: black;
            border: 1px solid black;
            width: 140px;
            color: white;
        }
    </style>
</head>

<body>

<div class="container height-100 d-flex justify-content-center align-items-center">

    <div class="otp-card text-center">

        <div class="w-100">

            <h6>
                Please enter the one time password
                <br>
                to verify your account
            </h6>

            @if(session('otp_email'))

            @php
                $email = session('otp_email', '');
                $parts = explode('@', $email);

                    $username = $parts[0] ?? '';
                    $domain = $parts[1] ?? '';

                    $maskedEmail =
                        substr($username, 0, 2) .
                        str_repeat('*', max(0, strlen($username) - 2)) .
                        '@' . $domain;
                @endphp

                <div class="mb-3">
                    <span>A code has been sent to</span>
                    <br>
                    <strong>{{ $maskedEmail }}</strong>
                </div>

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST"
                      action="{{ route('validate.otp') }}"
                      id="otpForm">

                    @csrf

                    <div id="otp"
                         class="d-flex flex-row justify-content-center mt-3">

                        @for($i = 0; $i < 4; $i++)

                            <input
                                class="m-2 form-control otp-input"
                                type="text"
                                name="otp[]"
                                inputmode="numeric"
                                pattern="[0-9]"
                                maxlength="1"
                                autocomplete="one-time-code"
                                required>

                        @endfor

                    </div>

                    <div id="timerText" class="mt-3">
                        Resend available in
                        <span id="timer">60</span> sec
                    </div>

                    <button
                        type="button"
                        id="resendOtpBtn"
                        class="btn btn-link"
                        disabled>
                        Resend OTP
                    </button>

                    <div class="mt-3">

                        <button
                            type="submit"
                            class="btn validate">
                            Validate
                        </button>

                    </div>

                </form>

                <div class="mt-3">

                    <a href="{{ route('login') }}"
                       class="btn validate-back">
                        Back
                    </a>

                </div>

            @else

                <div class="alert alert-danger mt-3">
                    Session expired.
                    <a href="{{ route('login') }}">
                        Please try again.
                    </a>
                </div>

            @endif

        </div>

    </div>

</div>

<script src="{{ asset('assets/js/jquery-3.1.1.min.js') }}"></script>

<script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

<script>

    let timer;
    let countdown = 60;

    function startTimer() {

        clearInterval(timer);

        countdown = 60;

        $('#resendOtpBtn').prop('disabled', true);

        $('#timerText').html(
            'Resend available in <span id="timer">60</span> sec'
        );

        timer = setInterval(function () {

            countdown--;

            $('#timer').text(countdown);

            if (countdown <= 0) {

                clearInterval(timer);

                $('#resendOtpBtn').prop('disabled', false);

                $('#timerText').text('You can resend OTP now');

            }

        }, 1000);
    }

    // OTP input navigation
    function OTPInput() {

        const inputs = document.querySelectorAll('.otp-input');

        inputs.forEach((input, index) => {

            input.addEventListener('input', function () {

                this.value = this.value.replace(/[^0-9]/g, '');

                if (this.value && index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }

            });

            input.addEventListener('keydown', function (event) {

                if (
                    event.key === 'Backspace' &&
                    !this.value &&
                    index > 0
                ) {
                    inputs[index - 1].focus();
                }

            });

        });
    }

    document.addEventListener('DOMContentLoaded', function () {

        startTimer();

        OTPInput();

        const firstInput = document.querySelector('.otp-input');

        if (firstInput) {
            firstInput.focus();
        }

    });

    // Resend OTP
    $('#resendOtpBtn').on('click', function () {

        const button = $(this);

        button.prop('disabled', true);

        $.ajax({

            url: "{{ route('resend.otp') }}",

            type: "POST",

            data: {
                _token: "{{ csrf_token() }}"
            },

            success: function (response) {

                if (response.status) {

                    alert(response.message);

                    $('.otp-input').val('');

                    startTimer();

                    $('.otp-input').first().focus();

                } else {

                    alert(response.message);

                    button.prop('disabled', false);

                }

            },

            error: function (xhr) {

                const response = xhr.responseJSON;

                alert(
                    response?.message ||
                    'Unable to resend OTP. Please try again.'
                );

                if (xhr.status === 429) {
                    startTimer();
                } else {
                    button.prop('disabled', false);
                }

            }

        });

    });

</script>

</body>
</html>
