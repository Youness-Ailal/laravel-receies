<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <title>{{ env("APP_NAME") }}</title>
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link
            href="https://fonts.googleapis.com/css2?family=Josefin+Sans:ital,wght@0,100..700;1,100..700&display=swap"
            rel="stylesheet"
        />

        @vite("resources/css/app.css")
    </head>

    <body class="flex flex-col gap-2">
        <nav
            class="flex p-4 items-center border-b max-w-6xl justify-between mx-auto w-full border-neutral-200"
        >
            <a href="/" class="nav-link">🥝 Healthy Recipes</a>
            <div class="flex items-center gap-5">
                <a href="/" class="text-teal-900 font-medium">Our Recipes</a>
                <a href="/" class="text-teal-900 font-medium">About</a>
            </div>
            @auth()
                <a
                    class="bg-teal-600 text-white p-2 hover:bg-teal-700 px-5 cursor-pointer"
                >
                    Add Recipe
                </a>
            @endauth

            @guest
                <div class="flex items-center gap-5">
                    <a
                        href="{{ route("login") }}"
                        class="text-teal-900 font-medium"
                    >
                        Login
                    </a>
                    <a
                        href="{{ route("register") }}"
                        class="font-medium bg-teal-600 text-white p-2 hover:bg-teal-700 px-5"
                    >
                        Register
                    </a>
                </div>
            @endguest
        </nav>

        <main class="py-8 w-full max-w-6xl mx-auto flex p-2 flex-col flex-1">
            @yield("content")
        </main>
    </body>
</html>
