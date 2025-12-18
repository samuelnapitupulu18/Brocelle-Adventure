<?php
require_once __DIR__ . '/config/init.php';

$step = isset($_GET['step']) ? intval($_GET['step']) : 1;
$maxStep = 3;

if ($step > $maxStep) {
    redirect('/Brocelle/login.php');
}

$onboardingData = [
    1 => [
        'title' => 'Selamat Datang',
        'text' => 'Selamat datang di Borcelle Adventure. Kami menyediakan peralatan outdoor berkualitas tinggi untuk petualangan Anda. Mulai jelajahi berbagai produk yang kami tawarkan.'
    ],
    2 => [
        'title' => 'Peralatan Berkualitas',
        'text' => 'Semua peralatan yang kami sediakan telah melalui quality check dan terjamin kualitasnya. Dari tenda, sleeping bag, hingga peralatan masak, semua siap untuk menemani petualangan Anda.'
    ],
    3 => [
        'title' => 'Siap untuk petualangan',
        'text' => 'Sekarang Anda siap untuk memulai petualangan! Pilih peralatan yang Anda butuhkan, sewa dengan mudah, dan nikmati pengalaman outdoor yang tak terlupakan.'
    ]
];

$currentData = $onboardingData[$step];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Onboarding - Borcelle Adventure</title>
    <link rel="stylesheet" href="/Brocelle/assets/css/style.css">
    <style>
        .onboarding-container {
            min-height: 100vh;
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), 
                        url('https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=1920') center/cover;
            position: relative;
            display: flex;
            align-items: flex-end;
        }
        
        .onboarding-content {
            background: linear-gradient(to top, rgba(26, 26, 26, 0.95) 0%, rgba(26, 26, 26, 0.8) 50%, transparent 100%);
            padding: 48px 24px 32px;
            width: 100%;
            color: white;
        }
        
        .onboarding-title {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 16px;
        }
        
        .onboarding-text {
            font-size: 16px;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 32px;
        }
        
        .onboarding-dots {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-bottom: 24px;
        }
        
        .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
        }
        
        .dot.active {
            background: #10b981;
            width: 24px;
            border-radius: 4px;
        }
        
        .onboarding-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .skip-btn {
            background: none;
            border: none;
            color: rgba(255, 255, 255, 0.7);
            font-size: 16px;
            cursor: pointer;
            padding: 12px;
        }
        
        .next-btn {
            width: 56px;
            height: 56px;
            background: #10b981;
            border: none;
            border-radius: 50%;
            color: white;
            font-size: 24px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.3s;
        }
        
        .next-btn:hover {
            background: #059669;
        }
    </style>
</head>
<body>
    <div class="onboarding-container">
        <div class="onboarding-content">
            <h1 class="onboarding-title"><?php echo htmlspecialchars($currentData['title']); ?></h1>
            <p class="onboarding-text"><?php echo htmlspecialchars($currentData['text']); ?></p>
            
            <div class="onboarding-dots">
                <?php for ($i = 1; $i <= $maxStep; $i++): ?>
                    <div class="dot <?php echo $i == $step ? 'active' : ''; ?>"></div>
                <?php endfor; ?>
            </div>
            
            <div class="onboarding-actions">
                <a href="/Brocelle/login.php" class="skip-btn">Skip</a>
                <?php if ($step < $maxStep): ?>
                    <a href="?step=<?php echo $step + 1; ?>" class="next-btn">›</a>
                <?php else: ?>
                    <a href="/Brocelle/login.php" class="next-btn">›</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>

