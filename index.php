<?php
// PHP logic (same as before)
$site_title = "FlowGuard - Water Conservation & Agriculture";
$page_title = "Home";

$article_info = [
    "Drip Irrigation Techniques",
    "Rainwater Harvesting Best Practices",
    "Soil Moisture Sensors Explained",
    "Sustainable Farming in Arid Regions"
];

$related_links = [
    "Government Schemes",
    "Agricultural News",
    "Expert Contact",
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title . " | " . $site_title; ?></title>

    <style>
        /*
         * File: style.css (Integrated)
         * Theme: FlowGuard - Water Conservation & Agriculture (Greenish Theme with Background Image)
         */

        /* =========================================================
           1. Global Resets & Typography
           ========================================================= */

        :root {
            --color-primary: #388e3c;
            /* Dark Green for primary actions/nav */
            --color-secondary: #66bb6a;
            /* Lighter Green for accents/hover */
            --color-tertiary: #1b5e20;
            /* Even darker green for deep accents */
            --color-background-light: #f9fdf9;
            /* Very light green-tinted background */
            --color-text-dark: #212121;
            /* Darker text for readability */
            --color-text-light: #fefefe;
            --color-border: #c8e6c9;
            /* Light green border */
            --font-family-main: 'Lato', 'Helvetica Neue', Arial, sans-serif;
            /* A more modern font */
            --max-width: 1200px;
        }

        @import url('https://fonts.googleapis.com/css2?family=Lato:wght@400;700&display=swap');
        /* Google Font */

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: var(--font-family-main);
            line-height: 1.6;
            color: var(--color-text-dark);
            background-color: var(--color-background-light);

            /* Background Image */
            background-image: url('tempalates/Background.png');
            /* <-- fixed spelling */
            background-size: cover;
            background-attachment: fixed;
            /* Keeps image fixed during scroll */
            background-position: center center;
            position: relative;
            /* Needed for overlay */
        }


        /* Overlay for readability */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(249, 253, 249, 0.85);
            /* Semi-transparent light green */
            z-index: -1;
            /* Puts it behind content but above background image */
        }


        .container {
            width: 90%;
            max-width: var(--max-width);
            margin: 0 auto;
        }

        a {
            color: var(--color-primary);
            text-decoration: none;
            transition: color 0.3s ease-in-out, transform 0.2s ease-in-out;
            /* Added transform for interaction */
        }

        a:hover {
            color: var(--color-tertiary);
            /* Darker green on hover */
            transform: translateY(-2px);
            /* Subtle lift effect */
        }

        h1,
        h2,
        h3 {
            margin-bottom: 0.8em;
            color: var(--color-tertiary);
            /* Darker green for headings */
        }

        /* Interactive buttons */
        .button,
        .button-more {
            display: inline-block;
            background-color: var(--color-secondary);
            color: var(--color-text-light);
            padding: 10px 20px;
            border-radius: 5px;
            text-align: center;
            font-weight: bold;
            transition: background-color 0.3s ease-in-out, transform 0.2s ease-in-out;
            border: none;
            cursor: pointer;
        }

        .button:hover,
        .button-more:hover {
            background-color: var(--color-primary);
            /* Darker green on hover */
            transform: translateY(-2px);
        }

        /* =========================================================
           2. Header & Navigation
           ========================================================= */

        /* Top Header Bar (Admin Login / Login-Register) */
        .top-bar {
            background-color: var(--color-tertiary);
            /* Deep green bar */
            padding: 10px 0;
            font-size: 0.9em;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            /* Subtle shadow */
        }

        .top-bar-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .site-logo h1 {
            color: var(--color-text-light);
            margin: 0;
            font-size: 1.8em;
            letter-spacing: 1px;
        }

        .auth-links a {
            color: #c8e6c9;
            /* Light green for these links */
            margin-left: 15px;
            font-weight: 500;
        }

        .auth-links a:hover {
            color: var(--color-background-light);
            /* Even lighter on hover */
            transform: scale(1.05);
            /* Slight zoom effect */
        }


        /* Main Navigation Bar (HOME, ABOUT, ARTICLES, CONTACT) */
        .main-nav {
            background-color: var(--color-primary);
            /* Darker green for main nav */
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.15);
            position: sticky;
            /* Makes navigation stick to top */
            top: 0;
            z-index: 1000;
            /* Ensures it stays on top */
        }

        .nav-content {
            display: flex;
            justify-content: flex-start;
        }

        .main-nav a {
            color: var(--color-text-light);
            padding: 15px 20px;
            display: block;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: background-color 0.3s ease-in-out, color 0.3s ease-in-out;
        }

        .main-nav a:hover,
        .main-nav a.active {
            background-color: var(--color-tertiary);
            /* Even darker green on hover/active */
            color: #fff;
        }


        /* =========================================================
           3. Main Content Layout (Grid/Flex)
           ========================================================= */

        .page-content {
            display: flex;
            padding: 40px 0;
            /* More padding */
            gap: 40px;
            /* More space between columns */
        }

        .main-column {
            flex: 3;
            min-width: 0;
        }

        .sidebar {
            flex: 1;
            padding: 20px;
            background-color: #fff;
            /* White background for sidebar */
            border-radius: 8px;
            /* Rounded corners */
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
            /* More prominent shadow */
            border: 1px solid var(--color-border);
            max-height: calc(100vh - 100px);
            overflow-y: auto;
            position: sticky;
            top: 20px;
            align-self: flex-start;
            /* Aligns sidebar to the top */
        }

        /* =========================================================
           4. Content Sections
           ========================================================= */

        .info-row {
            display: flex;
            gap: 30px;
            margin-bottom: 30px;
            /* More margin */
            padding-bottom: 30px;
            border-bottom: 1px solid var(--color-border);
        }

        .info-box,
        .related-links-box {
            flex: 1;
            padding: 20px;
            background-color: #fff;
            border: 1px solid var(--color-border);
            border-radius: 8px;
            /* Rounded corners */
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            /* Subtle shadow */
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
            /* Hover effects */
        }

        .info-box:hover,
        .related-links-box:hover {
            transform: translateY(-5px);
            /* Lift effect */
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            /* Stronger shadow */
        }

        .info-box ul,
        .related-links-box ul {
            list-style: none;
            padding-left: 0;
        }

        .info-box li,
        .related-links-box li {
            padding: 8px 0;
            /* More padding */
            border-bottom: 1px dashed #e0e0e0;
        }

        .info-box li:last-child,
        .related-links-box li:last-child {
            border-bottom: none;
        }

        .about-section {
            padding: 30px;
            background-color: var(--color-background-light);
            /* Light green background */
            border-radius: 8px;
            margin-bottom: 40px;
            border: 1px solid var(--color-border);
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .articles-section {
            padding: 20px 0;
        }

        .article-list article {
            border: 1px solid var(--color-border);
            padding: 20px;
            margin-bottom: 20px;
            background-color: #fff;
            border-left: 8px solid var(--color-secondary);
            /* Green accent */
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
        }

        .article-list article:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        }

        .article-list article h3 a {
            font-size: 1.3em;
            color: var(--color-primary);
        }

        .article-list article p {
            font-size: 0.95em;
            color: #555;
        }

        /* Sidebar Styling */
        .sidebar-content {
            padding: 10px;
        }

        .sidebar h3 {
            border-bottom: 2px solid var(--color-primary);
            padding-bottom: 8px;
            margin-top: 15px;
            font-size: 1.2em;
        }

        .sidebar h3:first-of-type {
            margin-top: 0;
            /* No top margin for the first heading */
        }

        .sidebar form {
            margin-bottom: 20px;
        }

        .sidebar input[type="text"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 10px;
            border: 1px solid var(--color-border);
            border-radius: 5px;
            font-size: 1em;
            transition: border-color 0.3s;
        }

        .sidebar input[type="text"]:focus {
            border-color: var(--color-primary);
            outline: none;
            box-shadow: 0 0 5px rgba(56, 142, 60, 0.3);
        }

        .sidebar button[type="submit"] {
            width: 100%;
            background-color: var(--color-primary);
            color: var(--color-text-light);
            border: none;
            padding: 12px;
            cursor: pointer;
            border-radius: 5px;
            font-size: 1em;
            font-weight: bold;
            transition: background-color 0.3s, transform 0.2s;
        }

        .sidebar button[type="submit"]:hover {
            background-color: var(--color-tertiary);
            transform: translateY(-2px);
        }

        .news-ticker {
            margin-top: 20px;
            padding: 15px;
            background-color: var(--color-background-light);
            border: 1px solid var(--color-border);
            border-radius: 8px;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.05);
            /* Inner shadow */
        }

        .news-ticker p {
            font-size: 0.95em;
            padding: 8px 0;
            border-bottom: 1px dotted #e0e0e0;
            cursor: pointer;
            /* Indicates it's interactive */
            transition: color 0.2s, background-color 0.2s;
        }

        .news-ticker p:last-child {
            border-bottom: none;
        }

        .news-ticker p:hover {
            color: var(--color-primary);
            background-color: #f0fdf0;
        }


        /* =========================================================
           5. Footer
           ========================================================= */

        .footer-section {
            background-color: var(--color-tertiary);
            /* Deep green footer */
            color: #c8e6c9;
            /* Light green text */
            padding: 30px 0;
            text-align: center;
            margin-top: 50px;
            /* More space from content */
            box-shadow: 0 -2px 5px rgba(0, 0, 0, 0.1);
        }

        .footer-content a {
            color: #a5d6a7;
            /* Lighter green for footer links */
        }

        .footer-content a:hover {
            color: var(--color-background-light);
        }

        .footer-content p {
            margin: 8px 0;
            font-size: 0.9em;
        }

        /* =========================================================
           6. Responsiveness
           ========================================================= */

        @media (max-width: 768px) {
            .top-bar-content {
                flex-direction: column;
                text-align: center;
            }

            .auth-links {
                margin-top: 10px;
            }

            .page-content {
                flex-direction: column;
                /* Stacks main column and sidebar */
            }

            .info-row {
                flex-direction: column;
            }

            .sidebar {
                border-left: none;
                border-top: 1px solid var(--color-border);
                position: static;
                max-height: none;
                overflow-y: visible;
            }

            .main-nav a {
                padding: 12px 15px;
                /* Adjust padding for smaller screens */
                font-size: 0.9em;
            }

            .nav-content {
                flex-wrap: wrap;
                /* Allows nav items to wrap */
                justify-content: center;
            }
        }
    </style>
</head>

<body>

    <header class="top-bar">
        <div class="container top-bar-content">
            <div class="site-logo">
                <h1>FlowGuard</h1>
            </div>
            <nav class="auth-links">
                <a href="admin_login.php">Admin Login</a>    |
                <a href="farmer_login.php">Login/Register</a>
            </nav>
        </div>
    </header>

    <nav class="main-nav">
        <div class="container nav-content">
            <a href="index.php" class="active">HOME</a>
            <a href="about.php">ABOUT</a>
            <a href="articles.php">ARTICLES</a>
            <a href="contact.php">CONTACT</a>
        </div>
    </nav>

    <main class="container page-content">
        <div class="main-column">

            <section class="info-row">
                <div class="info-box">
                    <h2>Info of - Agri / Water-use, etc.</h2>
                    <ul>
                        <?php foreach ($article_info as $item): ?>
                            <li><a href="#"><?php echo htmlspecialchars($item); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="related-links-box">
                    <h3>Related Links</h3>
                    <ul>
                        <?php foreach ($related_links as $link): ?>
                            <li><a href="#"><?php echo htmlspecialchars($link); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </section>

            <section class="about-section">
                <h2>Info about FlowGuard</h2>
                <p>FlowGuard is dedicated to promoting sustainable water management in agriculture. Our mission is to
                    provide farmers and enthusiasts with the latest research, practical techniques, and news on
                    efficient water use, from advanced **drip irrigation** systems to community-based **water
                    harvesting** projects. Water is life—let's use it wisely.</p>
                <a href="about.php" class="button-more">Learn More About Us</a>
            </section>

            <hr style="border-color: var(--color-border); margin: 40px 0;">

            <section class="articles-section">
                <h2>ARTICLES</h2>
                <div class="article-list">
                    <article>
                        <h3><a href="#">The Future of Smart Irrigation</a></h3>
                        <p>Discover how IoT and AI are revolutionizing water efficiency in farming and reducing water
                            usage by up to 30% through precise control and real-time data analysis.</p>
                    </article>
                    <article>
                        <h3><a href="#">Conservation Success Stories</a></h3>
                        <p>Profiles of farmers who have dramatically reduced their water footprint by adopting rainwater
                            collection, efficient storage solutions, and water-wise crop selection.</p>
                    </article>
                    <article>
                        <h3><a href="#">Understanding Soil Health for Water Retention</a></h3>
                        <p>A deep dive into how organic matter, cover cropping, and no-till practices improve a soil's
                            capacity to hold water, significantly reducing irrigation needs and enhancing plant
                            resilience.</p>
                    </article>
                </div>
                <a href="articles.php" class="button-more">View All Articles &raquo;</a>
            </section>

        </div>

        <aside class="sidebar">
            <div class="sidebar-content">
                <h3>Quick Search</h3>
                <form action="search.php" method="GET">
                    <input type="text" name="query" placeholder="Search articles..." aria-label="Search articles">
                    <button type="submit" class="button">Search</button>
                </form>

                <h3>Trending News (Scrollable)</h3>
                <div class="news-ticker">
                    <p>New government subsidy announced for **micro-irrigation** systems across various states. <a
                            href="#">Read more</a></p>
                    <p>Expert warns of looming **water scarcity** challenge this season, urging proactive measures. <a
                            href="#">Details</a></p>
                    <p>Success Story: A village achieves 100% **water self-sufficiency** through integrated harvesting.
                        <a href="#">See how</a>
                    </p>
                    <p>Seminar on low-cost **hydroponics** this Saturday. Learn innovative farming techniques. <a
                            href="#">Register now</a></p>
                    <p>New study links efficient water use to higher crop yields and improved soil fertility. <a
                            href="#">Explore findings</a></p>
                    <p>Community project to rejuvenate local **water bodies** launched with public support. <a
                            href="#">Get involved</a></p>
                    <p>Technological advancements in **weather forecasting** aid farmers in better planning. <a
                            href="#">Learn more</a></p>
                </div>
            </div>
        </aside>
    </main>

    <footer class="footer-section">
        <div class="container footer-content">
            <p>&copy; <?php echo date("Y"); ?> FlowGuard. All rights reserved. | <a href="privacy.php">Privacy
                    Policy</a> | <a href="sitemap.php">Sitemap</a></p>
            <p>Promoting Sustainable Water Use in Agriculture</p>
        </div>
    </footer>

</body>

</html>