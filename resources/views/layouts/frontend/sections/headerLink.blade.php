<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
		<meta charset="utf-8">
		<meta name="csrf-token" content="{{ csrf_token() }}">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<link rel="icon" type="image/png" sizes="35x25" href="/images/d_logo.png">
	<title>Dinfoo</title>
	<link rel="shortcut icon" href="{{ asset('images/d icon dinfoo.png') }}">
	<meta name="description" content="">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="apple-touch-icon" href="{{ asset('frontend/apple-touch-icon.png')}}">
	<link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.min.css')}}">
	<link rel="stylesheet" href="{{ asset('frontend/css/normalize.css')}}">
	<link rel="stylesheet" href="{{ asset('frontend/css/font-awesome.min.css')}}">
	<link rel="stylesheet" href="{{ asset('frontend/css/icomoon.css')}}">
	<link rel="stylesheet" href="{{ asset('frontend/css/owl.carousel.css')}}">
	<link rel="stylesheet" href="{{ asset('frontend/css/bootstrap-select.css')}}">
	<link rel="stylesheet" href="{{ asset('frontend/css/scrollbar.css')}}">
	<link rel="stylesheet" href="{{ asset('frontend/css/jquery.mmenu.all.css')}}">
	<link rel="stylesheet" href="{{ asset('frontend/css/prettyPhoto.css')}}">
	<link rel="stylesheet" href="{{ asset('frontend/css/transitions.css')}}">
	<link rel="stylesheet" href="{{ asset('frontend/css/main.css')}}">
	<link rel="stylesheet" href="{{ asset('frontend/css/color.css')}}">
	<link rel="stylesheet" href="{{ asset('frontend/css/responsive.css')}}">
	<script src="{{ asset('frontend/js/vendor/modernizr-2.8.3-respond-1.4.2.min.js')}}"></script>

    <!-- JavaScript -->
    {{-- <script src="https://unpkg.com/flickity@2/dist/flickity.pkgd.min.js"></script> --}}

    {{-- <link href="https://cdn.jsdelivr.net/npm/tailwindcss/dist/tailwind.min.css" rel="stylesheet">  --}}
    @stack('styles')
</head>