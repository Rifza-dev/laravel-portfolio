@extends('layouts.app')

@section('title', 'Home - Portfolio')

@section('content')
<div
    class="backgroundimg"
    style="
         display: flex; align-items: center; justify-content: center;
         min-height: 100vh; background-image: url(/images/home-slide-1-bg.webp);
         background-color: #000000;
        /*opacity: 0.5;*/">
    <div>
        <h1 class="title">Custom Web Development <br>&amp; Consultancy</h1>
    </div>
</div>
<div style="background-color: #232323; padding-top: 30px;">
    <div class="container1" style="max-width: 1240px; padding: 0 8px; margin-left: auto; margin-right: auto;">
        <h1 style="margin: 30px 0; color: white; text-align: center; font-size: 40px;">
            Latest Projects
        </h1>

        <div class="slider-container" style="display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;">

            <img class="slider-icon left" src="/images/left-arrow-white.png" alt="left-arrow"
                 onclick="scrollSlider('left','left')" />

            <div class="slider" id="projects-slider">

                 @foreach($projects as $project)
                <div class="slider-item" onclick="showProjectDetails( {{$project->id}})" style="
                        /* min-width: 10.33%; */
                        width: 290px;
                        padding: 10px;
                        box-sizing: border-box; ">
                    <div style="min-width: 365px">
                        <div class="card project_card" style="width: 239px; border: none;">
                            <div class="card-body" style="height: 220px;">
                                <img style="height: 100%;width: 100%;" src="{{collect($project->thumbnails)->first()}}" alt=""
                                     class="img-fluid project_image w-100">
                                <div class="image_overlay">
                                    <div class="project_text">
                                        <a
                                            href="{{$project->link}}" target="_blank">
                                            {{$project->name}}
                                        </a>
                                        <p class="">
                                            {{ $project->technologies->pluck('name')->join(', ') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <p class="project_name_last">
                            <a href="{{$project->link}}" target="_blank">
                                {{$project->name}}
                            </a>
                        </p>
                    </div>


                </div>
                @endforeach
            </div>


            <img class="slider-icon right" src="images/left-arrow-white.png" alt="right-arrow"
                 onclick="scrollSlider('right','projects')" />
        </div>
        <div style="width: 100%;height: 20px;display: flex;justify-content: flex-end;" >
            <a style="color: #F4A840;font-size: 18px;" href="/project">
                Explore All Projects
            </a>
        </div>
    </div>
</div>
<div id="project-popup" style="display: none; position: fixed; top: 20%; left: 30%; width: 40%; background: black;color:white;
    padding: 20px; z-index: 1000;">

    <div id="popup-content">
        <div class="slider-container" style="display: flex; align-items: center; position: relative; overflow: hidden;">
            <img class="slider-icon left" src="/images/left-arrow-white.png" alt="left-arrow" onclick="scrollSlider('left', 'popup')" style="cursor: pointer;"/>
            <div class="popup-slider" id="popup-slider" style="overflow-y: hidden; display: flex; transition: transform 0.5s ease-in-out; height: 300px; width: 100%; position: relative;">

            </div>
            <img class="slider-icon right" src="/images/left-arrow-white.png" alt="right-arrow" onclick="scrollSlider('right', 'popup')" style="cursor: pointer;"/>
        </div>
    </div>

    <div style="margin-top:10px;width: 100%;display: flex;justify-content: center;align-items: center;">
        <button onclick="closePopup()" style="cursor: pointer;border-radius: 5px;height:30px;width:60px;background-color: #F28705;border: none;color: white;">Close</button>
    </div>
</div>




<div class="blogContainer" style="background-color: #232323; padding-top: 30px;">
    <div class="container1" style="max-width: 1240px; padding: 0 8px; margin-left: auto; margin-right: auto;">
        <h1 style="margin: 30px 0; color: white; text-align: center; font-size: 40px;">Latest Blogs</h1>

        <div class="slider-container" style="display: flex; align-items: center; position: relative; overflow: hidden;">
            <img class="slider-icon left" src="/images/left-arrow-white.png" alt="left-arrow" onclick="scrollSlider('left', 'blogs')" />
            <div class="slider" id="blogs-slider">
                @foreach($blogs as $blog)
                <div class="slider-item" style="min-width: 50.33%; padding: 10px; box-sizing: border-box;">
                    <div style="display: flex; justify-content: center; align-items: center;">
                        <img class="blog-image" src="{{$blog->thumbnail}}" alt="Blog Thumbnail" />
                        <div>

                            <a class="blog-content" style="color: #F4A840; text-decoration: none;" href="{{ route('blog.show', $blog->id) }}" title="{{$blog->title}}">
                                <h2>{{$blog->title}}</h2>
                            </a>
                            <a class="blog-content" style="color: white; text-decoration: none;" href="{{ route('blog.show', $blog->id) }}" title="{{$blog->content}}">
                                {{$blog->content}}
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach

            </div>
            <img class="slider-icon right" src="images/left-arrow-white.png" alt="right-arrow" onclick="scrollSlider('right', 'blogs')" />
        </div>
        <div style="width: 100%;height: 20px;display: flex;justify-content: flex-end;" >
            <a style="color: #F4A840;font-size: 18px;" href="/blog">
                Explore All Blogs
            </a>
        </div>
    </div>
</div>

<div class="testimonialContainer" style="background-color: #232323; padding-top: 30px;">
    <div class="container1" style="max-width: 1240px; padding: 0 8px; margin-left: auto; margin-right: auto;">
        <h1 style="margin: 30px 0; color: white; text-align: center; font-size: 40px;">
            Customer Testimonials
        </h1>


        <div class="slider-container" style="display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;">


            <img class="slider-icon left" src="/images/left-arrow-white.png" alt="left-arrow" onclick="scrollSlider('left', 'testimonials')" />

            <div class="slider"  id="testimonials-slider">
                @foreach($testimonials as $index => $testimonial)
                <div key={{$index}} class="slider-item"  style="min-width: 100%;">
                    <div style="width: 100%; display: flex; justify-content: center;">
                        <figure>
                            <img width="115" height="115"
                                 src="{{$testimonial->thumbnail}}"
                                 class="img-rounded" alt={{$testimonial->customer_name}} loading="lazy"
                                 style="border-radius: 50%; object-fit: cover; width: 115px; height: 115px;" />
                        </figure>
                    </div>

                    <div class="eael-testimonial-content">
                        <div class="eael-testimonial-text" style="display: flex; justify-content: center;">
                            <p style="width: 90%;" class="text-center">
                                {{$testimonial->message}}
                            </p>
                        </div>
                        <p class="eael-testimonial-user text-center">
                            {{$testimonial->customer_name}}
                        </p>
                    </div>
                </div>
                @endforeach

            </div>

            <img class="slider-icon right" src="/images/left-arrow-white.png" alt="right-arrow" onclick="scrollSlider('right', 'testimonials')" />

        </div>


    </div>
</div>
<div class="technologiesContainer" style="background-color: #232323; padding-top: 30px;">
    <div class="container1" style="max-width: 1240px; padding: 0 8px; margin-left: auto; margin-right: auto;">
        <h1 style="margin: 30px 0; color: white; text-align: center; font-size: 40px;">Technologies</h1>

        <div class="slider-container" style="display: flex;
          align-items: center;
          position: relative;
          overflow: hidden;">

            <img class="slider-icon left" src="/images/left-arrow-white.png" alt="left-arrow" />

            <div class="slider" style="padding: 30px;" id="technologies-slider">
                @foreach($technologies as $index => $technology)
                <div class="technologiesContainerimg" key="{{$index}}" style="min-width: 100px; display: flex; justify-content: center;">
                    <img class="tech-thumbnail" style="height: auto; width: 55%; max-width: 140px;"
                         src="{{$technology->thumbnail}}"
                         alt=""{{$technology->name}}>
                </div>
                @endforeach

            </div>


            <img class="slider-icon right" src="images/left-arrow-white.png" alt="right-arrow"
                 onclick="scrollSlider('right')" />
        </div>


    </div>
</div>
<div style="background-color: #232323; color: white; font-weight: 500; padding-bottom: 20px"
     class="d-flex justify-center">

    © 2024 Liateq
</div>
<div class="modal"id="modal" style="display: none;"></div>
<script>

    const hamburger = document.querySelector('.hamburger');
    const navLinks = document.querySelector('.nav-links');


    hamburger.addEventListener('click', () => {
        navLinks.classList.toggle('show');
    });

    let currentImageIndex = 0;
    let images = [];
    let totalImages = 0;

    function showProjectDetails(projectId) {
        fetch(`/project-details/${projectId}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Project not found');
                }
                return response.json();
            })
            .then(data => {
                const popupContent = document.getElementById('popup-content');

                const imagesHtml = (Array.isArray(data.thumbnail) && data.thumbnail.length > 0)
                    ? data.thumbnail.map((image, index) =>
                        `<div class="slider-item" style="margin:20px;width: 450px; padding: 10px; box-sizing: border-box;">
                        <img src="/${image}" alt="${data.name}" class="popup-image" style="width: 100%; height: auto; transition: opacity 0.5s ease;">
                    </div>`).join('')
                    : '<p>No additional images available.</p>';

                popupContent.innerHTML = `
                <h2 style="color:#F4A840">${data.name}</h2>
                <p><strong>Link:</strong> <a href="${data.link}" target="_blank">${data.link}</a></p>
                <p><strong>Technologies:</strong> ${data.technologies}</p>
                <div class="slider-container" style="display: flex; align-items: center; position: relative; overflow: hidden;">
                    <img class="slider-icon left" src="/images/left-arrow-white.png" alt="left-arrow" onclick="scrollSlider('left', 'popup')" style="cursor: pointer;"/>
                    <div class="popup-slider" id="popup-slider" style="display: flex; transition: transform 0.5s ease-in-out;height: 300px;">
                        ${imagesHtml}
                    </div>
                    <img class="slider-icon right" src="/images/left-arrow-white.png" alt="right-arrow" onclick="scrollSlider('right', 'popup')" style="cursor: pointer;"/>
                </div>
                <p style="margin:20px"><strong style="color:#F4A840">Description:</strong> ${data.description}</p>
            `;


                const popup = document.getElementById('project-popup');
                popup.style.display = 'block';

                const modal = document.getElementById('modal');
                modal.style.display='block'
                modal.classList.add('show');
                document.body.classList.add('no-scroll');


                const images = document.querySelectorAll('.popup-image');
                const totalImages = images.length;
                let currentImageIndex = 0;

                images[currentImageIndex].style.opacity = '1';
                images[currentImageIndex].style.visibility = 'visible';
            })
            .catch(err => {
                console.error('Error fetching project details:', err);
                alert('Unable to fetch project details. Please try again.');
            });
    }

    function scrollSlider(direction, sliderType) {
        const slider = document.getElementById(`${sliderType}-slider`);
        if (!slider) {
            console.error(`Slider with ID "${sliderType}-slider" not found.`);
            return;
        }

        const images = slider.querySelectorAll('.slider-item');
        const totalImages = images.length;

        if (totalImages === 0) {
            console.error(`No slider items found in slider: ${sliderType}-slider.`);
            return;
        }

        const itemWidth = images[0]?.offsetWidth || 300; // Default width if not found
        const scrollAmount = itemWidth;

        console.log(`Direction: ${direction}, Total Images: ${totalImages}, Current Index: ${currentImageIndex}`);

        if (direction === 'left') {
            slider.scrollLeft -= scrollAmount;
            currentImageIndex = (currentImageIndex === 0) ? totalImages - 1 : currentImageIndex - 1;
        } else if (direction === 'right') {
            slider.scrollLeft += scrollAmount;
            currentImageIndex = (currentImageIndex === totalImages - 1) ? 0 : currentImageIndex + 1;
        }

        console.log(`New Index: ${currentImageIndex}, ScrollLeft: ${slider.scrollLeft}`);
        updateButtonVisibility(slider);
    }

    function updateButtonVisibility(slider) {
        const leftButton = slider.previousElementSibling;
        const rightButton = slider.nextElementSibling;

        if (leftButton) {
            leftButton.style.display = slider.scrollLeft === 0 ? 'none' : 'block';
        }

        if (rightButton) {
            rightButton.style.display =
                slider.scrollLeft + slider.offsetWidth >= slider.scrollWidth ? 'none' : 'block';
        }
    }

    document.addEventListener('click', function(event) {
        const popup = document.getElementById('project-popup');
        const popupContent = document.getElementById('popup-content');


        if (!popupContent.contains(event.target) && event.target !== popup) {
            closePopup();
        }
    });


    function closePopup() {
        const popup = document.getElementById('project-popup');
        popup.style.display = 'none';
        const modal=document.getElementById('modal')
        modal.style.display='none'
        document.body.style.backgroundColor = '';
        document.body.classList.remove('no-scroll');
    }


</script>
@endsection
