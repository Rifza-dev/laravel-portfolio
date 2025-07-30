@extends('layouts.app')

@section('title', 'Home - Portfolio')

@section('content')
    <style>

        .container {
            width: 100%;
            max-width: 700px;
            min-height: 400px;
            border-radius: 20px;
            position: relative;
            transition: 1.5s ease-in-out;

            font-family: 'Poppins', Sans-serif, serif;
        }


        .side {
            position: absolute;
            text-align: center;
            width: 100%;
            height: 100%;
            padding: 20px 50px;
            color: #fff;

            backface-visibility: hidden;
            border-radius: 20px;
        }
        .content {
            transform: translatez(70px) scale(0.8);
            line-height: 1.5em;
        }
        .content h1 {
            position: relative;
        }
        .content p {
            margin-top: 50px;
            line-height: 2em;
        }
        .content h1:before {
            content: "";
            position: absolute;
            bottom: -20px;
            height: 3px;
            background-color: #F28705;
            width: 70px;
            left: 50%;
            transform: translateX(-50%);
        }
        form {
            text-align: left;
            font-size: 20px;
        }
        .back h1 {
            margin: 0;
        }
        form label,
        form input {
            display: block;
        }
        form input,
        form textarea {
            background: transparent;
            border: 0;
            border-bottom: 2px solid #444;
            padding: 5px;
            width: 100%;
            color: #fff;
        }
        form label {
            margin: 15px 0;
        }
        form input[type="submit"] {
            display: block;
            width: auto;
            margin: 10px auto;
            padding: 5px 10px;
            border: 3px solid #555;
            border-radius: 4px;
            color: #fff;
            cursor: pointer;
        }

        .white-mode {
            text-decoration: none;
            padding: 7px 10px;
            background-color: #122;
            border-radius: 3px;
            color: #fff;
            transition: 0.35s ease-in-out;
            position: fixed;
            left: 15px;
            bottom: 15px;
            font-family: "Montserrat";
        }

        .white-mode:hover {
            background-color: #fff;
            color: #122;
        }

    </style>
    <style>
        @media (max-width: 768px) {
            .side{
                padding: 5px !important;
            }
            form{
                font-size: 15px;
            }
            form{
                input{
                    font-size: 15px !important;
                }
                textarea{
                    font-size: 15px !important;
                }
            }
            .content h1{
                font-size: 25px;
            }
            button{
                width: 60px !important;
                font-size: 15px !important;
            }

        }
        @media screen and (max-width:400px) {
            .content h1{
                font-size: 20px;
            }
        }
    </style>
<div class="mainContainer"
     style=
         "background-color: black;
         height: 100vh;
         width: 100%;
         display: flex;
         justify-content: center;
         align-items: center;
         ">
    <div class="container">
        <div class="back side">
            <div class="content">
                <h1>Contact Me</h1>
                <form>
                    <label>Your Name :</label>
                    <input style="font-size: 20px;" type="text" placeholder="Touqeer Liaqat">
                    <label>Your E-mail :</label>
                    <input style="font-size: 20px;" type="text" placeholder="Example@mail.com">
                    <label>Your message :</label>
                    <textarea style="font-size: 20px;" placeholder="The Subject"></textarea>
                    <div style="display: flex;justify-content: center;align-items: center;margin: 15px;">
                        <button style="border-radius: 10px;height:50px;width: 80px;font-family: 'Poppins', Sans-serif, serif;background-color: #F28705;border: none;font-size: 18px;color: black;cursor: pointer;" type="submit">
                            Submit</button>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>
<div id="successPopup" style="
    display: none;
    position: fixed;
    bottom: 50px;
    right: 20px;
    background-color: white;
    padding: 15px 20px;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.25);
    text-align: center;
    font-family: 'Poppins', Sans-serif;
    z-index: 1000;
    color: #F28705;
    font-size: 16px;
    border-bottom: 5px solid #F28705;
    animation: fade-in 0.5s ease-in-out;">
    <p>Message Submitted Successfully!</p>
</div>
<script>
    document.querySelector("form").addEventListener("submit", async function (e) {
        e.preventDefault();

        const name = document.querySelector("input[placeholder='Touqeer Liaqat']").value;
        const email = document.querySelector("input[placeholder='Example@mail.com']").value;
        const message = document.querySelector("textarea[placeholder='The Subject']").value;

        try {
            const response = await fetch("/api/contact/submit", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                },
                body: JSON.stringify({ name, email, message }),
            });

            const result = await response.json();

            if (response.ok) {

                const popup = document.getElementById("successPopup");
                popup.style.display = "block";


                setTimeout(() => {
                    popup.style.display = "none";
                }, 2000);


                document.querySelector("form").reset();
            } else {
                alert(result.error || "An error occurred.");
            }
        } catch (error) {
            console.error("Error:", error);
            alert("An error occurred while submitting the message.");
        }
    });
    const hamburger = document.querySelector('.hamburger');
    const navLinks = document.querySelector('.nav-links');


    hamburger.addEventListener('click', () => {
        navLinks.classList.toggle('show');
    });

</script>
@endsection
