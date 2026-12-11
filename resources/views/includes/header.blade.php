<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Sphere</title>
    <link rel="stylesheet" href="{{asset('assets/css/all.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/owl.carousel.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/owl.theme.green.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
</head>
<body>
    <header class="header">
        <nav class="nav-logo navbar navbar-expand-lg bg-body-tertiary">
            <div class="container header-nav-box">
                <a class="navbar-brand" href="{{route('index')}}">
                    <div class="header-logo"><img src="{{asset('assets/images/header-logo.png')}}" alt="logo"></div>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="header-link d-flex justify-content-evenly collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav d-flex justify-content-evenly">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="{{route('index')}}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('jobs')}}">Job</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('company')}}">Companies</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('about')}}">About</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('contact')}}">Contact</a>
                        </li>
                    </ul>
                </div>
                <div class="header-button">
                    <a class="btn btn-outline-primary" href="{{route('login')}}">Login</a>
                    <a class="btn btn-outline-success" href="{{route('register')}}">Register</a>
                </div>
            </div>
        </nav>
    </header>