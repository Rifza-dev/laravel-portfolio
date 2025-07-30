<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <title>@yield('title', 'Portfolio')</title>

    {{-- Add inline styles if needed --}}
    <style>
        @stack('styles')
    </style>
    <style>
        .slider {
            display: flex;
            flex-wrap: nowrap;
            overflow-x:auto;
            scroll-behavior: smooth;
            gap: 10px;
            width: 100%;
            -ms-overflow-style: none;
            scrollbar-width: none;
            transition: transform 0.5s ease-in-out;
        }

        .slider::-webkit-scrollbar {
            display: none;

        }



        .slider-icon {
            width: 18px;
            cursor: pointer;
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
        }

        .slider-icon.left {
            left: 0;
            margin-left: 10px;
            top: 50%;
        }

        .slider-icon.right {
            right: 0;
            margin-right: 10px;
            top: 50%
        }

        .blog-image {
            width: 120px;
            height: auto;
            border-radius: 2px;
            border: none;
            display: block;
            height: 120px;
        }

        .blog-content {
            color: white;
            text-decoration: none;
            font-size: 14px;
            overflow: hidden;

            white-space: normal;
            line-height: 1.5;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 3;
            margin: 10px
        }
        .slider-container {
            overflow: hidden;
            position: relative;
            display: flex;
            align-items: center;
        }


        .modal {
            display: none;
            position: fixed;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            opacity: 0.5;
            transition: opacity 0.3s ease-in-out; /* Smooth fade-in effect */
        }

        .modal.show {

            opacity: 1;
        }


    </style>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', Sans-serif, serif;
            background-color: #000000;
        }

        .nav-link {
            font-size: 18px;
            font-weight: 500;
            /* background-color: #232323; */
            color: #FFFFFF;
            padding: 0px 15px 0px 15px;
            font-family: "Poppins", Sans-serif, serif;
            text-decoration: none;
        }

        .title {
            color: #FFFFFF;
            font-family: "Poppins", Sans-serif;
            font-size: 55px;
            font-weight: 700;
            line-height: 60px;
            text-align: center;
        }

        .card {
            position: relative;
            display: flex;
            flex-direction: column;
            min-width: 0;
            word-wrap: break-word;
            background-color: #fff;
            background-clip: border-box;
            border: 1px solid rgba(0, 0, 0, .125);
            border-radius: .25rem;
        }

        .project_card:hover .image_overlay {
            /*height: 100%;*/
            height: 100px;
            /*height: auto;*/
        }

        .image_overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background-color: rgba(51, 51, 51, 0.9);
            overflow: hidden;
            width: 100%;
            height: 0;
            transition: .5s ease;
            border-radius: 5px;
        }

        .project_text {
            text-align: center;
            color: white;
        }

        .project_name_last {
            position: relative;
            font-size: 16px;
            padding-left: 4px;
            margin-top: 15px;
        }

        .project_name_last a {
            color: gray !important;
            padding-top: 10px !important;
            text-decoration: none;
        }

        .project_text a {
            color: #F28705 !important;
            position: relative;
            font-size: 16px;
            display: inline-block;
            font-weight: bold !important;

        }

        .slider {
            scrollbar-width: none;
            /* Firefox */
            -ms-overflow-style: none;
            /* IE and Edge */
        }

        .slider::-webkit-scrollbar {
            display: none;
            /* Chrome, Safari, Edge */
        }

        .slider-icon {
            height: 20px;
            width: 20px;
            /*border: 1px solid black;*/
            /*border-radius: 50%;*/
            position: absolute;
            z-index: 3;
            top: 82px;
        }

        .left-icon {
            transform: rotate(180deg);
        }

        .right-icon {
            /*transform: rotate(0deg);*/
            right: -4px;
        }

        .img-rounded {
            border-radius: 50%;
            height: auto;
        }
    </style>

    <style>
        .w-100 {
            width: 100%;
        }

        .d-flex {
            display: flex;
        }

        .justify-center {
            justify-content: center;
        }

        .direction-column {
            flex-direction: column;
        }

        .text-center {
            text-align: center;
        }

        .gap-3 {
            gap: 16px;
        }

        .gap-2 {
            gap: 8px;
        }

        .row {
            display: flex;
            flex-wrap: wrap;
        }

        .row>* {
            padding: 4px;
        }
    </style>

    <style>
        .container,
        .container-fluid,
        .container-lg,
        .container-md,
        .container-sm,
        .container-xl,
        .container-xxl {
            width: 100%;
            /*padding-right: var(--bs-gutter-x, .75rem);*/
            /*padding-left: var(--bs-gutter-x, .75rem);*/
            margin-right: auto;
            margin-left: auto;
        }

        @media (min-width: 576px) {

            .container,
            .container-sm {
                max-width: 540px;
            }
        }

        @media (min-width: 768px) {

            .container,
            .container-md,
            .container-sm {
                max-width: 720px;
            }
        }


        @media (min-width: 992px) {

            .container,
            .container-lg,
            .container-md,
            .container-sm {
                max-width: 960px;
            }
        }

        @media (min-width: 1200px) {

            .container,
            .container-lg,
            .container-md,
            .container-sm,
            .container-xl {
                max-width: 1140px;
            }
        }

        @media (min-width: 1400px) {

            .container,
            .container-lg,
            .container-md,
            .container-sm,
            .container-xl,
            .container-xxl {
                max-width: 1320px;
            }
        }





        .col-6 {
            flex: 0 0 auto;
            width: 50%;
        }

        @media (min-width: 576px) {
            .col-sm-6 {
                flex: 0 0 auto;
                width: 50%;
            }

            .col-sm-4 {
                flex: 0 0 auto;
                width: 33.3333333333%;
            }
        }

        @media (min-width: 768px) {
            .col-md-4 {
                flex: 0 0 auto;
                width: 33.3333333333%;
            }

            .col-md-3 {
                flex: 0 0 auto;
                width: 25%;
            }
        }


        @media (min-width: 992px) {
            .col-lg-4 {
                flex: 0 0 auto;
                width: 33.3333333333%;
            }
        }
    </style>
    <style>
        .eael-testimonial-text {
            color: #FFFFFF;
            font-size: 20px;
        }

        .eael-testimonial-content .eael-testimonial-text {
            font-size: 100%;
            font-style: italic;
            line-height: 1.5;
            margin-top: 0px;
            margin-bottom: 10px;
            word-wrap: break-word;
        }

        .eael-testimonial-user {
            color: #F4A840;
            font-family: "Arial", Sans-serif;
            font-size: 27px;
            font-weight: bold;
        }

        .popup-slider img {
            width: auto;
            height: 100%;
            object-fit: contain;
            transition: opacity 0.5s ease;
        }
        #project-popup {
            display: none;
            position: fixed;
            top: 20%;
            left: 30%;
            width: 40%;
            height: 70%;
            background: black;
            color: white;
            padding: 20px;
            z-index: 1000;
            overflow-y: auto;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            border-radius: 10px;
        }
        #project-popup::-webkit-scrollbar {
            display: none;
        }
        #project-popup {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        body.no-scroll {
            overflow: hidden;
        }

    </style>
    <style>
        @media (max-width: 768px) {

            .nav-links {
                display: none !important;
                flex-direction: column;
                align-items: flex-start;
                background-color: #242828;
                padding: 10px 20px;
                border-radius: 10px;
                position: absolute;
                top: 80px;
                right: 20px;
                width: auto;
            }

            .nav-links.show {
                display: flex !important;
            }

            .hamburger {
                display: block !important;
            }
            .navbarContent span{
                font-size: 17px !important;
            }
            .portfolioNavbar{
                padding: 10px !important;
            }
            .navbarContent img{
                width: 20px !important;
            }

        }
    </style>
    <style>
        @media screen and (max-width:900px) {
            .backgroundimg{
                h1{
                    font-size: 2.3rem !important;
                }
            }
            .blogContainer .slider-item{
                min-width: 100% !important;
            }
            .blogContainer .blog-image{
                width: 100px !important;
                height: 100px;
            }
            .blogContainer{
                h2{
                    font-size: 15px !important;
                }
                a{
                    font-size: 13px !important;
                }
            }
            .blog-content{
                -webkit-line-clamp: 4;
            }
            .popup-slider{
                .slider-item{

                }
            }
        }
        @media screen and (max-width:600px) {
            .backgroundimg{
                h1{
                    font-size: 1.8rem !important;
                }
            }
            h1{
                font-size: 1.3rem !important;
            }
            .eael-testimonial-text p{
                font-size: 12px !important;
            }
            .eael-testimonial-user{
                font-size: 20px !important;
            }
        }
        @media screen and (max-width:450px) {
            .backgroundimg{
                h1{
                    font-size: 1.6rem !important;
                }
            }
            h1{
                font-size: 1.4rem !important;
            }
            .blog-image{
                display: none;
            }
            .testimonialContainer h1{
                font-size: 20px;
            }
            .technologiesContainer .slider img{
                width: 45px !important;
            }
            .technologiesContainerimg{
                min-width: 50px !important;
            }
        }
        .popup-slider {
            display: flex;
            overflow-x: auto;
            overflow-y: hidden;
            scroll-behavior: smooth;
            height: 300px;
            position: relative;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        .popup-slider::-webkit-scrollbar {
            display: none;
        }
        .popup-slider{
            .slider-item {
                flex: 0 0 auto;
                width: 100%;
                margin-right: 20px;
                box-sizing: border-box;
            }
            img {
                object-fit: contain;
                width: 100%;
                height: 100%;
                transition: opacity 0.5s ease;
            }
        }


    </style>
</head>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<body>

@include('partials.navbar')

@yield('content')

@stack('scripts')
</body>
</html>
