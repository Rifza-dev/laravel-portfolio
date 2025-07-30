<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Portfolio Admin Panel</title>
        <style>
        .nav-link {
            color: white;
            margin-left: 20px;
            font-weight: 600;
            text-transform: uppercase;
            font-family: 'Poppins', sans-serif;
            text-decoration: none;
        }
    </style>
</head>
<body style="margin: 0; padding: 0; background-color: white; color: white;">

<div style="display: flex; align-items: center; justify-content: center;">
    <div style="position: fixed; top: 0; z-index: 10; width: 100%; max-width: 1140px; padding-top: 10px;">
        <div style="background-color: #242828; border-radius: 100px; display: flex; justify-content: space-between; align-items: center; padding: 20px; margin: 0 20px;">
            <div style="display: flex; align-items: center;">
                <span style="color: white; font-size: 22px; font-weight: 600; line-height: 18px; font-family: 'Poppins', Sans-serif, serif; letter-spacing: 1px; padding-left: 10px; text-transform: uppercase;">
                    Portfolio Admin Panel
                </span>
            </div>

            <div>
                <a href="{{ route('admin.projects.index') }}" class="nav-link">Project</a>
                <a href="{{ route('admin.blogs.index') }}" class="nav-link">Blogs</a>
                <a href="{{ route('admin.testimonials.index') }}" class="nav-link">Testimonial</a>
                <a href="{{ route('admin.technology.index') }}" class="nav-link">Technologies</a>
            </div>
        </div>
    </div>
</div>

<div style="padding-top: 120px;">
    @yield('content')
</div>

</body>
</html>
