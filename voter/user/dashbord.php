<?php
session_start();
$data=$_SESSION['data'];

if($_SESSION['vote']==1){
    $vote=' voted';
}else{
    $vote=' Not voted';
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Voting Dashboard</title>
<style>
    :root {
        /* Match Registration.php green theme */
        --bg: #E8FFD7;            /* page background */
        --form-bg: #93DA97;       /* soft green from registration */
        --card: #FFFFFF;          /* white cards on light bg */
        --text: #3E5F44;          /* heading-color */
        --muted: #5E936C;         /* text-color */
        --brand: #438b50;         /* submit button base */
        --brand-600: #4CAF50;     /* hover accent */
        --accent: #4CAF50;        /* primary accent */
        --accent-600: #3f8e4d;    /* darker accent */
        --ring: rgba(67,139,80,0.25);
        --shadow: 0 8px 20px rgba(62,95,68,0.18);
        --radius: 12px;
    }

    * { box-sizing: border-box; }

    body {
        margin: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: var(--text);
        background:
            radial-gradient(900px 400px at -10% -20%, rgba(147,218,151,0.35), transparent 55%),
            radial-gradient(600px 300px at 110% -10%, rgba(76,175,80,0.20), transparent 50%),
            linear-gradient(180deg, #E8FFD7 0%, #d9f8c6 100%);
        min-height: 100vh;
        line-height: 1.5;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }

    /* Navbar */
    nav {
        position: sticky;
        top: 0;
        z-index: 50;
        background: rgba(147, 218, 151, 0.90); /* form-bg w/ translucency */
        backdrop-filter: blur(10px);
        border-bottom: 1px solid rgba(62,95,68,0.25);
        height: 64px;                 /* fixed, professional height */
        display: flex;
        align-items: center;
        box-shadow: 0 6px 18px rgba(62,95,68,0.18);
    }
    .nav-inner {
        max-width: 1100px;
        margin: 0 auto;
        padding: 0 20px;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .brand {
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 800;
        letter-spacing: 0.3px;
        color: var(--text);
        font-size: 18px;
    }
    .brand-badge {
        width: 28px; height: 28px;
        border-radius: 8px;
        background: linear-gradient(135deg, var(--brand), var(--accent));
        box-shadow: inset 0 0 8px rgba(255,255,255,0.35);
    }
    nav ul {
        list-style: none;
        margin: 0; padding: 0;
        display: flex; gap: 18px;
        align-items: center;
    }
    nav a {
        color: var(--text);
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        padding: 8px 12px;
        border-radius: 8px;
        transition: background .2s ease, color .2s ease, box-shadow .2s ease;
    }
    nav a:hover {
        color: var(--text);
        background: rgba(76,175,80,0.12);
        box-shadow: 0 2px 6px rgba(62,95,68,0.12) inset;
    }

    /* Page wrapper */
    .page {
        max-width: 1100px;
        margin: 24px auto;
        padding: 0 20px 40px;
    }

    /* Section header */
    .section-title {
        display: flex;
        align-items: baseline;
        gap: 12px;
        margin: 22px 0 12px;
    }
    .section-title h2 {
        margin: 0; font-size: 20px; font-weight: 800; letter-spacing: 0.2px; color: var(--text);
    }
    .section-title .hint { color: var(--muted); font-size: 13px; }

    /* Cards layout */
    .container {
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 22px;
    }

    .card {
        background: var(--card);
        border: 1px solid rgba(62,95,68,0.18);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        padding: 16px;
    }

    /* User Details */
    .user-details img {
        width: 96px; height: 96px;
        border-radius: 50%;
        object-fit: cover;
        display: block;
        margin: 0 auto 12px auto;
        border: 2px solid rgba(67,139,80,0.35);
        box-shadow: 0 6px 16px rgba(67,139,80,0.20);
    }
    .detail-item { margin: 8px 0; font-size: 14px; color: var(--text); }
    .label { font-weight: 700; color: var(--muted); }

    /* Candidate Details */
    .candidate-details { display: flex; flex-direction: column; gap: 14px; }
    .candidate-header {
        display: grid;
        grid-template-columns: auto 1fr;
        align-items: center;
        gap: 14px;
    }
    .candidate-header img {
        width: 86px; height: 86px; border-radius: 14px; object-fit: cover;
        border: 2px solid rgba(67,139,80,0.35);
        box-shadow: 0 6px 16px rgba(67,139,80,0.18);
    }
    .candidate-title { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
    .candidate-name { font-weight: 800; font-size: 18px; color: var(--text); }
    .candidate-party { font-weight: 600; color: var(--muted); }

    /* Second line: age, focus, and button on same row */
    .candidate-row {
        display: grid;
        grid-template-columns: repeat(2, auto) 1fr auto; /* age | focus | spacer | button */
        align-items: center;
        gap: 16px;
        font-size: 14px;
    }

    .vote-btn {
        background: linear-gradient(135deg, var(--brand), var(--accent));
        color: white;
        padding: 10px 16px;
        border: none; border-radius: 10px;
        cursor: pointer; font-weight: 700; letter-spacing: .3px;
        box-shadow: 0 10px 20px rgba(67,139,80,.20);
        transition: transform .08s ease, box-shadow .2s ease, background .2s ease;
    }
    .vote-btn:hover { transform: translateY(-1px); box-shadow: 0 12px 22px rgba(67,139,80,.28); background: linear-gradient(135deg, var(--accent), #5cd46a); }
    .vote-btn:active { transform: translateY(0); }

    /* About section */
    .about {
        margin-top: 26px;
        padding: 18px;
        background: #f9fff7;
        border: 1px solid rgba(62,95,68,0.20);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        color: var(--text);
    }
    .about p { margin: 10px 0; color: var(--muted); }

    /* Responsive */
    @media (max-width: 900px) {
        .container { grid-template-columns: 1fr; }
        .candidate-row { grid-template-columns: auto; gap: 10px; }
        .candidate-row .vote-btn { justify-self: start; }
    }
</style>
</head>
<body>

<!-- Navbar -->
<nav>
    <div class="nav-inner">
        <div class="brand">
            <span class="brand-badge" aria-hidden="true"></span>
            <span>Dashboard</span>
        </div>
        <ul>
            <li><a href="#home">Home</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#user">User</a></li>
        </ul>
    </div>
</nav>

<div class="page" id="home">
    <div class="section-title">
        <h2>Voting Overview</h2>
        <span class="hint">Review your details and meet the candidate</span>
    </div>

    <!-- Main Content -->
    <div class="container">
        <!-- User Details -->
        <div class="card user-details" id="user">
            <img src="../uplode/<?php echo $data['photo'] ?>" alt="User Photo">
            <div class="detail-item"><span class="label">Full Name:</span> <?php echo $data['name']; ?></div>
            <div class="detail-item"><span class="label">Address:</span> <?php echo $data['address']; ?></div>
            <div class="detail-item"><span class="label">Phone:</span> <?php echo $data['number']; ?></div>
            <div class="detail-item"><span class="label">Voter ID:</span> <?php echo $data['id']; ?></div>
            
            <div class="detail-item"><span class="label">Voting Status:</span><?php echo $vote ; ?></div>
        </div>

        <!-- Candidate Details -->
        <?php

            // Load candidates from DB
            // Replace this with actual database query
           // candidate na database connect krya  


            require_once __DIR__ . '/../connect/phpcon.php';

            // empty arry to store all candiate data 
            
            $candidates = [];
            if (isset($con) && $con) {

                // Query for select candidates details and fetch results from db

                $candSql = "SELECT cid, fullname, age, partyname, intention, logo FROM candidate WHERE status='candidate'";
                
                // candresult variable ma connecttion and sql query result store jo query run thy jay to j query result store thay
                
                if ($candRes = mysqli_query($con, $candSql)) {
                    // candidates array ma candresult value store thaya
                    $candidates = mysqli_fetch_all($candRes, MYSQLI_ASSOC);
                }
            }
            
            $hasVoted = isset($_SESSION['vote']) && $_SESSION['vote'] == 1;
        ?>

        <?php if (!empty($candidates)): ?>
            <?php foreach ($candidates as $cand): ?>
                <div class="card candidate-details">
                    <!-- First line: image + name and party on the same line -->
                    <div class="candidate-header">
                        <img src="<?php echo htmlspecialchars('../../candidates/cuplode/' . $cand['logo']); ?>" alt="Candidate Photo">
                        <div class="candidate-title">
                            <div class="candidate-name"><?php echo htmlspecialchars($cand['fullname']); ?></div>
                            <div class="candidate-party"><?php echo htmlspecialchars($cand['partyname']); ?></div>
                        </div>
                    </div>

                    <!-- Second line: age, focus, and button -->
                    <div class="candidate-row">
                        <div><span class="label">Age:</span> <?php echo htmlspecialchars($cand['age']); ?></div>
                        <div><span class="label">Focus:</span> <?php echo htmlspecialchars($cand['intention']); ?></div>
                        <div></div>
                        <button class="vote-btn" <?php echo $hasVoted ? 'disabled title="You already voted"' : ''; ?>>Vote</button>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="card">
                <div class="candidate-title">
                    <div class="candidate-name">No candidates available</div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- About Section -->
    <div class="about" id="about">
        <div class="section-title" style="margin-top:0;">
            <h2>About This Platform</h2>
            <span class="hint">Transparency, security, and accessibility</span>
        </div>
        <p>
            This voting dashboard is designed to give voters a clear snapshot of their registration
            details and key information about the candidate they are evaluating. The interface
            prioritizes clarity and accessibility, ensuring a smooth experience on both desktop and mobile.
        </p>
        <p>
            Your data is handled with care, and interactions are secured to maintain the integrity of your
            choices. If you have questions or need assistance, please reach out to your local election
            support office.
        </p>
    </div>
</div>

</body>
</html>