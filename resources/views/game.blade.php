<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>○×ゲーム</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #fff;
        }

        h1 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            text-shadow: 0 0 20px rgba(255, 255, 255, 0.3);
        }

        .status {
            font-size: 1.3rem;
            margin-bottom: 1.5rem;
            min-height: 2rem;
            transition: all 0.3s ease;
        }

        .status.winner {
            color: #ffd700;
            font-weight: bold;
            text-shadow: 0 0 15px rgba(255, 215, 0, 0.5);
        }

        .board {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            padding: 8px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            backdrop-filter: blur(10px);
        }

        .cell {
            width: 110px;
            height: 110px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            font-weight: bold;
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.2s ease;
            user-select: none;
        }

        .cell:hover:not(.taken) {
            background: rgba(255, 255, 255, 0.15);
            transform: scale(1.05);
        }

        .cell.taken {
            cursor: default;
        }

        .cell.o {
            color: #00d4ff;
            text-shadow: 0 0 20px rgba(0, 212, 255, 0.5);
        }

        .cell.x {
            color: #ff6b6b;
            text-shadow: 0 0 20px rgba(255, 107, 107, 0.5);
        }

        .cell.win {
            background: rgba(255, 215, 0, 0.2);
            border-color: #ffd700;
            animation: pulse 0.6s ease-in-out infinite alternate;
        }

        @keyframes pulse {
            from { transform: scale(1); }
            to { transform: scale(1.08); }
        }

        .controls {
            margin-top: 1.5rem;
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        button {
            padding: 0.7rem 1.8rem;
            font-size: 1rem;
            font-weight: 600;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            cursor: pointer;
            transition: all 0.2s ease;
            backdrop-filter: blur(5px);
        }

        button:hover {
            background: rgba(255, 255, 255, 0.25);
            border-color: rgba(255, 255, 255, 0.5);
            transform: translateY(-2px);
        }

        .score {
            margin-top: 1.5rem;
            display: flex;
            gap: 2rem;
            font-size: 1.1rem;
        }

        .score span {
            padding: 0.4rem 1rem;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.08);
        }

        .score .o-score {
            color: #00d4ff;
        }

        .score .x-score {
            color: #ff6b6b;
        }

        .mode-toggle {
            font-size: 0.9rem;
            padding: 0.5rem 1.2rem;
        }
    </style>
</head>
<body>
    <h1>○×ゲーム</h1>
    <div class="status" id="status">○ のターン</div>
    <div class="board" id="board"></div>
    <div class="score">
        <span class="o-score">○: <strong id="scoreO">0</strong></span>
        <span class="x-score">×: <strong id="scoreX">0</strong></span>
        <span>引分: <strong id="scoreDraw">0</strong></span>
    </div>
    <div class="controls">
        <button onclick="resetGame()">リセット</button>
        <button class="mode-toggle" onclick="toggleMode()" id="modeBtn">モード: 対CPU</button>
    </div>

    <script>
        const WINNING_LINES = [
            [0, 1, 2], [3, 4, 5], [6, 7, 8],
            [0, 3, 6], [1, 4, 7], [2, 5, 8],
            [0, 4, 8], [2, 4, 6],
        ];

        let board = Array(9).fill(null);
        let currentPlayer = 'o';
        let gameOver = false;
        let vsCpu = true;
        let scores = { o: 0, x: 0, draw: 0 };

        function createBoard() {
            const boardEl = document.getElementById('board');
            boardEl.innerHTML = '';
            for (let i = 0; i < 9; i++) {
                const cell = document.createElement('div');
                cell.className = 'cell';
                cell.dataset.index = i;
                cell.addEventListener('click', () => handleClick(i));
                boardEl.appendChild(cell);
            }
        }

        function handleClick(index) {
            if (board[index] || gameOver) return;
            if (vsCpu && currentPlayer === 'x') return;

            makeMove(index);

            if (vsCpu && !gameOver && currentPlayer === 'x') {
                setTimeout(cpuMove, 300);
            }
        }

        function makeMove(index) {
            board[index] = currentPlayer;
            const cells = document.querySelectorAll('.cell');
            const cell = cells[index];
            cell.textContent = currentPlayer === 'o' ? '○' : '×';
            cell.classList.add('taken', currentPlayer);

            const winLine = checkWinner();
            if (winLine) {
                gameOver = true;
                const symbol = currentPlayer === 'o' ? '○' : '×';
                updateStatus(symbol + ' の勝ち！', true);
                scores[currentPlayer]++;
                updateScores();
                highlightWin(winLine);
                return;
            }

            if (board.every(cell => cell !== null)) {
                gameOver = true;
                updateStatus('引き分け！', false);
                scores.draw++;
                updateScores();
                return;
            }

            currentPlayer = currentPlayer === 'o' ? 'x' : 'o';
            const nextSymbol = currentPlayer === 'o' ? '○' : '×';
            updateStatus(nextSymbol + ' のターン');
        }

        function checkWinner() {
            for (const line of WINNING_LINES) {
                const [a, b, c] = line;
                if (board[a] && board[a] === board[b] && board[a] === board[c]) {
                    return line;
                }
            }
            return null;
        }

        function highlightWin(line) {
            const cells = document.querySelectorAll('.cell');
            line.forEach(i => cells[i].classList.add('win'));
        }

        function cpuMove() {
            const move = findBestMove();
            if (move !== -1) {
                makeMove(move);
            }
        }

        function findBestMove() {
            // 勝てる手があればそこに打つ
            for (const line of WINNING_LINES) {
                const move = findWinningMove(line, 'x');
                if (move !== -1) return move;
            }

            // 相手が勝つ手をブロック
            for (const line of WINNING_LINES) {
                const move = findWinningMove(line, 'o');
                if (move !== -1) return move;
            }

            // 中央が空いていれば取る
            if (!board[4]) return 4;

            // 角を取る
            const corners = [0, 2, 6, 8].filter(i => !board[i]);
            if (corners.length > 0) {
                return corners[Math.floor(Math.random() * corners.length)];
            }

            // 残りの空きマス
            const empty = board.map((v, i) => v === null ? i : -1).filter(i => i !== -1);
            return empty.length > 0 ? empty[Math.floor(Math.random() * empty.length)] : -1;
        }

        function findWinningMove(line, player) {
            const [a, b, c] = line;
            const values = [board[a], board[b], board[c]];
            const playerCount = values.filter(v => v === player).length;
            const nullCount = values.filter(v => v === null).length;

            if (playerCount === 2 && nullCount === 1) {
                return [a, b, c][values.indexOf(null)];
            }
            return -1;
        }

        function updateStatus(text, isWinner = false) {
            const statusEl = document.getElementById('status');
            statusEl.textContent = text;
            statusEl.className = 'status' + (isWinner ? ' winner' : '');
        }

        function updateScores() {
            document.getElementById('scoreO').textContent = scores.o;
            document.getElementById('scoreX').textContent = scores.x;
            document.getElementById('scoreDraw').textContent = scores.draw;
        }

        function resetGame() {
            board = Array(9).fill(null);
            currentPlayer = 'o';
            gameOver = false;
            updateStatus('○ のターン');
            createBoard();
        }

        function toggleMode() {
            vsCpu = !vsCpu;
            document.getElementById('modeBtn').textContent = 'モード: ' + (vsCpu ? '対CPU' : '対人');
            scores = { o: 0, x: 0, draw: 0 };
            updateScores();
            resetGame();
        }

        createBoard();
    </script>
</body>
</html>
