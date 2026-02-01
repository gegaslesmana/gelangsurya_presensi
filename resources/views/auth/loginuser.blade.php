<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Login | E-Presensi GPS</title>

    <!-- PWA Meta -->
    <meta name="application-name" content="E-Presensi GPS V2">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="theme-color" content="#00254a">

    <link rel="manifest" href="/manifest.json">
    <link rel="apple-touch-icon" href="/assets/img/icons/pwa/icon-192x192.png">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
/* ================= GLOBAL ================= */
* {
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #00254a, #0a3c78);
    margin: 0;
    min-height: 100vh;
}

main {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: env(safe-area-inset-top)
             env(safe-area-inset-right)
             env(safe-area-inset-bottom)
             env(safe-area-inset-left);
}

/* ================= CONTAINER ================= */
.box {
    width: 100%;
    padding: 20px;
    animation: fadeInUp .8s ease;
}

.inner-box {
    width: 100%;
    max-width: 420px;
    margin: auto;
}

.forms-wrap {
    background: #fff;
    padding: 30px;
    border-radius: 22px;
    box-shadow: 0 18px 45px rgba(0,0,0,.28);
}

/* ================= LOGO ================= */
.logo {
    text-align: center;
    margin-bottom: 18px;
}

.logo img {
    width: 42px;
    margin: auto;
    display: block;
}

.logo h4 {
    margin-top: 8px;
    font-size: 14px;
    font-weight: 600;
    color: #00254a;
}

/* ================= HEADING ================= */
.heading {
    text-align: center;
    margin-bottom: 22px;
}

.heading h2 {
    font-size: 22px;
    font-weight: 700;
    margin-bottom: 4px;
}

.heading p {
    font-size: 13.5px;
    color: #777;
}

/* ================= INPUT ================= */
.input-wrap {
    margin-bottom: 16px;
}

.input-field {
    width: 100%;
    padding: 14px 15px;
    border-radius: 14px;
    border: 1px solid #ddd;
    background: #f9f9f9;
    font-size: 14px;
}

.input-field:focus {
    outline: none;
    background: #fff;
    border-color: #00254a;
    box-shadow: 0 0 0 3px rgba(0,37,74,.18);
}

/* ================= BUTTON ================= */
.sign-btn {
    width: 100%;
    padding: 14px;
    border-radius: 14px;
    border: none;
    background: linear-gradient(135deg, #00254a, #0a3c78);
    color: #fff;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    margin-top: 4px;
}

/* ================= CHECKBOX ================= */
.checkbox-wrap {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 16px;
}

.checkbox-wrap label {
    font-size: 13px;
    color: #555;
}

/* ================= ALERT ================= */
.alert {
    padding: 12px;
    border-radius: 12px;
    margin-bottom: 14px;
    font-size: 13px;
}

.alert-danger {
    background: #f8d7da;
    color: #721c24;
}

/* ================= ANIMATION ================= */
@keyframes fadeInUp {
    from {opacity:0; transform:translateY(25px)}
    to {opacity:1; transform:translateY(0)}
}

/* ================= TABLET ================= */
@media (max-width: 1024px) {
    .inner-box {
        max-width: 460px;
    }
}

/* ================= MOBILE ================= */
@media (max-width: 768px) {

    .forms-wrap {
        padding: 24px;
        border-radius: 20px;
    }

    .heading h2 {
        font-size: 20px;
    }

    .sign-btn {
        font-size: 14.5px;
    }
}

/* ================= SMALL MOBILE ================= */
@media (max-width: 420px) {

    .box {
        padding: 14px;
    }

    .forms-wrap {
        padding: 20px;
        border-radius: 18px;
    }

    .logo img {
        width: 38px;
    }

    .logo h4 {
        font-size: 13px;
    }

    .heading h2 {
        font-size: 18px;
    }

    .input-field {
        padding: 13px;
        font-size: 13.5px;
    }

    .sign-btn {
        padding: 13px;
        font-size: 14px;
    }
}

/* ================= EXTRA SMALL (≤360px) ================= */
@media (max-width: 360px) {

    .forms-wrap {
        padding: 18px;
    }

    .heading h2 {
        font-size: 17px;
    }
}
</style>
</head>

<body>
<main>
    <div class="box">
        <div class="inner-box">
            <div class="forms-wrap">

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="logo">
                        <img src="{{ asset('assets/login/images/logo_gelangsurya1.png') }}" alt="Logo">
                        <h4>PT. GELANG SURYA</h4>
                    </div>

                    <div class="heading">
                        <h2>ABSENSI DIGITAL</h2>
                        <p>Presensi cepat & aman berbasis GPS</p>
                    </div>

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            @foreach($errors->all() as $e)
                                {{ $e }} <br>
                            @endforeach
                        </div>
                    @endif

                    <div class="input-wrap">
                        <input type="text" name="id_user" class="input-field" placeholder="Username / Email" required>
                    </div>

                    <div class="input-wrap">
                        <input type="password" name="password" class="input-field" placeholder="Password" required>
                    </div>

                    <div class="checkbox-wrap">
                        <input type="checkbox" name="remember" id="remember">
                        <label for="remember">Remember Me</label>
                    </div>

                    <button type="submit" class="sign-btn">Sign In</button>

                    <p style="text-align:center; margin-top:14px; font-size:13px;">
                        Lupa password?
                        <a href="#" style="color:#00254a;font-weight:500">Hubungi Admin</a>
                    </p>

                </form>

            </div>
        </div>
    </div>
</main>
</body>
</html>
