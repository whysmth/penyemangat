<?php
require_once 'config/db.php';
// ambil random quote dari database
$result = $conn->query("SELECT text, author FROM quotes ORDER BY RAND() LIMIT 1");
$quote = $result->fetch_assoc();
if (!$quote) {
    $quote = ['text' => 'Tetap semangat!', 'author' => 'Motivasi'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kutipan Penyemangat</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1e3c4c, #2b5c6f);
            font-family: 'Segoe UI', system-ui;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        .container {
            max-width: 800px;
            background: rgba(255,255,240,0.1);
            backdrop-filter: blur(10px);
            border-radius: 2rem;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 20px 35px rgba(0,0,0,0.3);
        }
        .quote-text {
            font-size: 1.8rem;
            color: #fff9e8;
            line-height: 1.4;
            transition: opacity 0.4s ease;
        }
        .quote-text::before { content: "“"; font-size: 2.5rem; color: #ffcf6e; margin-right: 5px; }
        .quote-text::after { content: "”"; font-size: 2.5rem; color: #ffcf6e; margin-left: 5px; }
        .quote-author {
            margin-top: 1rem;
            font-size: 1.1rem;
            color: #ffecb3;
            border-top: 1px dashed rgba(255,200,100,0.5);
            display: inline-block;
            padding-top: 0.6rem;
        }
        .btn {
            margin-top: 2rem;
            background: #ffb347;
            border: none;
            padding: 0.8rem 2rem;
            font-size: 1.2rem;
            font-weight: bold;
            border-radius: 40px;
            cursor: pointer;
            transition: 0.2s;
            display: inline-flex;
            gap: 0.7rem;
            align-items: center;
        }
        .btn:hover { transform: translateY(-3px); background: #ffaa2a; box-shadow: 0 8px 18px rgba(0,0,0,0.3); }
        .fade-out { opacity: 0; }
        .fade-in { opacity: 1; }
        .admin-link {
            margin-top: 2rem;
            display: block;
            color: #d4e6ff;
            font-size: 0.8rem;
            text-decoration: none;
        }
        @media (max-width: 600px) {
            .quote-text { font-size: 1.3rem; }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="quote-card">
        <div id="quoteText" class="quote-text"><?= htmlspecialchars($quote['text']) ?></div>
        <div id="quoteAuthor" class="quote-author">— <?= htmlspecialchars($quote['author']) ?></div>
    </div>
    <button id="refreshBtn" class="btn">
        <span>😞</span> Kurang Semangat <span>✨</span>
    </button>
    <a href="admin/login.php" class="admin-link">🔐 Admin Dashboard</a>
</div>

<script>
    const quoteText = document.getElementById('quoteText');
    const quoteAuthor = document.getElementById('quoteAuthor');
    const btn = document.getElementById('refreshBtn');
    let animating = false;

    function fetchNewQuote() {
        if (animating) return;
        animating = true;
        // fade out
        quoteText.classList.add('fade-out');
        quoteAuthor.classList.add('fade-out');
        
        fetch('get_quote.php')
            .then(res => res.json())
            .then(data => {
                setTimeout(() => {
                    quoteText.innerText = data.text;
                    quoteAuthor.innerText = '— ' + data.author;
                    quoteText.classList.remove('fade-out');
                    quoteAuthor.classList.remove('fade-out');
                    quoteText.classList.add('fade-in');
                    quoteAuthor.classList.add('fade-in');
                    setTimeout(() => {
                        quoteText.classList.remove('fade-in');
                        quoteAuthor.classList.remove('fade-in');
                        animating = false;
                    }, 400);
                }, 250);
            })
            .catch(() => {
                location.reload();
            });
    }
    btn.addEventListener('click', fetchNewQuote);
</script>
</body>
</html> 