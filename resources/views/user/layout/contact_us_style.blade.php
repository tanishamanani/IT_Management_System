<style>
    #contact {
        background: #f8fafc !important; /* Clean slate background */
        padding: 100px 0;
        font-family: 'Inter', sans-serif;
    }

    /* Section Header Animation */
    .contact-header {
        transform: translateY(-30px);
        opacity: 0;
        transition: all 0.8s ease;
    }

    /* Premium Sidebar Info Box */
    .contact-info-box {
        background: #0f172a !important; /* Deep Navy */
        color: white !important;
        border: none !important;
        border-radius: 24px !important;
        padding: 40px !important;
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.15) !important;
        transform: translateX(-50px);
        opacity: 0;
    }

    .contact-info-box i {
        color: #38bdf8 !important; /* Cyan icons */
        background: rgba(56, 189, 248, 0.1);
        padding: 12px;
        border-radius: 12px;
    }

    /* Glassmorphism Form Card */
    .contact-form-card {
        background: #ffffff !important;
        border-radius: 24px !important;
        padding: 40px !important;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05) !important;
        border: 1px solid rgba(56, 189, 248, 0.1) !important;
        transform: translateX(50px);
        opacity: 0;
    }

    .form-label {
        font-weight: 700;
        color: #1e293b;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .form-control {
        border: 2px solid #f1f5f9 !important;
        border-radius: 14px !important;
        padding: 14px !important;
        transition: all 0.3s ease !important;
    }

    .form-control:focus {
        border-color: #38bdf8 !important;
        box-shadow: 0 0 0 4px rgba(56, 189, 248, 0.1) !important;
    }

    /* Button Style */
    .btn-tech-accent {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%) !important;
        color: #fff !important;
        font-weight: 700;
        border-radius: 14px;
        padding: 16px 30px;
        border: none;
        transition: all 0.4s;
    }

    .btn-tech-accent:hover {
        background: #38bdf8 !important;
        transform: translateY(-4px);
        box-shadow: 0 15px 30px rgba(56, 189, 248, 0.3);
    }

    /* --- Animation Trigger Classes --- */
    .animate-in {
        opacity: 1 !important;
        transform: translate(0) !important;
        transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1);
    }

    /* Map Animation */
    .contact-map {
        opacity: 0;
        transform: translateY(40px);
    }
</style>