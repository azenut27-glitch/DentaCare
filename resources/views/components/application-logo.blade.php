
<!-- DENTACARE BRAND LOGO -->
<a href="{{ route('dashboard') }}" class="brand-logo" aria-label="DentaCare home">

    <!-- Tooth Logo Icon -->
    <div class="brand-icon">
        <svg
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 48 48"
            width="36"
            height="36"
            fill="none"
            stroke="currentColor"
            stroke-width="2.3"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
        >
            <!-- Same Tooth Outline from Previous Code -->
            <path d="M24 7
                     C18 3 10 7 10 15
                     C10 22 14 29 16 35
                     C17 39 20 42 22 38
                     L24 31
                     L26 38
                     C28 42 31 39 32 35
                     C34 29 38 22 38 15
                     C38 7 30 3 24 7 Z"/>

            <!-- Tooth Details -->
            <path d="M17 14
                     C19 11 22 12 24 14
                     C26 12 29 11 31 14"/>

            <!-- Gold Sparkle on Upper Right -->
            <path d="M36 5 V11"/>
            <path d="M33 8 H39"/>
        </svg>
    </div>

    <!-- Brand Name -->
    <span class="brand-title">
        Denta<span class="brand-care">Care</span>
    </span>

    <!-- Brand Subtitle -->
    <span class="brand-subtitle">Dental Clinic</span>

</a>


<style>
    /* =====================================
       DENTACARE BRAND LOGO
    ===================================== */

    .brand-logo {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 7px;
        width: 100%;
        margin-bottom: 36px;
        text-align: center;
        text-decoration: none;
        flex-shrink: 0;
    }

    /* Tooth Icon Background with Gold Border */
    .brand-icon {
        width: 55px;
        height: 55px;
        min-width: 55px;
        display: flex;
        justify-content: center;
        align-items: center;
        box-sizing: border-box;

        background: #FFF9E9;
        border: 1.5px solid #F7C447;
        border-radius: 18px;

        color: #F7C447;
        flex-shrink: 0;

        box-shadow: 0 5px 14px rgba(36, 76, 59, 0.14);

        transition:
            transform 0.25s ease,
            box-shadow 0.25s ease;
    }

    /* Tooth SVG Styling */
    .brand-icon svg {
        display: block;
        width: 36px;
        height: 36px;
        min-width: 36px;
        flex-shrink: 0;

        fill: none;
        stroke: #F7C447;
        stroke-width: 2.3;
        stroke-linecap: round;
        stroke-linejoin: round;

        overflow: visible;
    }

    /* Hover Animation */
    .brand-logo:hover .brand-icon {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(247, 196, 71, 0.25);
    }

    /* DentaCare Brand Name */
    .brand-title {
        display: inline-block;
        color: #D9A51D;
        font-family: 'Playfair Display', Georgia, "Times New Roman", serif;
        font-size: 22px;
        font-weight: 700;
        letter-spacing: -0.5px;
        line-height: 1.2;
        white-space: nowrap;
    }

    /* Care Text */
    .brand-title .brand-care {
        color: #244F40;
    }

    /* Subtitle */
    .brand-subtitle {
        display: block;
        margin-top: -2px;
        color: #8290A4;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 1.8px;
        line-height: 1.5;
        text-transform: uppercase;
    }

    /* Keyboard Accessibility */
    .brand-logo:focus-visible {
        outline: 2px solid #F7C447;
        outline-offset: 5px;
        border-radius: 8px;
    }

    /* Smaller Screens */
    @media (max-width: 480px) {
        .brand-icon {
            width: 50px;
            height: 50px;
            min-width: 50px;
            border-radius: 16px;
        }

        .brand-icon svg {
            width: 33px;
            height: 33px;
            min-width: 33px;
        }

        .brand-title {
            font-size: 20px;
        }

        .brand-subtitle {
            font-size: 8px;
            letter-spacing: 1.5px;
        }
    }
</style>