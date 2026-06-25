<!doctype html>
<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: pages/dashboard.php");
    exit;
}
?>
<html lang="en"><head><script src="/_sdk/telemetry_sdk.js"></script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Vitamin Logo</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;700;900&amp;display=swap" rel="stylesheet">
  <style>
    body { font-family: 'DM Sans', sans-serif; }
    .pulse-glow {
      animation: glow 3s ease-in-out infinite;
    }
    @keyframes glow {
      0%, 100% { filter: drop-shadow(0 0 8px rgba(34,197,94,0.3)); }
      50% { filter: drop-shadow(0 0 20px rgba(34,197,94,0.6)); }
    }
    .orbit-container {
      position: relative;
      width: 340px;
      height: 340px;
    }
    .orbit-item {
      position: absolute;
      width: 60px;
      height: 60px;
      left: 50%;
      top: 50%;
    }
    .logo-circle {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      width: 160px;
      height: 160px;
      border-radius: 50%;
      background: #166534;
      display: flex;
      align-items: center;
      justify-content: center;
      border: 4px solid #22c55e;
    }
  </style>
  <script src="https://cdn.jsdelivr.net/npm/lucide@0.263.0/dist/umd/lucide.min.js" type="text/javascript"></script>
  <script src="/_sdk/data_sdk.js" type="text/javascript"></script>
  <script src="/_sdk/resizing_sdk.js" type="text/javascript"></script>
 </head>
 <body data-template-id="__page-root" class="min-h-screen flex flex-col items-center justify-center" style="background: rgb(193, 255, 114);">
  <main class="text-center">
   <div class="orbit-container mx-auto mb-6"><!-- Circle logo -->
    <div class="logo-circle pulse-glow">
     <svg width="110" height="110" viewBox="0 0 120 120" fill="none"><circle cx="60" cy="58" r="38" fill="#166534"></circle> <ellipse cx="34" cy="36" rx="12" ry="18" fill="#14532d" transform="rotate(-15 34 36)"></ellipse> <ellipse cx="86" cy="36" rx="12" ry="18" fill="#14532d" transform="rotate(15 86 36)"></ellipse> <circle cx="60" cy="62" r="30" fill="#22c55e"></circle> <circle cx="48" cy="55" r="5" fill="white"></circle> <circle cx="72" cy="55" r="5" fill="white"></circle> <circle cx="49" cy="56" r="2.5" fill="#1e293b"></circle> <circle cx="73" cy="56" r="2.5" fill="#1e293b"></circle> <ellipse cx="60" cy="68" rx="6" ry="4.5" fill="#1e293b"></ellipse> <ellipse cx="60" cy="76" rx="4" ry="5" fill="#f87171"></ellipse> <rect x="53" y="92" width="14" height="22" rx="7" fill="#fbbf24"></rect> <rect x="53" y="92" width="14" height="11" rx="7" fill="#f97316"></rect> <circle cx="82" cy="38" r="3" fill="#fbbf24" opacity="0.8"></circle> <circle cx="88" cy="44" r="2" fill="#fbbf24" opacity="0.5"></circle>
     </svg>
    </div><!-- Veggies in circular orbit -->
    <div class="orbit-item" style="transform: translate(-50%,-50%) rotate(0deg) translateY(-150px)">
     <svg width="50" height="60" viewBox="0 0 60 80">
      <ellipse cx="30" cy="55" rx="8" ry="22" fill="#f97316"></ellipse><rect x="28" y="10" width="4" height="30" fill="#16a34a"></rect><path d="M26 18c-8-4-12 2-8 8" stroke="#22c55e" stroke-width="2" fill="none"></path><path d="M34 14c6-6 12-2 8 6" stroke="#22c55e" stroke-width="2" fill="none"></path>
     </svg>
    </div>
    <div class="orbit-item" style="transform: translate(-50%,-50%) rotate(60deg) translateY(-150px)">
     <svg width="50" height="50" viewBox="0 0 60 60">
      <circle cx="30" cy="35" r="14" fill="#16a34a"></circle><circle cx="22" cy="28" r="10" fill="#22c55e"></circle><circle cx="38" cy="28" r="10" fill="#22c55e"></circle><circle cx="30" cy="22" r="9" fill="#15803d"></circle><rect x="28" y="45" width="4" height="12" fill="#65a30d"></rect>
     </svg>
    </div>
    <div class="orbit-item" style="transform: translate(-50%,-50%) rotate(120deg) translateY(-150px)">
     <svg width="50" height="45" viewBox="0 0 60 50">
      <path d="M10 40 Q30 5 50 40 Z" fill="#22c55e"></path><path d="M30 40 V20" stroke="#15803d" stroke-width="2"></path>
     </svg>
    </div>
    <div class="orbit-item" style="transform: translate(-50%,-50%) rotate(180deg) translateY(-150px)">
     <svg width="50" height="45" viewBox="0 0 60 50">
      <path d="M10 40 Q30 5 50 40 Z" fill="#4ade80"></path><path d="M30 40 V18" stroke="#166534" stroke-width="2"></path>
     </svg>
    </div>
    <div class="orbit-item" style="transform: translate(-50%,-50%) rotate(240deg) translateY(-150px)">
     <svg width="50" height="60" viewBox="0 0 60 80">
      <ellipse cx="30" cy="55" rx="8" ry="22" fill="#ea580c"></ellipse><rect x="28" y="10" width="4" height="30" fill="#16a34a"></rect><path d="M26 16c-6-6-12 0-8 6" stroke="#4ade80" stroke-width="2" fill="none"></path><path d="M34 12c8-4 10 4 6 8" stroke="#4ade80" stroke-width="2" fill="none"></path>
     </svg>
    </div>
    <div class="orbit-item" style="transform: translate(-50%,-50%) rotate(300deg) translateY(-150px)">
     <svg width="50" height="50" viewBox="0 0 60 60">
      <circle cx="30" cy="35" r="14" fill="#15803d"></circle><circle cx="22" cy="28" r="10" fill="#16a34a"></circle><circle cx="38" cy="28" r="10" fill="#16a34a"></circle><circle cx="30" cy="22" r="9" fill="#22c55e"></circle><rect x="28" y="45" width="4" height="12" fill="#65a30d"></rect>
     </svg>
    </div>
   </div>
   <h1 data-template-id="brand-name" class="canva-text text-5xl font-black tracking-tight" style="color: rgb(22, 101, 52); font-weight: 900; font-style: normal; font-size: 48px;">PAWVITA</h1>
   <p data-template-id="tagline" class="canva-text mt-2 text-lg tracking-wide" style="color: rgb(0, 191, 99); font-weight: 700; font-style: normal; font-size: 18px;">Healthy Pups, Happy Life</p>
  </main>
  <script src="/_sdk/editing_sdk.js"></script>
 <script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'a112e84c37235535',t:'MTc4MjM3OTM0Mi4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script>
</body></html>