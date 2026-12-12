<x-app-layout>
    <!-- Google Fonts: Playfair Display and Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        .about-page {
            font-family: 'Poppins', sans-serif;
            color: #244C3B;
        }

        .page-header {
            margin-bottom: 30px;
        }

        .page-header h1 {
            font-family: 'Playfair Display', serif;
            color: #244C3B;
            font-size: 32px;
            font-weight: 700;
            line-height: 1.4;
            margin-bottom: 10px;
        }

        .page-header p {
            font-family: 'Poppins', sans-serif;
            color: #68736c;
            font-size: 14px;
            line-height: 1.8;
        }

        .gold-line {
            width: 65px;
            height: 4px;
            background: #F7C447;
            border-radius: 10px;
            margin: 16px 0 20px;
        }

        .about-card {
            max-width: 900px;
            background: #ffffff;
            padding: 34px 32px;
            border-radius: 16px;
            border: 1px solid #eee7d5;
            box-shadow: 0 5px 16px rgba(36, 76, 59, 0.06);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .about-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 24px rgba(36, 76, 59, 0.10);
        }

        .about-card h2 {
            font-family: 'Playfair Display', serif;
            color: #244C3B;
            font-size: 25px;
            font-weight: 700;
            line-height: 1.5;
            margin: 0 0 20px;
        }

        .about-card p {
            font-family: 'Poppins', sans-serif;
            color: #5b625d;
            font-size: 14px;
            line-height: 2;
            margin: 0 0 16px;
        }

        .brand-gold {
            color: #F7C447;
            font-weight: 700;
        }

        .brand-green {
            color: #244C3B;
            font-weight: 700;
        }

        .about-highlight {
            margin-top: 26px;
            padding: 22px 24px;
            background: #fffaf0;
            border-left: 4px solid #F7C447;
            border-radius: 8px;
        }

        .about-highlight h3 {
            font-family: 'Playfair Display', serif;
            color: #244C3B;
            font-size: 19px;
            font-weight: 700;
            margin: 0 0 10px;
        }

        .about-highlight p {
            margin: 0;
        }

        @media (max-width: 600px) {
            .page-header h1 {
                font-size: 27px;
            }

            .about-card {
                padding: 25px 22px;
            }

            .about-card h2 {
                font-size: 22px;
            }

            .about-card p {
                font-size: 13px;
                line-height: 1.9;
            }

            .about-highlight {
                padding: 18px;
            }
        }
    </style>

    <div class="about-page">

        <!-- Page Header -->
        <div class="page-header">
            <h1>
                About <span class="brand-gold">Denta</span><span class="brand-green">Care</span>
            </h1>

            <div class="gold-line"></div>

            <p>
                Learn more about DentaCare and how our dental appointment
                system makes managing dental care easier and more convenient.
            </p>
        </div>

        <!-- About Us Card -->
        <div class="about-card">
            <h2>Who We Are</h2>

            <p>
                <span class="brand-gold">Denta</span><span class="brand-green">Care</span>
                is a dental appointment system designed to make accessing
                dental services easier and more convenient for patients.
            </p>

            <p>
                Through our system, patients can explore available dental
                services, learn more about our dentists, and manage their
                appointments online.
            </p>

            <p>
                We aim to provide a simple and organized way for patients
                to manage their dental appointments while helping make the
                process more convenient.
            </p>

            <!-- Our Goal -->
            <div class="about-highlight">
                <h3>Our Goal</h3>

                <p>
                    Our goal is to make dental appointment management easier
                    by providing patients with a convenient way to access
                    dental service information and keep track of their care.
                </p>
            </div>

            <!-- Contact Information -->
            <div class="about-highlight">
                <h3>Contact Information</h3>

                <p>
                    Have any questions or need to book an appointment? Reach out to us through our clinic hotline:
                    <br><br>
                    <strong>📱 Mobile:</strong> <span class="brand-green">+63 676 767 6767</span>
                    <br>
                    <strong>☎️ Landline:</strong> <span class="brand-green">(02) 1234-6767</span>
                    <br>
                    <strong>📧 Email:</strong> <span class="brand-green">support@dentacare.com</span>
                     <br>
                    <strong>📍 Location:</strong> <span class="brand-green">Ground Floor, Reyes Building, 67 M. Naval Street, Brgy. San Jose, Navotas City, Metro Manila 1485</span>
                </p>
            </div>
        </div>

    </div>
</x-app-layout>