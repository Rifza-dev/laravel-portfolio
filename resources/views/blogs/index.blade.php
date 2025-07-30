@extends('layouts.app')

@section('title', 'Home - Portfolio')

@section('content')
    <style>
        .blog-card {
            display: flex;
            flex-direction: column;
            margin: 1rem auto;
            box-shadow: 0 3px 7px -1px rgb(20, 20, 20);
            margin-bottom: 1.6%;
            background: #fff;
            line-height: 1.4;
            font-family: sans-serif;
            border-radius: 5px;
            overflow: hidden;
            z-index: 0;
        }

        .blog-card a {
            color: inherit;
            text-decoration: none;
        }

        .blog-card a:hover {
            color: #F4A840;
        }

        .blog-card:hover .photo {
            transform: scale(1.3) rotate(3deg);
        }

        .meta {
            position: relative;
            z-index: 0;
            height: 200px;
        }

        .photo {
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            background-size: cover;
            background-position: center;
            transition: transform 0.2s;
        }

        .details,
        .details ul {
            margin: auto;
            padding: 0;
            list-style: none;
        }

        .details {
            position: absolute;
            top: 0;
            bottom: 0;
            left: -100%;
            margin: auto;
            transition: left 0.2s;
            background: rgba(0, 0, 0, 0.6);
            color: #fff;
            padding: 10px;
            width: 100%;
            font-size: 0.9rem;
        }

        .details a {
            text-decoration: dotted underline;
        }

        .details ul li {
            display: inline-block;
        }

        .description {
            padding: 1rem;
            background: #fff;
            position: relative;
            z-index: 1;
        }

        .description h1,
        .description h2 {
            font-family: Poppins, sans-serif;
        }

        .description h1 {
            line-height: 1;
            margin: 0;
            font-size: 1.7rem;
        }

        .description h2 {
            font-size: 1rem;
            font-weight: 300;
            text-transform: uppercase;
            color: #a2a2a2;
            margin-top: 5px;
        }

        .read-more {
            text-align: right;
        }

        .read-more a {
            color: #F4A840;
            display: inline-block;
            position: relative;
        }

        .read-more a:after {
            content: "\f061";

            margin-left: -10px;
            opacity: 0;
            vertical-align: middle;
            transition: margin 0.3s, opacity 0.3s;
        }

        .read-more a:hover:after {
            margin-left: 5px;
            opacity: 1;
        }

        .description p {
            position: relative;
            margin: 1rem 0 0;
        }

        .description p:first-of-type {
            margin-top: 1.25rem;
        }

        .description p:first-of-type:before {
            content: "";
            position: absolute;
            height: 5px;
            background: #F4A840;
            width: 35px;
            top: -0.75rem;
            border-radius: 3px;
        }

        .blog-card:hover .details {
            left: 0%;
        }



        .blog-card.alt {
            flex-direction: row-reverse;
        }
    </style>
    <style>
        @media screen and (min-width:1000px) {
            .blog-card {
                flex-direction: row;
                max-width: 70vw;
            }

            .meta {
                flex-basis: 40%;
                height: auto;
            }

            .description {
                flex-basis: 60%;
            }
        }
        @media screen and (max-width:600px){
            .description h1{
                font-size: 18px;
            }
            .blog-container-heading h1{
                font-size: 30px !important;
            }
        }
        @media screen and (max-width:400px){

            .blog-container-heading h1{
                font-size: 25px !important;
            }
        }
    </style>


</head>

<body>

<div id="blog-container" style="margin-top: 90px;">
    <div class="blog-container-heading" style="margin-top: 50px;" >
        <h1 style="color: #F4A840;margin: 30px 0;
            text-align: center;
            font-family: 'Poppins', Sans-serif, serif;
            font-size: 40px;">Latest Blogs</h1>
    </div>

    @foreach($blogs as $index => $blog)
    <div style="height: 250px;" class="blog-card {{ $index % 2 !== 0 ? 'alt' : '' }}">
        <div class="meta">
            <div class="photo"
                 style="background-image:  url('{{ asset($blog->thumbnail) }}')"></div>

            <ul class="details">
                <li class="author">Touqeer Liaqat</li>
            </ul>
        </div>
        <div class="description" style="background-color: #252323;color: white;">
            <h1>
                {{$blog->title}}
            </h1>


            <div class="descriptionContent" style="
                                 color: white;
                                text-decoration: none;
                                font-size: 17px;
                                overflow: hidden;

                                white-space: normal;
                                line-height: 1.5;
                                display: -webkit-box;
                                -webkit-box-orient: vertical;
                                -webkit-line-clamp: 5;
                                margin:5px">{!! nl2br($blog->content) !!}</div>
            <p class="read-more"
               style="margin: 10px;">
                <a href="{{ route('blog.show', $blog->id) }}">Read More</a>
            </p>

        </div>
    </div>
    @endforeach
</div>
<script>
    const hamburger = document.querySelector('.hamburger');
    const navLinks = document.querySelector('.nav-links');


    hamburger.addEventListener('click', () => {
        navLinks.classList.toggle('show');
    });
</script>
@endsection
