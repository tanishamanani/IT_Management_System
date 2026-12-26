<style>
/* ===============================
   HERO SECTION & CONTAINER
================================*/
.hero-cards {
    position: relative;
    height: 500px; /* Increased slightly for orbit space */
    perspective: 1400px;
    transform-style: preserve-3d;
}

/* ===============================
   THE CUBE (MAIN CARD)
================================*/
.main-card {
    position: absolute;
    top: 150px;
    left: 50%;
    transform: translateX(-50%) rotateX(10deg) rotateY(-10deg);
    width: 220px;
    height: 220px;
    border-radius: 35px;
    background: linear-gradient(135deg, #0ea5e9, #22d3ee);
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
    z-index: 10;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: white;
    border: 1px solid rgba(255, 255, 255, 0.3);
    backdrop-filter: blur(10px);
    overflow: hidden; /* For the shine effect */
}

/* Glass Shine Effect */
.main-card::before {
    content: "";
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: rgba(255, 255, 255, 0.1);
    transform: rotate(30deg);
    pointer-events: none;
    z-index: 2;
}

/* 3D Ghost Layer behind the cube */
.main-card::after {
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(14, 165, 164, 0.3);
    border-radius: 30px;
    transform: translateZ(-20px) scale(0.95);
    filter: blur(2px);
    z-index: -1;
}

.main-card .card-inner {
    position: relative;
    z-index: 3;
    text-align: center;
}

/* The Floor Shadow below the cube */
.main-card-shadow {
    position: absolute;
    top: 380px;
    left: 50%;
    transform: translateX(-50%);
    width: 180px;
    height: 40px;
    background: rgba(0, 0, 0, 0.15);
    border-radius: 50%;
    filter: blur(15px);
    z-index: 1;
}

/* ===============================
   FLOATING CARDS (EXPLODING)
================================*/

/* 1. HIDDEN STATE (Inside the cube) */
.float-card {
    position: absolute;
    top: 260px; 
    left: 50%;
    opacity: 0;
    transform: translate(-50%, -50%) scale(0) translateZ(-100px);
    z-index: 5; 
    transition: all 1.2s cubic-bezier(0.34, 1.56, 0.64, 1);
}

/* Card Visual Style */
.float-card .card-inner {
    background: #ffffff;
    padding: 12px 22px;
    border-radius: 16px;
    border: 1px solid #e2e8f0; 
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12), 
                0 10px 15px rgba(0, 0, 0, 0.05);
    text-align: center;
    font-weight: 600;
    color: #1e293b;
    white-space: nowrap;
}

/* Interactive Hover */
.float-card:hover .card-inner {
    transform: translateY(-5px);
    box-shadow: 0 30px 60px rgba(0, 0, 0, 0.18);
    border-color: #0ea5e9;
    transition: all 0.3s ease;
}

/* 2. EXPLODED STATE (Triggered by Scroll) */
.hero-section.started .float-card {
    opacity: 1;
}

/* Individual Orbit Positions */
.hero-section.started .finance  { top: 50px;  left: 30%; transform: translate(-50%, -50%) scale(1) translateZ(50px); }
.hero-section.started .hrms     { top: 80px;  left: 80%; transform: translate(-50%, -50%) scale(1) translateZ(50px); }
.hero-section.started .api      { top: 250px; left: 15%; transform: translate(-50%, -50%) scale(1) translateZ(50px); }
.hero-section.started .projects { top: 390px; left: 80%; transform: translate(-50%, -50%) scale(1) translateZ(50px); }
.hero-section.started .support  { top: 220px; left: 90%; transform: translate(-50%, -50%) scale(1) translateZ(50px); }

/* Staggered Entrance Delay */
.hero-section.started .finance  { transition-delay: 0.1s; }
.hero-section.started .hrms     { transition-delay: 0.2s; }
.hero-section.started .api      { transition-delay: 0.3s; }
.hero-section.started .projects { transition-delay: 0.4s; }
.hero-section.started .support  { transition-delay: 0.5s; }
</style>