<?php
// Question 3: TicTacToe Challenge
// Logic handled via PHP, Data stored in MySQL

session_start();

// Database Connection
 $conn = new mysqli("localhost", "root", "mhlongo29", "HSYD300_Assessment");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// --- GAME LOGIC FUNCTIONS ---

function getBoard() {
    // Returns a 3x3 array (0=empty, 1=Player, 2=Computer)
    return isset($_SESSION['board']) ? $_SESSION['board'] : [
        [0, 0, 0], [0, 0, 0], [0, 0, 0]
    ];
}

function resetGame() {
    $_SESSION['board'] = [
        [0, 0, 0], [0, 0, 0], [0, 0, 0]
    ];
    $_SESSION['game_id'] = time(); // Unique ID for this session
    $_SESSION['move_num'] = 1;
    $_SESSION['game_over'] = false;
    $_SESSION['winner'] = null;
}

function checkWin($board, $player) {
    // Check Rows, Columns, Diagonals
    for ($i = 0; $i < 3; $i++) {
        if ($board[$i][0] == $player && $board[$i][1] == $player && $board[$i][2] == $player) return true;
        if ($board[0][$i] == $player && $board[1][$i] == $player && $board[2][$i] == $player) return true;
    }
    if ($board[0][0] == $player && $board[1][1] == $player && $board[2][2] == $player) return true;
    if ($board[0][2] == $player && $board[1][1] == $player && $board[2][0] == $player) return true;
    return false;
}

function isBoardFull($board) {
    foreach ($board as $row) {
        if (in_array(0, $row)) return false;
    }
    return true;
}

function saveMove($conn, $game_id, $move_num, $player_type, $mark, $x, $y, $is_win) {
    $stmt = $conn->prepare("INSERT INTO tictactoe_moves (game_id, move_number, player_type, mark, position_x, position_y, is_winning_move) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $win_int = $is_win ? 1 : 0;
    $stmt->bind_param("iissiii", $game_id, $move_num, $player_type, $mark, $x, $y, $win_int);
    $stmt->execute();
}

// --- MAIN EXECUTION ---

// Initialize or Reset Game
if (!isset($_SESSION['board']) || isset($_POST['reset'])) {
    resetGame();
}

 $board = getBoard();
 $msg = "";

// Handle Player Move
if (isset($_POST['move']) && !$_SESSION['game_over']) {
    $pos = explode("-", $_POST['move']); // e.g., "0-1"
    $r = $pos[0];
    $c = $pos[1];

    if ($board[$r][$c] == 0) {
        // 1. Player Move (X = 1)
        $board[$r][$c] = 1;
        $is_win = checkWin($board, 1);
        saveMove($conn, $_SESSION['game_id'], $_SESSION['move_num'], "Human", "X", $r, $c, $is_win);
        $_SESSION['move_num']++;
        
        if ($is_win) {
            $_SESSION['game_over'] = true;
            $_SESSION['winner'] = "You Won!";
        } elseif (isBoardFull($board)) {
            $_SESSION['game_over'] = true;
            $_SESSION['winner'] = "It's a Draw!";
        } else {
            // 2. Computer Move (O = 2)
            // Simple AI: Find first empty spot (can be upgraded to random or minimax)
            $moved = false;
            for ($i = 0; $i < 3; $i++) {
                for ($j = 0; $j < 3; $j++) {
                    if ($board[$i][$j] == 0) {
                        $board[$i][$j] = 2;
                        $moved = true;
                        
                        $is_win_comp = checkWin($board, 2);
                        saveMove($conn, $_SESSION['game_id'], $_SESSION['move_num'], "Computer", "O", $i, $j, $is_win_comp);
                        $_SESSION['move_num']++;

                        if ($is_win_comp) {
                            $_SESSION['game_over'] = true;
                            $_SESSION['winner'] = "Computer Wins!";
                        }
                        break 2; // Break both loops
                    }
                }
            }
            
            if (!$moved && !isset($_SESSION['winner'])) {
                $_SESSION['game_over'] = true;
                $_SESSION['winner'] = "It's a Draw!";
            }
        }
        
        // Save board state to session
        $_SESSION['board'] = $board;
    }
}

// Load History for display
 $history_result = $conn->query("SELECT * FROM tictactoe_moves WHERE game_id = " . $_SESSION['game_id'] . " ORDER BY move_number ASC");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Q3: TicTacToe Challenge</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .cell {
            width: 100px; height: 100px; font-size: 3rem;
            text-align: center; vertical-align: middle;
            border: 1px solid #333; cursor: pointer; background: #fff;
        }
        .cell:hover { background: #f0f0f0; }
        .x-text { color: blue; font-weight: bold; }
        .o-text { color: red; font-weight: bold; }
    </style>
</head>
<body class="container mt-5 text-center">
    <a href="../MathMentor/index.php" class="btn btn-secondary mb-3">&laquo; Back to Dashboard</a>
    
    <h1>TicTacToe Challenge</h1>
    <p>Player (X) vs Computer (O)</p>

    <div class="d-flex justify-content-center gap-5 align-items-start">
        <!-- Game Board -->
        <div>
            <?php if (isset($_SESSION['winner'])): ?>
                <div class="alert alert-info mb-3"><?= $_SESSION['winner'] ?></div>
            <?php endif; ?>

            <form method="POST">
                <table class="table-borderless mx-auto">
                    <?php for($r=0; $r<3; $r++): ?>
                    <tr>
                        <?php for($c=0; $c<3; $c++): 
                            $val = $board[$r][$c];
                            $mark = $val == 1 ? 'X' : ($val == 2 ? 'O' : '');
                            $class = $val == 1 ? 'x-text' : ($val == 2 ? 'o-text' : '');
                        ?>
                        <td class="cell <?= $class ?>">
                            <?php if ($val == 0 && !$_SESSION['game_over']): ?>
                                <button type="submit" name="move" value="<?= "$r-$c" ?>" class="btn btn-light w-100 h-100"></button>
                            <?php else: ?>
                                <?= $mark ?>
                            <?php endif; ?>
                        </td>
                        <?php endfor; ?>
                    </tr>
                    <?php endfor; ?>
                </table>
                
                <button type="submit" name="reset" class="btn btn-primary mt-3">New Game</button>
            </form>
        </div>

        <!-- Move History -->
        <div style="width: 300px;">
            <h4>Move History (Game ID: <?= $_SESSION['game_id'] ?>)</h4>
            <table class="table table-sm table-bordered">
                <thead><tr><th>#</th><th>Player</th><th>Pos (X,Y)</th><th>Win?</th></tr></thead>
                <tbody>
                    <?php if($history_result && $history_result->num_rows > 0): ?>
                        <?php while($row = $history_result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['move_number'] ?></td>
                            <td><?= $row['player_type'] ?> (<?= $row['mark'] ?>)</td>
                            <td><?= $row['position_x'] ?>, <?= $row['position_y'] ?></td>
                            <td><?= $row['is_winning_move'] ? 'Yes!' : '' ?></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>