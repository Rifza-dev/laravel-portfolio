@extends('layouts.app')

@section('title', 'singleBlog')

@section('content')
    <style>
        @media screen and (max-width:900px) {
            .container1{
                flex-direction: column !important;
                height: auto !important;
            }
            .container1part1{
                width: 100% !important;

            }
            .container1part2{
                width: 100% !important;
                height: 200px !important;
            }
            .container2{
                h1{
                    font-size: 20px !important;
                }
                p{
                    font-size: 15px !important;
                }
            }
        }
        @media screen and (max-width:450px) {

            .container1part2{
                height: 150px !important;
                h1{
                    font-size: 15px !important;
                }
                p{
                    font-size: 15px !important;
                }
            }
            .container2{
                h1{
                    font-size: 15px !important;
                }
                p{
                    font-size: 15px !important;
                }
            }
        }
        @media screen and (max-width:400px) {
            .container1part2{
                h1{
                    font-size: 13px !important;
                }
                p{
                    font-size: 13px !important;
                }
                i{
                    font-size: 13px !important;
                }
            }
            .container2{

                h1{
                    font-size: 12px !important;
                }
                p{
                    font-size: 12px !important;
                }
            }
            .container2part1{
                padding: 10px !important;
                width: 80% !important;
            }
        }
    </style>
</head>

<body>
<div class="mainContainer" style="width: 100vw; height: 100vh;">
    <div class="container1"
         style="background-color: black; height: 500px; display: flex; justify-content: center; align-items: center;">
        <div class="container1part1"
             style="background-color: #000000; height: 300px; width:30% ; background-size: cover;
            background-position: center; transition: transform 0.2s; background-image: url('{{ asset($blog->thumbnail) }}');">
        </div>
        <div class="container1part2"
             style="height: 300px; width:auto;margin: 10px; display: flex; justify-content: center; align-items: center; flex-direction: column;">
            <div>
                <h1 style="color: #F4A840; font-family: 'Poppins', Sans-serif, serif; font-size: 25px;margin: 0;">
                    {{$blog->title}}
                </h1>
                <div style="color: white; padding: 5px; display: flex;justify-content: space-between;">
                    <p style="color:white; font-family: Poppins;margin: 0;">Touqeer Liaqat</p>
                    <div>
                        <i style="margin-right: 1px; color: white;
                            font-size: 20px; border-radius: 50%; padding: 6px; display: inline-block;"
                           class="fa-brands fa-square-twitter"></i>
                        <i style="margin-right: 1px; color: white;
                            font-size: 20px; border-radius: 50%; padding: 6px; display: inline-block;"
                           class="fa-brands fa-linkedin"></i>
                        <i style="margin-right: 0px; color: white;
                            font-size: 20px; border-radius: 50%; padding: 6px; display: inline-block;"
                           class="fa-brands fa-square-upwork"></i>
                    </div>

                </div>
                <p style="color:white; font-family: Poppins;margin: 0;">Written on: {{ \Carbon\Carbon::parse($blog->created_at)->format('d F Y') }}
                </p>


            </div>
        </div>
    </div>

    <div class="container2" style="background-color: #000000; height: auto;display: flex;
        justify-content: center;
        align-items: center;">

        <div  class="container2part1" style="background-color: #131414; width: 70%; height: auto;color: white;
            font-family: 'Poppins', Sans-serif, serif; font-size: 18px;padding: 20px;
            " ;>
            <h1 style="color: #F4A840">{{$blog->title}}</h1>
            {!! nl2br($blog->content) !!}
        </div>
    </div>

</div>
<script>
    const hamburger = document.querySelector('.hamburger');
    const navLinks = document.querySelector('.nav-links');


    hamburger.addEventListener('click', () => {
        navLinks.classList.toggle('show');
    });
</script>
@endsection
