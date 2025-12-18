<?php
require_once __DIR__ . '/config/init.php';
// Redirect setelah 2 detik ke onboarding
header("refresh:2;url=/Brocelle/onboarding.php");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borcelle Adventure</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), 
                        url('https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=1920') center/cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        
        .splash-content {
            text-align: center;
            z-index: 10;
        }
        
        .logo-circle {
            width: 192px;
            height: 192px;
            margin: 0 auto 32px;
            position: relative;
            animation: pulse 2s infinite;
        }
        
        .logo-outer {
            width: 100%;
            height: 100%;
            border: 4px solid #f97316;
            border-radius: 50%;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .logo-inner {
            width: 160px;
            height: 160px;
            background: rgba(26, 26, 26, 0.9);
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: white;
        }
        
        .logo-text-top {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 4px;
        }
        
        .logo-text-bottom {
            font-size: 12px;
        }
        
        .splash-tagline {
            color: #f97316;
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 1px;
        }
        
        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }
    </style>
</head>
<body>
    <div class="splash-content">
        <div class="logo-circle">
            <div class="logo-outer">
                <div class="logo-inner">
                    <div class="logo-text-top">BORCELLE</div>
                    <div class="logo-text-bottom">ADVENTURE</div>
                </div>
            </div>
        </div>
        <div class="splash-tagline">EXPLORE THE NATURE - 1991 -</div>
    </div>
</body>
</html>

