
<!doctype html>
<html class="no-js" lang="">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>LOGIN</title>
    <meta name="description" content="Sufee Admin - HTML5 Admin Template">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="apple-touch-icon" href="apple-icon.png">
    <link rel="shortcut icon" href="favicon.ico">
    <link rel="stylesheet" href="{{ asset ('style/assets/css/normalize.css')}}">
    <link rel="stylesheet" href="{{ asset ('style/assets/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{ asset ('style/assets/css/font-awesome.min.css')}}">
    <link rel="stylesheet" href="{{ asset ('style/assets/css/themify-icons.css')}}">
    <link rel="stylesheet" href="{{ asset ('style/assets/css/flag-icon.min.css')}}">
    <link rel="stylesheet" href="{{ asset ('style/assets/css/cs-skin-elastic.css')}}">
    <link rel="stylesheet" href="{{ asset ('style/assets/scss/style.css')}}">
<link href='https://fonts.googleapis.com/css?family=Open+Sans:400,600,700,800' rel='stylesheet' type='text/css'>
</head>
<body class="bg-dark" style="position: relative;">

    <!-- untuk backgroundd-->
    <img src="{{ asset('images/sekolah.jpg') }}"
         alt=""
         style="position:fixed; top:0; left:0; width:100%; height:100%; object-fit:cover; z-index:0;">

    <!-- layar gelap transparan di atas background -->
    <div style="position:fixed; top:0; left:0; width:100%; height:100%; 
                background: rgba(0,0,0,0.4); z-index:1;"></div>

    <!-- LOGIN (di atas background)  -->
    <div class="sufee-login d-flex align-content-center flex-wrap" style="min-height:100vh; position:relative; z-index:2;">
        <div class="container">
            <div class="login-content">

                <div class="login-form" style="background: rgba(255,255,255,0.9); padding:25px; border-radius:10px; margin-top:-70px;">
                    <h2 class="text-center">LOGIN</h2>
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $item)
                                 <li>{{ $item}}</li>   
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('postlogin') }}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" class="form-control" value="{{old('email')}}"name="email" placeholder="isikan email @gmail.com">
                        </div>

                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" class="form-control" name="password" placeholder="isikan password">
                        </div>

                        <div class="text-center mt-3">
                            <button type="submit" class="btn btn-primary px-4 py-2">Login</button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>

</body>

</html>
