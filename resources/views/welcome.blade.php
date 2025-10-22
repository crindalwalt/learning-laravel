<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel - Installation Successful!</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Nunito', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f7fafc;
            /* Light gray background */
            color: #2d3748;
            /* Dark text */
            line-height: 1.6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 30px 40px;
            background-color: #ffffff;
            /* White card background */
            border-radius: 12px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 5px 15px -5px rgba(0, 0, 0, 0.04);
            transition: all 0.3s ease-in-out;
        }

        .container:hover {
            box-shadow: 0 15px 35px -8px rgba(0, 0, 0, 0.15), 0 8px 20px -8px rgba(0, 0, 0, 0.06);
        }

        header {
            text-align: center;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 1px solid #edf2f7;
        }

        h1 {
            font-size: 3.2em;
            color: #e27d60;
            /* A warm, inviting color */
            margin-bottom: 10px;
            font-weight: 700;
        }

        .subtitle {
            font-size: 1.8em;
            color: #4a5568;
            margin-top: 0;
            margin-bottom: 25px;
        }

        .intro-text {
            font-size: 1.1em;
            color: #4a5568;
            max-width: 700px;
            margin: 15px auto;
        }

        h2 {
            font-size: 2.2em;
            color: #3182ce;
            /* A calming blue */
            margin-top: 50px;
            margin-bottom: 25px;
            text-align: center;
            border-bottom: 2px solid #ebf4ff;
            padding-bottom: 15px;
        }

        h3 {
            font-size: 1.6em;
            color: #2c5282;
            margin-top: 30px;
            margin-bottom: 15px;
            font-weight: 600;
        }

        section p {
            margin-bottom: 1em;
        }

        .step-grid,
        .community-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 30px;
        }

        .step-card,
        .community-card {
            background-color: #fcfdfe;
            border: 1px solid #ebf4ff;
            border-radius: 8px;
            padding: 25px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .step-card:hover,
        .community-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
        }

        .step-card ul,
        .community-card ul {
            list-style-type: none;
            padding: 0;
            margin-top: 15px;
        }

        .step-card ul li,
        .community-card ul li {
            margin-bottom: 10px;
            padding-left: 25px;
            position: relative;
        }

        .step-card ul li::before,
        .community-card ul li::before {
            content: '➡️';
            /* Unicode arrow */
            position: absolute;
            left: 0;
            color: #63b3ed;
            /* Light blue */
            font-size: 0.9em;
            top: 2px;
        }

        a {
            color: #3182ce;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s ease;
        }

        a:hover {
            color: #4299e1;
            text-decoration: underline;
        }

        code {
            background-color: #edf2f7;
            padding: 2px 6px;
            border-radius: 4px;
            font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, Courier, monospace;
            font-size: 0.9em;
            color: #c53030;
            /* Red for code */
        }

        pre {
            background-color: #2d3748;
            color: #cbd5e0;
            padding: 15px;
            border-radius: 8px;
            overflow-x: auto;
            font-size: 0.9em;
            margin-top: 15px;
            font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, Courier, monospace;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        footer {
            text-align: center;
            margin-top: 60px;
            padding-top: 30px;
            border-top: 1px solid #edf2f7;
            color: #718096;
        }

        footer strong {
            color: #4a5568;
            font-size: 1.1em;
        }

        /* Simple Fade-in Animation */
        .fade-in {
            opacity: 0;
            animation: fadeIn 1s ease-out forwards;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .delay-1 {
            animation-delay: 0.2s;
        }

        .delay-2 {
            animation-delay: 0.4s;
        }

        .delay-3 {
            animation-delay: 0.6s;
        }

        .delay-4 {
            animation-delay: 0.8s;
        }

        .delay-5 {
            animation-delay: 1.0s;
        }

        .delay-6 {
            animation-delay: 1.2s;
        }

        .delay-7 {
            animation-delay: 1.4s;
        }

        .delay-8 {
            animation-delay: 1.6s;
        }

        .delay-9 {
            animation-delay: 1.8s;
        }

        .delay-10 {
            animation-delay: 2.0s;
        }

        .delay-11 {
            animation-delay: 2.2s;
        }

        .delay-12 {
            animation-delay: 2.4s;
        }

        .delay-13 {
            animation-delay: 2.6s;
        }

        .delay-14 {
            animation-delay: 2.8s;
        }


        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .container {
                margin: 20px;
                padding: 20px 25px;
            }

            h1 {
                font-size: 2.5em;
            }

            .subtitle {
                font-size: 1.5em;
            }

            h2 {
                font-size: 1.8em;
            }

            h3 {
                font-size: 1.4em;
            }

            .step-grid,
            .community-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            h1 {
                font-size: 2em;
            }

            .subtitle {
                font-size: 1.2em;
            }

            .intro-text {
                font-size: 1em;
            }

            .container {
                padding: 15px 20px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <header>
            <h1 class="fade-in">🎉 Installation Successful! 🎉</h1>
            <p class="subtitle fade-in delay-1">Welcome to the Laravel Framework.</p>
            <p class="intro-text fade-in delay-2">
                Congratulations! You've taken your first step into a larger world of web development.
                Your new Laravel project is successfully installed and running.
            </p>
            <p class="intro-text fade-in delay-3">
                This page confirms that your local server is working and your environment is ready.
                It's time to build something amazing.
            </p>
        </header>

        <section class="what-next">
            <h2 class="fade-in delay-4">What's Next?</h2>
            <p class="fade-in delay-5">
                You're probably wondering, "Okay... now what?" Here are the three most common next steps to get you
                started.
            </p>

            <div class="step-grid">
                <div class="step-card fade-in delay-6">
                    <h3>1. Configure Your Environment</h3>
                    <p>Your project's "control panel" is the <code>.env</code> file, located in the root of your
                        project. This is where you'll set your application name, database credentials, mail settings,
                        and more.</p>
                    <ul>
                        <li><strong>Action:</strong> Open the <strong><code>.env</code></strong> file.</li>
                        <li><strong>Key Task:</strong> Find the <code>DB_DATABASE</code> line and set up your local
                            database connection.</li>
                        <li><strong>Learn More:</strong> <a href="https://laravel.com/docs/configuration"
                                target="_blank">Official Configuration Docs</a></li>
                    </ul>
                </div>

                <div class="step-card fade-in delay-7">
                    <h3>2. Understand the Flow: Route → Controller → View</h3>
                    <p>The basic building block of any Laravel application is the "Route." A route is a URL that, when
                        visited, does <em>something</em>. Usually, it calls a function in a <strong>Controller</strong>,
                        which then prepares data and loads a <strong>View</strong> (your HTML) to send back to the user.
                    </p>
                    <ul>
                        <li><strong>Action:</strong> Open <strong><code>routes/web.php</code></strong>.</li>
                        <li><strong>Key Task:</strong> Try creating a new route. Add this line:
                            <pre><code>Route::get('/hello', function () { return 'Hello, World!'; });</code></pre>
                        </li>
                        <li><strong>Try It:</strong> Save the file and visit <code>/hello</code> in your browser. You
                            just made your first custom route!</li>
                        <li><strong>Learn More:</strong> <a href="https://laravel.com/docs/routing"
                                target="_blank">Learn about Routing</a></li>
                    </ul>
                </div>

                <div class="step-card fade-in delay-8">
                    <h3>3. Meet Your Best Friend: Artisan</h3>
                    <p>Artisan is Laravel's built-in command-line interface (CLI). It's a powerful tool that helps you
                        scaffold your application, create new files, manage your database, and much more.</p>
                    <ul>
                        <li><strong>Action:</strong> Open your terminal in the project's root directory.</li>
                        <li><strong>Key Task:</strong> Run <code>php artisan list</code> to see all available commands.
                        </li>
                        <li><strong>Common Command:</strong> Try running <code>php artisan make:controller
                                MyFirstController</code> to automatically create a new controller file.</li>
                        <li><strong>Learn More:</strong> <a href="https://laravel.com/docs/artisan"
                                target="_blank">Introduction to Artisan</a></li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="community">
            <h2 class="fade-in delay-9">Don't Learn Alone</h2>
            <p class="fade-in delay-10">
                The Laravel community is one of the most active and helpful in the world. You're never stuck for long.
            </p>

            <div class="community-grid">
                <div class="community-card fade-in delay-11">
                    <h3>Laracasts 🎓</h3>
                    <p>The number one resource for learning Laravel. Think of it as "Netflix for developers." Jeffrey
                        Way provides some of the best-produced and most practical video tutorials available.</p>
                    <p><a href="https://laracasts.com" target="_blank">Start watching at Laracasts.com</a></p>
                </div>

                <div class="community-card fade-in delay-12">
                    <h3>Official Documentation 📚</h3>
                    <p>The Laravel documentation is famously clear, comprehensive, and easy to read. Make it your first
                        stop when you have a question.</p>
                    <p><a href="https://laravel.com/docs" target="_blank">Read the Docs</a></p>
                </div>

                <div class="community-card fade-in delay-13">
                    <h3>Community Forums & Discord 💬</h3>
                    <p>Have a specific question? Ask the community on the <a href="https://laracasts.com/discuss"
                            target="_blank">Laracasts Forum</a> or join the official <a
                            href="https://discord.gg/laravel" target="_blank">Laravel Discord server</a>.</p>
                </div>
            </div>
        </section>

        <footer class="fade-in delay-14">
            <p>
                <small>You are running Laravel version 9.x (PHP version 8.x)</small><br>
                <strong>Happy coding!</strong>
            </p>
        </footer>
    </div>
</body>

</html>
