<?php
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="am">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>የቴሌግራም ቦት አገልግሎት</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', 'Nyala', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            padding: 40px;
            max-width: 500px;
            width: 100%;
            text-align: center;
        }
        
        .logo {
            width: 80px;
            height: 80px;
            background: #0088cc;
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 40px;
        }
        
        h1 {
            color: #333;
            margin-bottom: 20px;
            font-size: 28px;
        }
        
        .description {
            color: #666;
            line-height: 1.6;
            margin-bottom: 30px;
            font-size: 16px;
        }
        
        .features {
            text-align: left;
            margin: 25px 0;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
        }
        
        .feature-item {
            margin: 10px 0;
            padding: 8px 0;
            color: #555;
            display: flex;
            align-items: center;
        }
        
        .feature-item:before {
            content: "✓";
            color: #28a745;
            font-weight: bold;
            margin-right: 10px;
            font-size: 18px;
        }
        
        .telegram-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #0088cc;
            color: white;
            text-decoration: none;
            padding: 15px 30px;
            border-radius: 50px;
            font-weight: bold;
            margin: 20px 0;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }
        
        .telegram-button:hover {
            background: #0077b3;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 136, 204, 0.3);
        }
        
        .status {
            margin-top: 25px;
            padding: 15px;
            border-radius: 10px;
            background: #e7f3ff;
            color: #0066cc;
            font-size: 14px;
        }
        
        .footer {
            margin-top: 30px;
            color: #888;
            font-size: 14px;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }
        
        @media (max-width: 480px) {
            .container {
                padding: 30px 20px;
            }
            
            h1 {
                font-size: 24px;
            }
            
            .description {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
            🤖
        </div>
        
        <h1>የቴሌግራም ቦት አገልግሎት</h1>
        
        <div class="description">
            ይህ ድህረ ገጽ የቴሌግራም ቦት አገልግሎትን ለማስተናገድ የተገነባ ነው። 
            ቦቱ በ render.com ላይ በ Docker container እየሰራ ነው።
        </div>
        
        <div class="features">
            <div class="feature-item">የተጠቃሚ ስም ማስቀመጫ</div>
            <div class="feature-item">የተጠቃሚ መረጃ ጠቋሚ</div>
            <div class="feature-item">የስም ፍለጋ አገልግሎት</div>
            <div class="feature-item">የቴሌግራም ቦት API</div>
        </div>
        
        <a href="https://t.me/your_bot_username" class="telegram-button" target="_blank">
            📱 ቦት ይጠቀሙ
        </a>
        
        <div class="status">
            ✅ አገልግሎቱ በተሳካ ሁኔታ እየሰራ ነው
        </div>
        
        <div class="footer">
            <p>በ Docker & Render.com ላይ የተገነባ</p>
            <p>© <?php echo date('Y'); ?> የቴሌግራም ቦት አገልግሎት</p>
        </div>
    </div>

    <script>
        // ለቦት ሁኔታ ቀላል ማረጋገጫ
        document.addEventListener('DOMContentLoaded', function() {
            console.log('የቴሌግራም ቦት ድህረ ገጽ በተሳካ ሁኔታ ተጭኗል');
            
            // የቦት ሁኔታ ማሳያ ለውጥ
            const statusElement = document.querySelector('.status');
            
            // የአገልግሎት ሁኔታ ማረጋገጫ (ለወደፊት አጠቃቀም)
            fetch(window.location.href)
                .then(response => {
                    if (response.ok) {
                        statusElement.innerHTML = '✅ አገልግሎቱ በተሳካ ሁኔታ እየሰራ ነው - ' + new Date().toLocaleTimeString('am-ET');
                    }
                })
                .catch(error => {
                    console.log('ማረጋገጫ አልተሳካም:', error);
                });
        });
    </script>
</body>
</html>