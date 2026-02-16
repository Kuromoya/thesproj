<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interview Practice Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            color: white;
            padding: 40px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        
        .welcome-text {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
            font-weight: 400;
        }
        
        .stats-container {
            display: flex;
            gap: 30px;
            margin-top: 25px;
            flex-wrap: wrap;
        }
        
        .stat-box {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            padding: 20px;
            border-radius: 12px;
            min-width: 200px;
            flex: 1;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 0.9rem;
            opacity: 0.9;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .content-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }
        
        .card-title {
            font-size: 1.4rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 15px;
        }
        
        .card-description {
            color: #7f8c8d;
            margin-bottom: 25px;
            line-height: 1.6;
        }
        
        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            color: white;
            padding: 14px 28px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(106, 17, 203, 0.3);
        }
        
        .btn-block {
            display: block;
            width: 100%;
            text-align: center;
        }
        
        .quick-actions {
            margin-top: 30px;
        }
        
        .action-list {
            list-style: none;
            margin-top: 20px;
        }
        
        .action-item {
            background: white;
            padding: 18px 20px;
            margin-bottom: 12px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }
        
        .action-item:hover {
            background: #f8f9fa;
            transform: translateX(5px);
        }
        
        .action-icon {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-weight: bold;
        }
        
        .action-text {
            font-weight: 600;
            color: #2c3e50;
        }
        
        @media (max-width: 768px) {
            .stats-container {
                flex-direction: column;
            }
            
            .content-section {
                grid-template-columns: 1fr;
            }
            
            .header {
                padding: 30px 20px;
            }
            
            .welcome-text {
                font-size: 1.8rem;
            }
        }
        
        .highlight {
            color: #000000;
            font-weight: 800;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header Section -->
        <div class="header">
            <h1 class="welcome-text">Welcome back <span class="highlight">Justine</span>!</h1>
            <p class="subtitle">Ready to practice your interview skills? Let's get started.</p>
            
            <div class="stats-container">
                <div class="stat-box">
                    <div class="stat-number">1</div>
                    <div class="stat-label">Total interviews</div>
                </div>
                
                <div class="stat-box">
                    <div class="stat-number">87%</div>
                    <div class="stat-label">Average Score</div>
                </div>
                
                <div class="stat-box">
                    <div class="stat-number">1/27/26</div>
                    <div class="stat-label">Last Interview</div>
                </div>
            </div>
        </div>
        
        <!-- Main Content Sections -->
        <div class="content-section">
            <!-- Start New Interview Card -->
            <div class="card">
                <h2 class="card-title">Start New Interview</h2>
                <p class="card-description">Choose from IT, Customer Service, or Office Administration roles and begin your practice session.</p>
                <a href="#" class="btn btn-block">Begin Interview</a>
            </div>
            
            <!-- Your Progress Card -->
            <div class="card">
                <h2 class="card-title">Your Progress</h2>
                <p class="card-description">Track your performance over time and identify areas for improvement.</p>
                <a href="#" class="btn btn-block">View History</a>
            </div>
        </div>
        
        <!-- Quick Actions Section -->
        <div class="card quick-actions">
            <h2 class="card-title">Quick Actions</h2>
            <ul class="action-list">
                <li class="action-item">
                    <div class="action-icon">H</div>
                    <div class="action-text">Interview History - View past evaluations</div>
                </li>
                <li class="action-item">
                    <div class="action-icon">S</div>
                    <div class="action-text">Interview Settings - Customize your experience</div>
                </li>
            </ul>
        </div>
    </div>
    
    <script>
        // Simple hover effect enhancement
        document.querySelectorAll('.btn').forEach(button => {
            button.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px)';
            });
            
            button.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
        
        // Action item click handlers
        document.querySelectorAll('.action-item').forEach((item, index) => {
            item.addEventListener('click', function() {
                const actions = ['history.php', 'settings.php'];
                if (actions[index]) {
                    window.location.href = actions[index];
                }
            });
            
            item.style.cursor = 'pointer';
        });
        
        // Begin Interview button handler
        document.querySelector('.btn-block').addEventListener('click', function(e) {
            e.preventDefault();
            alert('Redirecting to interview selection...');
            // In a real application, you would redirect to:
            // window.location.href = 'interview-selection.php';
        });
    </script>
</body>
</html>