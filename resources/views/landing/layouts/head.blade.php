<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Favicon (Logo Tab Browser) disesuaikan dengan file logo Anda -->
    <link rel="icon" type="image/png" href="{{ asset('temlanding/assets/images/bab.jpg') }}" />

    <!-- Title Dinamis dengan Nama yang Bagus -->
    <title>@yield('title', 'MandiriParking.id')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Disesuaikan dengan folder temlanding/assets -->
    <link rel="stylesheet" href="{{ asset('temlanding/assets/css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('temlanding/node_modules/swiper/swiper-bundle.css') }}">
    <link rel="stylesheet" href="{{ asset('temlanding/assets/css/custom.css') }}">

    

    @stack('styles')
<style>
        #hamburger {
            display: none;
            color: #ffffff;
            cursor: pointer;
            border: none;
            background: transparent;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 100;
        }

        /* Tampilan HP dan Tablet */
        @media screen and (max-width: 1023px) {
            #hamburger {
                display: flex !important;
            }

            #mobile-menu {
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                background-color: #1f2937;
                z-index: 99;
            }
        }

        /* Tampilan Laptop dan Desktop */
        @media screen and (min-width: 1024px) {
            #hamburger {
                display: none !important;
            }

            #mobile-menu {
                display: flex !important;
                position: static;
                width: auto;
                background: transparent;
                box-shadow: none;
            }
        }
    </style>
</head>
