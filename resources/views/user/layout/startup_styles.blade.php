<style>
/* ============================================================
   1. GLOBAL HERO SETUP
   ============================================================ */
.techsys-hero {
    position: relative;
    background: #ffffff;
    /* Important: overflow-x hidden prevents scrollbars during "Fly-In" */
    overflow-x: hidden; 
    min-height: 100vh;
    width: 100%;
    display: flex;
    align-items: center;
}

/* Visibility Safeguard: Prevents elements from "flashing" before JS animates them */
.fly-left, .fly-right {
    visibility: hidden; 
}

/* ============================================================
   2. BACKGROUND AMBIANCE (The "Half-Moon" Glow)
   ============================================================ */
.bg-visuals {
    position: absolute;
    inset: 0;
    z-index: 1;
    pointer-events: none;
}

/* The Half-Moon Glow effect from the top */
.blob {
    position: absolute;
    border-radius: 50%;
    filter: blur(100px);
    opacity: 0.25;
}

.blob-1 {
    width: 600px;
    height: 400px;
    background: radial-gradient(circle, #06b6d4 0%, transparent 70%);
    top: -150px;
    right: 10%;
}

.blob-2 {
    width: 400px;
    height: 400px;
    background: radial-gradient(circle, #6366f1 0%, transparent 70%);
    bottom: -100px;
    left: 5%;
}

/* ============================================================
   3. TYPOGRAPHY & TEXT
   ============================================================ */
.text-dark-slate {
    color: #0f172a;
}

.text-secondary-slate {
    color: #475569;
}

.display-3 {
    letter-spacing: -2px;
    line-height: 1.1;
}

.display-3 span {
    color: #06b6d4;
    position: relative;
}

.badge-modern {
    display: inline-flex;
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
    padding: 8px 18px;
    border-radius: 100px;
    font-weight: 700;
    color: #64748b;
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* ============================================================
   4. EXPANDING CARDS (Right Side)
   ============================================================ */
.expanding-card {
    display: flex;
    align-items: center;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    padding: 12px;
    border-radius: 20px;
    cursor: pointer;
    overflow: hidden;
    /* Start Collapsed */
    width: 72px; 
    height: 72px;
    transition: width 0.6s cubic-bezier(0.16, 1, 0.3, 1), 
                border-color 0.3s ease, 
                box-shadow 0.3s ease;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
}

.expanding-card:hover {
    /* Expand on Hover */
    width: 280px; 
    border-color: #06b6d4;
    box-shadow: 0 15px 30px rgba(6, 182, 212, 0.12);
}

/* Icon Box Style */
.icon-box {
    min-width: 48px;
    height: 48px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.4rem;
    flex-shrink: 0;
    transition: transform 0.3s ease;
}

.expanding-card:hover .icon-box {
    transform: scale(1.1);
}

.cyan { background: rgba(6, 182, 212, 0.1); color: #06b6d4; }
.teal { background: rgba(20, 184, 166, 0.1); color: #14b8a6; }
.indigo { background: rgba(99, 102, 241, 0.1); color: #6366f1; }

/* Text within Expanded Card */
.card-content {
    margin-left: 18px;
    white-space: nowrap;
    opacity: 0;
    transform: translateX(-10px);
    transition: opacity 0.3s ease 0.1s, transform 0.3s ease 0.1s;
}

.expanding-card:hover .card-content {
    opacity: 1;
    transform: translateX(0);
}

.card-content strong {
    display: block;
    color: #0f172a;
    font-size: 1.1rem;
    line-height: 1.2;
}

.card-content span {
    font-size: 0.85rem;
    color: #64748b;
}

/* ============================================================
   5. BUTTONS
   ============================================================ */
.btn-primary-custom {
    background: #0f172a;
    color: #ffffff !important;
    padding: 16px 36px;
    border-radius: 14px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    display: inline-block;
}

.btn-primary-custom:hover {
    background: #06b6d4;
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(6, 182, 212, 0.2);
}

.btn-secondary-custom {
    color: #475569;
    padding: 16px 24px;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s ease;
    display: inline-block;
}

.btn-secondary-custom:hover {
    color: #06b6d4;
}

/* ============================================================
   6. RESPONSIVENESS
   ============================================================ */
@media (max-width: 991px) {
    .techsys-hero {
        text-align: center;
        padding-top: 100px;
    }
    
    .col-lg-4 {
        margin-top: 50px;
        align-items: center !important; /* Center cards on mobile */
    }

    .expanding-card {
        width: 280px; /* Stay expanded on small screens for UX */
    }

    .card-content {
        opacity: 1;
        transform: translateX(0);
    }
}
</style>