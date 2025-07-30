    @extends('layouts.app')

    @section('title', 'Home - Portfolio')

    @section('content')
        <style>
            .slider-btn {
                position: absolute;
                top: 50%;
                transform: translateY(-50%);
                background-color: transparent;
                border: 2px solid rgba(255, 255, 255, 0.5);
                color: white;
                font-size: 18px;
                cursor: pointer;
                z-index: 10;
                padding: 10px;
                border-radius: 5px;
                transition: background-color 0.3s ease, border-color 0.3s ease;
            }

            .slider-btn:hover {
                background-color: rgba(255, 255, 255, 0.1);
                border-color: rgba(255, 255, 255, 1);
            }
        </style>
        <style>
            @media screen and (max-width: 1300px) {
                select {
                    width: 200px !important;
                }

            }

            @media screen and (max-width: 1200px) {
                select {
                    width: 200px !important;
                }

                .containerHeadingFilter p {
                    font-size: 15px;
                }
            }

            @media screen and (max-width: 1100px) {
                .container {
                    width: 90% !important
                }

                .containerHeading {
                    width: 90% !important
                }

                .container p {
                    font-size: 15px;
                }
            }

            @media screen and (max-width: 900px) {
                .container {
                    width: 90% !important;
                    flex-direction: column;
                }

                .containerpart1 {
                    width: 100% !important;
                    height: auto;
                    /* Allow the content to dictate the height */
                }

                .containerpart2 {
                    width: 100% !important;
                    height: auto !important;
                    position: relative;
                    overflow: hidden;
                    display: flex;
                    align-items: center;
                }

                .slider {
                    width: 100% !important;
                    height: auto;
                    display: flex;
                    transition: transform 0.5s ease;
                }

                .slider img {
                    width: 100% !important;
                    height: auto;
                    display: block;
                    object-fit: cover;
                }

                .container p {
                    font-size: 15px;
                }

                select {
                    width: 150px !important;
                }

                .containerHeadingFilter p {
                    font-size: 13px;
                }
            }

            @media screen and (max-width:700px) {
                .containerHeading {
                    flex-direction: column !important;
                }

                .containerHeadingFilter {
                    margin: 0 !important;
                    width: 100% !important;
                }

                .containerHeadingFilterForm {
                    flex-direction: column;
                    justify-content: flex-start !important;
                    align-items: flex-start !important;
                }

                select {
                    width: 200px !important;
                }

                .containerHeadingName {
                    width: 100% !important;
                }
            }

            @media screen and (max-width:400px) {
                .containerHeadingName {
                    width: 100% !important;
                }

                .containerHeadingName h1 {
                    font-size: 30px !important;
                }

                .containerHeadingFilterForm {
                    width: 100% !important;
                }

                form {
                    flex-direction: column;
                    width: 100% !important;
                }

                select {
                    width: 100% !important;
                }

                form button {
                    width: 100% !important;
                }

                .container {
                    padding: 0px !important;
                }

                .containerpart1 {
                    overflow: hidden !important;
                    margin: 0 !important;

                    h1 {
                        text-align: center;
                        font-size: 16px !important;
                    }

                    strong {
                        font-size: 12px !important;
                    }

                    p {
                        font-size: 11px !important;
                        object-fit: contain !important;
                        padding: 5px !important;
                        word-wrap: break-word;
                    }
                }
                .navbarContent span{
                    font-size: 12px !important;
                }
                .portfolioNavbar{
                    padding: 10px !important;
                }
                .hamburger{
                    font-size: 17px !important;
                }
            }
        </style>

        <div class="maincontainer"
             style="background-color:black; height:auto; width: 100%; display: flex; justify-content: center; align-items: center; flex-direction: column;">

            <!-- Heading + Filter -->
            <div class="containerHeading" style="width:70%;display:flex;flex-direction:row">
                <div class="containerHeadingName"
                     style="margin-top: 100px; width: 40%; height: 100px;display: flex ;justify-content: center;align-items: center;">
                    <h1 style="color:#F28705; font-family: 'Poppins', Sans-serif, serif; font-size: 50px;">
                        Portfolio</h1>
                </div>

                <!-- Filter Dropdown -->
                <div class="containerHeadingFilter"
                     style="color: white; width: 60%; padding: 10px; border-radius: 10px;display: flex;justify-content: flex-start;margin-top: 100px;">
                    <div class="containerHeadingFilterForm"
                         style="display: flex;justify-content: center;align-items: center;">
                        <p style="font-weight: bold; margin-right: 10px;">Filter By Technology:</p>
                        <select id="technology"
                                style="width: 250px; height: 35px; border: none; border-radius: 5px; padding: 5px; font-size: 14px; background-color: #242828; color: white; outline: none;">
                            <option value="all">All</option>
                            @foreach($technologies as $technology)
                                <option value="{{ $technology->name }}">{{ $technology->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Projects -->
            @foreach($projects as $index => $project)
                <div class="project-card"
                     data-technologies="{{ $project->technologies->pluck('name')->join(',') }}"
                     style="margin: 20px; background-color: #242828; width: 70%; height: auto; padding: 20px; display: flex; flex-wrap: nowrap;">

                    <!-- Left: Project Info -->
                    <div style="width: 50%; height: 100%; color: white; margin: 10px;" class="containerpart1">
                        <h1 style="color:#F28705;">
                            {{ $project->name }}
                        </h1>
                        <p><strong style="color:#F28705;">Technologies Used: </strong>
                            {{ $project->technologies->pluck('name')->join(', ') }}
                        </p>
                        <p><strong style="color:#F28705;">Description: </strong>
                            {{ $project->description }}
                        </p>
                    </div>

                    <!-- Right: Scrollable Slider -->
                    <div style="width: 50%; position: relative; overflow: hidden;" class="containerpart2">
                        <div class="slider-wrapper" style="height: 400px; overflow: hidden;">
                            <!-- Slider Track -->
                            <div class="slider-track" id="slider-track-{{ $index }}"
                                 style="display: flex; transition: transform 0.5s ease-in-out; height: 100%;">
                                @foreach($project->thumbnails as $thumbnail)
                                    <div class="slider-item"
                                         style="flex-shrink: 0; width: 100%; padding: 10px; box-sizing: border-box;">
                                        <img src="{{ $thumbnail }}" alt="Project Image"
                                             style="width: 100%; height: 100%; object-fit: cover;">
                                    </div>
                                @endforeach
                            </div>

                            <!-- Left Arrow -->
                            <img src="/images/left-arrow-white.png" alt="←" class="slider-btn left"
                                 data-index="{{ $index }}"
                                 style="position: absolute; top: 50%; left: 10px; transform: translateY(-50%); width: 40px; cursor: pointer; z-index: 10;"/>

                            <!-- Right Arrow -->
                            <img src="/images/left-arrow-white.png" alt="→" class="slider-btn right"
                                 data-index="{{ $index }}"
                                 style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%) scaleX(-1); width: 40px; cursor: pointer; z-index: 10;"/>
                        </div>
                    </div>

                </div>
            @endforeach

        </div>

        <script>
            $('#technology').on('change', function () {
                const selectedTech = $(this).val().toLowerCase();

                $('.project-card').each(function () {
                    const techs = $(this).data('technologies').toLowerCase();
                    if (selectedTech === 'all' || techs.includes(selectedTech)) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
            });

            const sliderIndexes = {};

            document.querySelectorAll('.slider-btn').forEach(button => {
                button.addEventListener('click', () => {
                    const index = button.getAttribute('data-index');
                    const track = document.getElementById(`slider-track-${index}`);
                    const items = track.querySelectorAll('.slider-item');

                    if (!sliderIndexes[index]) sliderIndexes[index] = 0;

                    const direction = button.classList.contains('left') ? -1 : 1;
                    const itemWidth = items[0].offsetWidth + 20; // 10px padding on each side
                    const maxIndex = items.length - 1;

                    sliderIndexes[index] += direction;

                    if (sliderIndexes[index] < 0) sliderIndexes[index] = maxIndex;
                    if (sliderIndexes[index] > maxIndex) sliderIndexes[index] = 0;

                    track.style.transform = `translateX(-${sliderIndexes[index] * itemWidth}px)`;
                });
            });
        </script>


    @endsection
