<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Music Service - <?php echo $page_title ?? 'Главная'; ?></title>
    <link rel="stylesheet" href="/home/php/public/music.local/assets/css/style.css">
</head>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%);
            color: #fff;
            min-height: 100vh;
        }
        
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        
        .header {
            background: rgba(0,0,0,0.95);
            padding: 20px 0;
            position: sticky;
            top: 0;
            z-index: 100;
            border-bottom: 3px solid #ff4757;
        }
        
        .header .container { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; }
        .logo h1 { color: #ff4757; font-size: 24px; }
        .nav { display: flex; gap: 30px; flex-wrap: wrap; }
        .nav a { color: #fff; text-decoration: none; font-weight: 500; transition: 0.3s; }
        .nav a:hover { color: #ff4757; }
        
        .hero {
            background: linear-gradient(135deg, #ff4757, #ff6b6b);
            text-align: center;
            padding: 100px 20px;
            clip-path: polygon(0 0, 100% 0, 100% 85%, 0 100%);
        }
        .hero h1 { font-size: 52px; margin-bottom: 20px; }
        .hero p { font-size: 20px; margin-bottom: 30px; }
        .btn {
            display: inline-block;
            padding: 14px 40px;
            background: #fff;
            color: #ff4757;
            text-decoration: none;
            border-radius: 50px;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn:hover { transform: scale(1.05); }
        
        .main { padding: 60px 0; min-height: 60vh; }
        .main h2 { font-size: 36px; margin-bottom: 40px; text-align: center; }
        
        .teams-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
        }
        .card {
            background: rgba(255,255,255,0.08);
            border-radius: 15px;
            overflow: hidden;
            transition: 0.3s;
        }
        .card:hover { transform: translateY(-5px); box-shadow: 0 15px 35px rgba(0,0,0,0.3); }
        .card-img img { width: 100%; height: 200px; object-fit: cover; }
        .card-content { padding: 20px; }
        .card-content h3 { color: #ff4757; margin-bottom: 12px; }
        .card-content p { margin: 8px 0; color: #ddd; }
        .info {
            display: inline-block;
            margin-top: 12px;
            color: #ff4757;
            font-size: 13px;
            cursor: pointer;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(255,255,255,0.05);
            border-radius: 15px;
            overflow: hidden;
        }
        .data-table th, .data-table td { padding: 15px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .data-table th { background: #ff4757; }
        .data-table tr:hover { background: rgba(255,255,255,0.05); }
        .album-cover { width: 50px; height: 50px; object-fit: cover; border-radius: 8px; }
        
        .about-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; align-items: center; }
        .about-text { line-height: 1.6; color: #ddd; }
        .about-images { display: flex; gap: 20px; justify-content: center; }
        .about-placeholder {
            width: 180px; height: 180px;
            background: linear-gradient(135deg, #ff4757, #ff6b6b);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
        }
        
        .contacts-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            background: rgba(255,255,255,0.05);
            border-radius: 15px;
            padding: 40px;
            margin-top: 20px;
        }
        .contacts-info p, .contacts-social p { margin: 15px 0; font-size: 16px; }
        .contacts-info a, .contacts-social a { color: #ff4757; text-decoration: none; }
        .contacts-info a:hover, .contacts-social a:hover { text-decoration: underline; }
        
        .footer {
            background: rgba(0,0,0,0.95);
            padding: 50px 0 30px;
            margin-top: 60px;
        }
        .footer .container { display: grid; grid-template-columns: repeat(3, 1fr); gap: 40px; }
        .footer h4 { color: #ff4757; margin-bottom: 20px; }
        .footer a { color: #ccc; text-decoration: none; }
        .footer a:hover { color: #ff4757; }
        .footer p { margin: 12px 0; color: #aaa; }
        
        @media (max-width: 768px) {
            .hero h1 { font-size: 32px; }
            .about-grid { grid-template-columns: 1fr; text-align: center; }
            .footer .container { grid-template-columns: 1fr; text-align: center; }
            .header .container { flex-direction: column; gap: 15px; }
            .teams-grid { grid-template-columns: 1fr; }
            .contacts-wrapper { grid-template-columns: 1fr; text-align: center; }
        }
    </style>
</head>