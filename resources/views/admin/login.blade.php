<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - Đăng nhập</title>

    <!-- Bootstrap Core CSS -->
    <link href="{{asset('source/source/admin/bower_components/bootstrap/dist/css/bootstrap.min.css')}}" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="{{asset('source/source/admin/dist/css/sb-admin-2.css')}}" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="{{asset('source/source/admin/bower_components/font-awesome/css/font-awesome.min.css')}}" rel="stylesheet" type="text/css">

    <style>
        body {
            background: #f8f8f8;
        }
        .login-panel {
            margin-top: 25%;
            border: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .panel-heading {
            background-color: #0277b8 !important;
            color: white !important;
            text-align: center;
            font-weight: bold;
            font-size: 1.2em;
        }
        .btn-success {
            background-color: #0277b8;
            border-color: #0277b8;
        }
        .btn-success:hover {
            background-color: #015f94;
            border-color: #015f94;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-4 col-md-offset-4">
                <div class="login-panel panel panel-default">
                    <div class="panel-heading">
                        <h3 class="panel-title">QUẢN TRỊ VIÊN</h3>
                    </div>
                    <div class="panel-body">
                        @if(Session::has('error'))
                            <div class="alert alert-danger">{{Session::get('error')}}</div>
                        @endif
                        
                        <form role="form" action="{{route('admin-login')}}" method="POST">
                            @csrf
                            <fieldset>
                                <div class="form-group">
                                    <input class="form-control" placeholder="E-mail" name="email" type="email" autofocus required>
                                </div>
                                <div class="form-group">
                                    <input class="form-control" placeholder="Mật khẩu" name="password" type="password" required>
                                </div>
                                <div class="checkbox">
                                    <label>
                                        <input name="remember" type="checkbox" value="Remember Me">Ghi nhớ đăng nhập
                                    </label>
                                </div>
                                <!-- Change this to a button or input; adventure with caution -->
                                <button type="submit" class="btn btn-lg btn-success btn-block">Đăng nhập</button>
                            </fieldset>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="{{asset('source/source/admin/bower_components/jquery/dist/jquery.min.js')}}"></script>

    <!-- Bootstrap Core JavaScript -->
    <script src="{{asset('source/source/admin/bower_components/bootstrap/dist/js/bootstrap.min.js')}}"></script>

</body>
</html>
