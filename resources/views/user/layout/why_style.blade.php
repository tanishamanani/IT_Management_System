<style>
/* Section Container */
.why-section {
    background: white;
    position: relative;
    z-index: 1;
    overflow: hidden; /* Prevents scrollbars during fly-in */
}

/* 1. Combined Why Card Styles (Fixed Redundancy) */
.why-card {
    background: rgba(255,255,255,0.18);
    backdrop-filter: blur(20px) saturate(160%);
    -webkit-backdrop-filter: blur(20px) saturate(160%);
    border-radius: 22px;
    padding: 30px 20px;
    text-align: center;
    border: 1px solid rgba(255,255,255,0.35);
    box-shadow: 0 20px 60px rgba(0,0,0,0.1), 
                inset 0 0 0 1px rgba(255,255,255,0.2);
    height: 100%;
    
    /* Initial Animation State */
    opacity: 0;
    transform: translateY(50px);
    
    /* Unified transition for entrance and hover */
    transition: transform 0.7s cubic-bezier(0.2, 1, 0.3, 1), 
                opacity 0.7s ease, 
                box-shadow 0.35s ease;
}

/* Icon Animation */
.why-card i {
    display: inline-block;
    transition: transform 0.35s ease, color 0.35s ease;
}

/* 2. Text Fly-in States */
.section-title, 
.why-section p {
    opacity: 0;
    transform: translateY(30px);
    transition: transform 0.8s cubic-bezier(0.2, 1, 0.3, 1), 
                opacity 0.8s ease;
}

/* 3. The Active Class (Added via JS on scroll) */
.animate-in {
    opacity: 1 !important;
    transform: translateY(0) !important;
}

/* 4. Hover State (Only works after animation is done) */
.why-card.animate-in:hover {
    transform: translateY(-10px) !important;
    box-shadow: 0 35px 80px rgba(0,0,0,0.18);
}

.why-card:hover i {
    transform: scale(1.2);
}

/* 5. Staggered Delays (Choreographed Entrance) */
.section-title.animate-in { transition-delay: 0.1s; }
.why-section p.animate-in { transition-delay: 0.2s; }

/* Delaying each card based on its position in the Bootstrap grid */
.row.g-4 > div:nth-child(1) .why-card { transition-delay: 0.3s; }
.row.g-4 > div:nth-child(2) .why-card { transition-delay: 0.4s; }
.row.g-4 > div:nth-child(3) .why-card { transition-delay: 0.5s; }
.row.g-4 > div:nth-child(4) .why-card { transition-delay: 0.6s; }
.row.g-4 > div:nth-child(5) .why-card { transition-delay: 0.7s; }
.row.g-4 > div:nth-child(6) .why-card { transition-delay: 0.8s; }
</style>