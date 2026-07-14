<?php

$people = [
    [
        "name" => "Ahmad Hassan",
        "role" => "Developer",
        "specialty" => "Backend Developer",
        "skills" => ["PHP", "MySQL", "Laravel"],
        "image_url" => "images/ahmad.jpg"
    ],
    [
        "name" => "Sara Ali",
        "role" => "Designer",
        "specialty" => "Frontend Developer",
        "skills" => ["HTML", "CSS", "JavaScript"],
        "image_url" => "images/sara.jpg"
    ],
    [
        "name" => "Omar Khaled",
        "role" => "Manager",
        "specialty" => "Network Engineer",
        "skills" => ["Cisco", "Routing", "Network Security"],
        "image_url" => "images/omar.jpg"
    ],
    [
        "name" => "Lina Nasser",
        "role" => "Analyst",
        "specialty" => "Data Analyst",
        "skills" => ["Python", "SQL", "Power BI"],
        "image_url" => "images/lina.jpg"
    ],
    [
        "name" => "Yousef Sami",
        "role" => "Tester",
        "specialty" => "Software Tester",
        "skills" => ["Manual Testing", "Selenium", "Bug Tracking"],
        "image_url" => "images/yousef.jpg"
    ]
];

function getCardColor(string $role): string
{
    return match ($role) {
        "Developer" => "#7c4dff",
        "Designer" => "#ff4081",
        "Manager" => "#00bfa5",
        "Analyst" => "#ff6d00",
        "Tester" => "#2979ff",
        default => "#757575"
    };
}

function renderCard(array $person): string
{
    $color = getCardColor($person["role"]);
    $name = htmlspecialchars($person["name"]);
    $role = htmlspecialchars($person["role"]);
    $specialty = htmlspecialchars($person["specialty"]);
    $imageUrl = htmlspecialchars($person["image_url"]);
    $skillsHtml = "";

    foreach ($person["skills"] as $skill) {
        $skillsHtml .= "<span>" . htmlspecialchars($skill) . "</span>";
    }

    return "
        <div class='card'>
            <div class='card-color-bar' style='background: {$color};'></div>
            <div class='card-body'>
                <img src='{$imageUrl}' alt='{$name}'>
                <h3>{$name}</h3>
                <div class='role' style='color: {$color}; background: {$color}22;'>{$role}</div>
                <div class='specialty'>{$specialty}</div>
                <div class='skills'>{$skillsHtml}</div>
            </div>
        </div>
    ";
}

$totalPeople = count($people);
$currentDate = date("F j, Y");
$searchQuery = trim($_GET["search"] ?? "");

if ($searchQuery !== "") {
    $people = array_filter($people, function (array $person) use ($searchQuery): bool {
        return stripos($person["name"], $searchQuery) !== false;
    });
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task 01 - Profile Card Generator - Sara Mousa</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #0f0f1a; color: #e0e0e0; line-height: 1.6; min-height: 100vh; }
        .header { background: linear-gradient(135deg, #1a1a2e, #2d1b3d); padding: 30px 20px; text-align: center; border-bottom: 3px solid #ce93d8; }
        .header h1 { font-size: 1.8rem; color: #fff; margin-bottom: 5px; }
        .header h1 span { color: #ce93d8; }
        .header p { color: #aaa; font-size: 0.95rem; }
        .container { max-width: 1100px; margin: 0 auto; padding: 35px 20px; }
        .stats { display: flex; justify-content: center; gap: 25px; margin-bottom: 28px; flex-wrap: wrap; }
        .stat-box { min-width: 190px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08); border-radius: 12px; padding: 15px 25px; text-align: center; }
        .stat-box .number { font-size: 1.7rem; font-weight: 800; color: #ce93d8; }
        .stat-box .label { font-size: 0.85rem; color: #888; }
        .search-form { display: flex; justify-content: center; gap: 10px; margin-bottom: 32px; flex-wrap: wrap; }
        .search-form input { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: #e0e0e0; padding: 12px 20px; border-radius: 30px; font-size: 1rem; width: 310px; outline: none; }
        .search-form input:focus { border-color: #ce93d8; }
        .search-form button, .reset-btn { background: #ce93d8; color: #1a1a2e; border: none; padding: 12px 23px; border-radius: 30px; font-size: 1rem; font-weight: 600; cursor: pointer; text-decoration: none; }
        .search-form button:hover, .reset-btn:hover { background: #e1bee7; }
        .cards-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 25px; }
        .card { background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.06); border-radius: 16px; overflow: hidden; transition: transform 0.3s, box-shadow 0.3s; }
        .card:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
        .card-color-bar { height: 5px; }
        .card-body { padding: 25px; text-align: center; }
        .card-body img { width: 90px; height: 90px; border-radius: 50%; object-fit: cover; margin-bottom: 15px; border: 3px solid rgba(255,255,255,0.12); }
        .card-body h3 { color: #fff; font-size: 1.2rem; margin-bottom: 6px; }
        .role { font-size: 0.82rem; font-weight: 700; padding: 4px 12px; border-radius: 20px; display: inline-block; margin-bottom: 10px; }
        .specialty { color: #d8d8e4; font-size: 0.95rem; font-weight: 600; margin-bottom: 13px; }
        .skills span { display: inline-block; color: #aaa; background: rgba(255,255,255,0.05); padding: 4px 10px; border-radius: 12px; margin: 3px; font-size: 0.78rem; }
        .no-results { grid-column: 1 / -1; text-align: center; padding: 50px 20px; color: #777; font-size: 1.1rem; }
        .footer { text-align: center; padding: 25px 20px; border-top: 1px solid rgba(255,255,255,0.05); color: #666; font-size: 0.9rem; }
        @media (max-width: 500px) { .search-form input { width: 100%; } .search-form button, .reset-btn { width: 100%; text-align: center; } .stat-box { width: 100%; } }
    </style>
</head>
<body>
<div class="header">
    <h1>Profile <span>Card Generator</span></h1>
    <p>Week 11 - Task 01: PHP Arrays, Functions & Loops</p>
    <p style="margin-top:6px;color:#ce93d8;font-weight:600;">Sara Mousa</p>
</div>
<div class="container">
    <div class="stats">
        <div class="stat-box">
            <div class="number"><?php echo $totalPeople; ?></div>
            <div class="label">Total People</div>
        </div>
        <div class="stat-box">
            <div class="number"><?php echo $currentDate; ?></div>
            <div class="label">Current Date</div>
        </div>
    </div>
    <form class="search-form" method="GET" action="">
        <input type="text" name="search" placeholder="Search by name..." value="<?php echo htmlspecialchars($searchQuery); ?>">
        <button type="submit">Search</button>
        <?php if ($searchQuery !== ""): ?>
            <a class="reset-btn" href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">Show All</a>
        <?php endif; ?>
    </form>
    <div class="cards-grid">
        <?php if (!empty($people)): ?>
            <?php foreach ($people as $person): ?>
                <?php echo renderCard($person); ?>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-results"><p>No matching people found.</p></div>
        <?php endif; ?>
    </div>
</div>
<div class="footer">Sara Mousa</div>
</body>
</html>
