<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You for Your Generosity</title>
    <style>
        :root {
            --primary-color: #4a6fa5;
            --secondary-color: #166088;
            --accent-color: #4fc3a1;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: var(--light-color);
            color: var(--dark-color);
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        header {
            text-align: center;
            padding: 2rem 0;
        }
        
        .logo {
            width: 120px;
            height: 120px;
            margin: 0 auto;
            background-color: var(--primary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .logo img {
            width: 60%;
            border-radius: 50%;
        }
        
        h1 {
            font-size: 2.5rem;
            color: var(--secondary-color);
            margin-bottom: 1rem;
        }
        
        .subtitle {
            font-size: 1.2rem;
            color: #6c757d;
            max-width: 700px;
            margin: 0 auto 2rem;
        }
        
        .thank-you-card {
            background-color: white;
            border-radius: 12px;
            padding: 3rem;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
            text-align: center;
            max-width: 800px;
            margin: 0 auto;
            position: relative;
            overflow: hidden;
            margin-bottom: 3rem;
        }
        
        .thank-you-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 8px;
            background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
        }
        
        .thank-you-icon {
            font-size: 4rem;
            color: var(--accent-color);
            margin-bottom: 1.5rem;
        }
        
        .message {
            font-size: 1.1rem;
            margin-bottom: 2rem;
        }
        
        .donation-details {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 1.5rem;
            margin: 2rem 0;
            text-align: left;
        }
        
        .donation-details h3 {
            color: var(--secondary-color);
            margin-bottom: 1rem;
        }
        
        .donation-info {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            margin-top: 1rem;
        }
        
        .info-item {
            flex: 1;
            min-width: 200px;
        }
        
        .info-item p:first-child {
            font-weight: 600;
            color: var(--dark-color);
        }
        
        .impact-section {
            background-color: #f1f8ff;
            border-radius: 12px;
            padding: 2rem;
            margin: 3rem auto;
            max-width: 900px;
        }
        
        .impact-section h2 {
            text-align: center;
            color: var(--secondary-color);
            margin-bottom: 2rem;
        }
        
        .impact-items {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            justify-content: center;
        }
        
        .impact-item {
            background-color: white;
            border-radius: 8px;
            padding: 1.5rem;
            width: 250px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease;
        }
        
        .impact-item:hover {
            transform: translateY(-5px);
        }
        
        .impact-item img {
            width: 80px;
            height: 80px;
            margin-bottom: 1rem;
            object-fit: cover;
            border-radius: 8px;
        }
        
        .impact-item h4 {
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }
        
        .cta-button {
            display: inline-block;
            background-color: var(--accent-color);
            color: white;
            padding: 12px 28px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-top: 1rem;
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }
        
        .cta-button:hover {
            background-color: #3da388;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(79, 195, 161, 0.3);
        }
        
        .social-share {
            margin: 2rem 0;
            display: flex;
            justify-content: center;
            gap: 1rem;
        }
        
        .social-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--dark-color);
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .social-icon:hover {
            background-color: var(--accent-color);
            color: white;
            transform: scale(1.1);
        }
        
        footer {
            text-align: center;
            padding: 2rem 0;
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }
            
            h1 {
                font-size: 2rem;
            }
            
            .thank-you-card {
                padding: 2rem 1.5rem;
            }
            
            .donation-info {
                flex-direction: column;
                gap: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="logo">
                <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/f2a86162-6fbd-4402-ba9f-faa7e8bdcd35.png" alt="Organization logo with a heart symbol in blue and green colors representing care and growth" />
            </div>
            <h1>Thank You for Your Donation!</h1>
            <p class="subtitle">Your generous contribution helps us continue our important work and make a real difference in people's lives.</p>
        </header>
        
        <main>
            <div class="thank-you-card">
                <div class="thank-you-icon">
                    <svg width="1em" height="1em" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z" fill="currentColor"/>
                    </svg>
                </div>
                
                <h2>Your Donation Has Been Received</h2>
                <p class="message">Dear <span id="donor-name">[Donor Name]</span>, we're incredibly grateful for your support. Your donation of $<span id="donation-amount">[Amount]</span> will help us continue our mission to <span id="cause">[Cause]</span>.</p>
                
                <div class="donation-details">
                    <h3>Donation Details</h3>
                    <div class="donation-info">
                        <div class="info-item">
                            <p>Donation Date</p>
                            <p id="donation-date">[Date]</p>
                        </div>
                        <div class="info-item">
                            <p>Transaction ID</p>
                            <p id="transaction-id">[Transaction ID]</p>
                        </div>
                        <div class="info-item">
                            <p>Payment Method</p>
                            <p id="payment-method">[Payment Method]</p>
                        </div>
                    </div>
                </div>
                
                <button class="cta-button" onclick="printReceipt()">Print Receipt</button>
                
                <div class="social-share">
                    <p>Share your support:</p>
                    <a href="#" class="social-icon" aria-label="Share on Twitter">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M22.46 6.012a8.58 8.58 0 0 1-2.466.676 4.305 4.305 0 0 0 1.886-2.374 8.592 8.592 0 0 1-2.726 1.04 4.3 4.3 0 0 0-7.326 3.918 12.195 12.195 0 0 1-8.86-4.492 4.3 4.3 0 0 0 1.33 5.738 4.25 4.25 0 0 1-1.948-.538v.054a4.3 4.3 0 0 0 3.448 4.216 4.35 4.35 0 0 1-1.942.074 4.304 4.304 0 0 0 4.016 2.986 8.624 8.624 0 0 1-5.338 1.84 8.7 8.7 0 0 1-1.025-.06 12.156 12.156 0 0 0 6.59 1.932c7.908 0 12.232-6.55 12.232-12.23 0-.186-.004-.372-.012-.558a8.737 8.737 0 0 0 2.146-2.223z" fill="currentColor"/>
                        </svg>
                    </a>
                    <a href="#" class="social-icon" aria-label="Share on Facebook">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" fill="currentColor"/>
                        </svg>
                    </a>
                    <a href="#" class="social-icon" aria-label="Share on LinkedIn">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.32 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.79M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z" fill="currentColor"/>
                        </svg>
                    </a>
                </div>
            </div>
            
            <div class="impact-section">
                <h2>Your Donation's Impact</h2>
                <div class="impact-items">
                    <div class="impact-item">
                        <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/0d6ef90d-03c7-4818-b896-f10aa439dd0f.png" alt="Group of smiling children in a classroom with books and school supplies" />
                        <h4>Education Support</h4>
                        <p>Your donation will provide school supplies for 5 children.</p>
                    </div>
                    <div class="impact-item">
                        <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/db38198f-45bf-4f0c-834b-806ea1da0ba4.png" alt="Community health worker providing medical care to an elderly person in a rural clinic" />
                        <h4>Healthcare Access</h4>
                        <p>Funds will support medical treatments for 2 families.</p>
                    </div>
                    <div class="impact-item">
                        <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/6714683a-0165-46f0-a59d-e2f88a1c648d.png" alt="Clean water well in a village with local residents collecting water" />
                        <h4>Clean Water</h4>
                        <p>Helps maintain clean water sources for an entire village.</p>
                    </div>
                </div>
            </div>
            
            <div style="text-align: center; margin-top: 3rem;">
                <p>Want to do more? Consider setting up a recurring donation.</p>
                <a href="#" class="cta-button">Make Another Donation</a>
            </div>
        </main>
        
        <footer>
            <p>© 2023 Giving Hands Foundation. All donations are tax-deductible as allowed by law.</p>
            <p>123 Charity Lane, Suite 100 • Helping Town, HC 12345</p>
            <p>Questions? Email us at donorsupport@givinghands.org</p>
        </footer>
    </div>
    
    <script>
        // This would normally be populated with actual donation details
        // For demo purposes, we'll just show placeholders
        
        function printReceipt() {
            // In a real implementation, this would generate a printable receipt
            alert('Receipt printing functionality would be implemented here. This is just a demo.');
        }
        
        // Example of how you might populate data from URL parameters or an API
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            
            if (urlParams.has('name')) {
                document.getElementById('donor-name').textContent = urlParams.get('name');
            }
            
            if (urlParams.has('amount')) {
                document.getElementById('donation-amount').textContent = urlParams.get('amount');
            }
            
            if (urlParams.has('date')) {
                document.getElementById('donation-date').textContent = urlParams.get('date');
            }
            
            // Set current date if no date provided
            if (!urlParams.has('date')) {
                const today = new Date();
                document.getElementById('donation-date').textContent = today.toLocaleDateString();
            }
        });
    </script>
</body>
</html>

