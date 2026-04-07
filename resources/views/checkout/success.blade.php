<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt Hàng Thành Công - TYS FOOD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafe; display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; }
        
        .success-box { background: #fff; padding: 60px 50px; border-radius: 24px; box-shadow: 0 20px 40px rgba(0,0,0,0.08); text-align: center; max-width: 550px; width: 100%; border-top: 6px solid #00e676;}
        
        .success-icon { font-size: 90px; color: #00e676; margin-bottom: 25px; animation: bounceIn 1s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
        
        .success-title { font-size: 32px; font-weight: 900; color: #0d1b2a; margin-bottom: 15px; letter-spacing: -0.5px;}
        .success-desc { font-size: 17px; color: #555; margin-bottom: 35px; line-height: 1.8; }
        
        .btn-home { background: linear-gradient(135deg, #00e676, #00b248); color: #fff; font-weight: 700; padding: 15px 40px; border-radius: 30px; border: none; box-shadow: 0 5px 15px rgba(0,230,118,0.3); transition: 0.3s; display: inline-block; text-decoration: none; letter-spacing: 0.5px;}
        .btn-home:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0,230,118,0.5); color: #fff;}
        
        @keyframes bounceIn {
            0% { transform: scale(0.1); opacity: 0; }
            60% { transform: scale(1.2); opacity: 1; }
            100% { transform: scale(1); }
        }
    </style>
</head>
<body>

    <div class="success-box">
        <i class="fa fa-check-circle success-icon"></i>
        <h1 class="success-title">Đặt Hàng Thành Công!</h1>
        <p class="success-desc">
            Cảm ơn bạn đã tin tưởng và mua sắm tại <strong>TYS FOOD</strong>.<br>
            Đơn hàng của bạn đã được ghi nhận và sẽ sớm được giao đến bạn.
        </p>
        <a href="{{ route('foods.index') }}" class="btn-home"><i class="fa fa-arrow-left me-2"></i>TIẾP TỤC MUA SẮM</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
