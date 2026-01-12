<?php
include 'db_connect.php';

// Change this to match your user (for now assume one user)
$user_id = 'user_1';

// Step 1: Fetch main user details
$userQuery = "
  SELECT xp_points, current_level, total_time_spent, quizzes_correct, quizzes_total
  FROM user_details 
  WHERE user_id = '$user_id'
";
$userResult = $conn->query($userQuery);
$userData = $userResult && $userResult->num_rows > 0 ? $userResult->fetch_assoc() : [];

// Step 2: Compute quiz accuracy safely
$quizAccuracy = 0;
if (!empty($userData['quizzes_total']) && $userData['quizzes_total'] > 0) {
  $quizAccuracy = round(($userData['quizzes_correct'] / $userData['quizzes_total']) * 100, 2);
}

// Step 3: Fetch leaderboard rank
$rankQuery = "SELECT rank FROM leaderboards WHERE user_id = '$user_id'";
$rankResult = $conn->query($rankQuery);
$rankData = $rankResult && $rankResult->num_rows > 0 ? $rankResult->fetch_assoc() : ['rank' => '--'];

// Step 4: Fetch weak spots
$weakQuery = "SELECT weak_point FROM weak_spots WHERE user_id = '$user_id'";
$weakResult = $conn->query($weakQuery);
$weakSpots = [];
if ($weakResult && $weakResult->num_rows > 0) {
  while ($row = $weakResult->fetch_assoc()) {
    $weakSpots[] = $row['weak_point'];
  }
}

// Step 5: Fetch streak count
$streakQuery = "SELECT COUNT(*) AS streak FROM user_streak WHERE user_id = '$user_id' AND entry = 1";
$streakResult = $conn->query($streakQuery);
$streakData = $streakResult && $streakResult->num_rows > 0 ? $streakResult->fetch_assoc() : ['streak' => 0];

// Step 6: Fetch today's active time (requires user_activity table)
// Step 6: Fetch today's active time
$todayActivityQuery = "SELECT today_active_time FROM user_details WHERE user_id = '$user_id'";
$todayResult = $conn->query($todayActivityQuery);
$todayData = $todayResult && $todayResult->num_rows > 0 ? $todayResult->fetch_assoc() : ['today_active_time' => 0];


// ✅ Step 7: Fetch Top 3 users (rank 1, 2, 3) with name + XP
// ✅ Step 7: Fetch Top 3 users (rank 1, 2, 3)
$topUsersQuery = "
  SELECT l.rank, u.name, l.xp_points
FROM leaderboards l
JOIN user_details u ON l.user_id = u.user_id
ORDER BY l.rank ASC
LIMIT 3";
$topUsersResult = $conn->query($topUsersQuery);

// Create default placeholders
$top_user_1 = $top_user_2 = $top_user_3 = [
  'rank' => '--',
  'name' => '---',
  'xp' => 0
];

if ($topUsersResult && $topUsersResult->num_rows > 0) {
  $i = 1;
  while ($row = $topUsersResult->fetch_assoc()) {
    ${"top_user_" . $i} = [
      'rank' => $row['rank'],
      'name' => $row['name'],
      'xp' => $row['xp_points']
    ];
    $i++;
  }
}


// ✅ Final JSON response
$response = [
  "xp" => $userData['xp_points'] ?? 0,
  "level" => $userData['current_level'] ?? 0,
  "quiz_accuracy" => $quizAccuracy,
  "total_time" => $userData['total_time_spent'] ?? 0,
"today_active_time" => $todayData['today_active_time'] ?? 0,
  "rank" => $rankData['rank'] ?? '--',
  "streak" => $streakData['streak'] ?? 0,
  "weak_spots" => $weakSpots,
"top_user_1" => $top_user_1,
  "top_user_2" => $top_user_2,
  "top_user_3" => $top_user_3

];

header('Content-Type: application/json');
echo json_encode($response);
?>
