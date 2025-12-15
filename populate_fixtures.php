<?php
/**
 * Populate Fixtures Script
 * Adds sample match fixtures to the database
 * 
 * Usage: Visit http://localhost/football_website/populate_fixtures.php
 * 
 * Note: Safe to run multiple times - checks for duplicates before inserting
 *       A fixture is considered duplicate if home_team, away_team, match_date, and match_time match
 */
require __DIR__.'/dbconnect.php';

// Sample fixtures data array
// Each fixture contains: home_team, away_team, match_date, match_time, venue, competition, venue_type
$fixtures = [
    [
        'home_team' => 'East End Lions',
        'away_team' => 'Mighty Blackpool',
        'match_date' => '2025-11-28',
        'match_time' => '16:00:00',
        'venue' => 'Siaka Stevens Stadium',
        'competition' => 'Sierra Leone Premier League',
        'venue_type' => 'Home'
    ],
    [
        'home_team' => 'FC Kallon',
        'away_team' => 'East End Tigers',
        'match_date' => '2025-12-05',
        'match_time' => '16:00:00',
        'venue' => 'Siaka Stevens Stadium',
        'competition' => 'Sierra Leone Premier League',
        'venue_type' => 'Away'
    ],
    [
        'home_team' => 'Kamboi Eagles',
        'away_team' => 'Bo Rangers',
        'match_date' => '2025-12-12',
        'match_time' => '16:00:00',
        'venue' => 'Bo Stadium',
        'competition' => 'Sierra Leone Premier League',
        'venue_type' => 'Home'
    ],
    [
        'home_team' => 'Wusum Stars',
        'away_team' => 'Wilberforce Strikers',
        'match_date' => '2025-12-19',
        'match_time' => '16:00:00',
        'venue' => 'Wusum Stadium',
        'competition' => 'Sierra Leone Premier League',
        'venue_type' => 'Home'
    ],
    [
        'home_team' => 'Mighty Blackpool',
        'away_team' => 'FC Kallon',
        'match_date' => '2025-12-26',
        'match_time' => '16:00:00',
        'venue' => 'Siaka Stevens Stadium',
        'competition' => 'Sierra Leone Premier League',
        'venue_type' => 'Home'
    ],
    [
        'home_team' => 'Bo Rangers',
        'away_team' => 'East End Lions',
        'match_date' => '2026-01-02',
        'match_time' => '16:00:00',
        'venue' => 'Bo Stadium',
        'competition' => 'Sierra Leone Premier League',
        'venue_type' => 'Home'
    ],
    [
        'home_team' => 'Sierra Leone Police',
        'away_team' => 'Diamond Stars',
        'match_date' => '2026-01-09',
        'match_time' => '16:00:00',
        'venue' => 'Police Field',
        'competition' => 'Sierra Leone Premier League',
        'venue_type' => 'Home'
    ],
    [
        'home_team' => 'Old Edwardians',
        'away_team' => 'Kholifa Stars',
        'match_date' => '2026-01-16',
        'match_time' => '16:00:00',
        'venue' => 'Siaka Stevens Stadium',
        'competition' => 'Sierra Leone Premier League',
        'venue_type' => 'Home'
    ],
    [
        'home_team' => 'Bhantal FC',
        'away_team' => 'Bai Bureh Warriors',
        'match_date' => '2026-01-23',
        'match_time' => '16:00:00',
        'venue' => 'Siaka Stevens Stadium',
        'competition' => 'Sierra Leone Premier League',
        'venue_type' => 'Home'
    ],
    [
        'home_team' => 'Luawa FC',
        'away_team' => 'Lamboi FC',
        'match_date' => '2026-01-30',
        'match_time' => '16:00:00',
        'venue' => 'Siaka Stevens Stadium',
        'competition' => 'Sierra Leone Premier League',
        'venue_type' => 'Home'
    ],
    [
        'home_team' => 'Central Parade',
        'away_team' => 'Bhantal FC',
        'match_date' => '2026-02-06',
        'match_time' => '16:00:00',
        'venue' => 'Siaka Stevens Stadium',
        'competition' => 'Sierra Leone Premier League',
        'venue_type' => 'Home'
    ],
    [
        'home_team' => 'Bai Bureh Warriors',
        'away_team' => 'Luawa FC',
        'match_date' => '2026-02-13',
        'match_time' => '16:00:00',
        'venue' => 'Siaka Stevens Stadium',
        'competition' => 'Sierra Leone Premier League',
        'venue_type' => 'Home'
    ],
    [
        'home_team' => 'Lamboi FC',
        'away_team' => 'Central Parade',
        'match_date' => '2026-02-20',
        'match_time' => '16:00:00',
        'venue' => 'Siaka Stevens Stadium',
        'competition' => 'Sierra Leone Premier League',
        'venue_type' => 'Home'
    ],
    [
        'home_team' => 'East End Lions',
        'away_team' => 'Bhantal FC',
        'match_date' => '2026-02-27',
        'match_time' => '16:00:00',
        'venue' => 'Siaka Stevens Stadium',
        'competition' => 'Sierra Leone Premier League',
        'venue_type' => 'Home'
    ],
    [
        'home_team' => 'Mighty Blackpool',
        'away_team' => 'Bai Bureh Warriors',
        'match_date' => '2026-03-06',
        'match_time' => '16:00:00',
        'venue' => 'Siaka Stevens Stadium',
        'competition' => 'Sierra Leone Premier League',
        'venue_type' => 'Home'
    ],
    [
        'home_team' => 'FC Kallon',
        'away_team' => 'Luawa FC',
        'match_date' => '2026-03-13',
        'match_time' => '16:00:00',
        'venue' => 'Siaka Stevens Stadium',
        'competition' => 'Sierra Leone Premier League',
        'venue_type' => 'Home'
    ],
    [
        'home_team' => 'East End Tigers',
        'away_team' => 'Lamboi FC',
        'match_date' => '2026-03-20',
        'match_time' => '16:00:00',
        'venue' => 'Siaka Stevens Stadium',
        'competition' => 'Sierra Leone Premier League',
        'venue_type' => 'Home'
    ],
    [
        'home_team' => 'Kamboi Eagles',
        'away_team' => 'Central Parade',
        'match_date' => '2026-03-27',
        'match_time' => '16:00:00',
        'venue' => 'Bo Stadium',
        'competition' => 'Sierra Leone Premier League',
        'venue_type' => 'Home'
    ]
];

// SQL statement for checking duplicates
// A fixture is duplicate if home_team, away_team, match_date, and match_time match
$checkQuery = "SELECT id FROM fixtures WHERE home_team = ? AND away_team = ? AND match_date = ? AND match_time = ? LIMIT 1";
$checkStmt = mysqli_prepare($con, $checkQuery);

// Prepare SQL statement for inserting fixtures
// Using prepared statements to prevent SQL injection
$insertQuery = "INSERT INTO fixtures (home_team, away_team, match_date, match_time, venue, competition, venue_type) VALUES (?, ?, ?, ?, ?, ?, ?)";
$insertStmt = mysqli_prepare($con, $insertQuery);

// Counters for tracking results
$inserted = 0;      // New fixtures inserted
$skipped = 0;       // Duplicate fixtures skipped
$errors = 0;        // Errors encountered

// Loop through each fixture and insert into database
foreach ($fixtures as $fixture) {
    // Check if fixture already exists
    mysqli_stmt_bind_param($checkStmt, 'ssss', 
        $fixture['home_team'],
        $fixture['away_team'],
        $fixture['match_date'],
        $fixture['match_time']
    );
    mysqli_stmt_execute($checkStmt);
    $result = mysqli_stmt_get_result($checkStmt);
    
    // If fixture already exists, skip it
    if (mysqli_num_rows($result) > 0) {
        $skipped++;
        continue;
    }
    
    // Fixture doesn't exist, insert it
    mysqli_stmt_bind_param($insertStmt, 'sssssss', 
        $fixture['home_team'],
        $fixture['away_team'],
        $fixture['match_date'],
        $fixture['match_time'],
        $fixture['venue'],
        $fixture['competition'],
        $fixture['venue_type']
    );
    
    // Execute insert and increment counter on success
    if (mysqli_stmt_execute($insertStmt)) {
        $inserted++;
    } else {
        $errors++;
    }
}

// Close prepared statements
mysqli_stmt_close($checkStmt);
mysqli_stmt_close($insertStmt);

// Output results with HTML formatting
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Populate Fixtures - Results</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .result-box {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        h2 {
            color: #1D7ED8;
            margin-top: 0;
        }
        .stat {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        .stat:last-child {
            border-bottom: none;
        }
        .success { color: #10b981; }
        .warning { color: #f59e0b; }
        .error { color: #ef4444; }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #1D7ED8;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="result-box">
        <h2>Fixture Population Results</h2>
        <div class="stat">
            <strong>New fixtures inserted:</strong> 
            <span class="success"><?php echo $inserted; ?></span>
        </div>
        <div class="stat">
            <strong>Duplicate fixtures skipped:</strong> 
            <span class="warning"><?php echo $skipped; ?></span>
        </div>
        <?php if ($errors > 0): ?>
        <div class="stat">
            <strong>Errors encountered:</strong> 
            <span class="error"><?php echo $errors; ?></span>
        </div>
        <?php endif; ?>
        <div class="stat">
            <strong>Total fixtures processed:</strong> 
            <?php echo count($fixtures); ?>
        </div>
        <a href="/football_website/fixtures.php" class="back-link">← View Fixtures</a>
    </div>
</body>
</html>
<?php

// Close database connection
mysqli_close($con);
?>

