<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Word Connect - Link Letters, Form Words</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/game.css">
    <style>
        /* 首页信息区域样式 */
        .info-section {
            max-width: 500px;
            margin: 0 auto;
            padding: 20px;
        }

        .info-card {
            background: rgba(255,255,255,0.95);
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }

        .info-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .info-card-header h2 {
            font-size: 1.2rem;
            color: #333;
            font-weight: 700;
        }

        .progress-section {
            margin-bottom: 0;
        }

        .progress-label {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            color: #666;
            font-weight: 600;
        }

        .progress-bar {
            height: 10px;
            background: #e0e0e0;
            border-radius: 5px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #667eea, #764ba2);
            border-radius: 5px;
            transition: width 0.5s ease;
        }

        .stats {
            display: flex;
            justify-content: space-around;
        }

        .stat-item {
            text-align: center;
        }

        .stat-value {
            font-size: 1.5rem;
            font-weight: 800;
            color: #667eea;
        }

        .stat-label {
            font-size: 0.8rem;
            color: #888;
            margin-top: 3px;
        }

        .btn-select-level {
            display: block;
            width: 100%;
            padding: 15px;
            font-size: 1rem;
            font-weight: 700;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }

        .btn-select-level:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
        }

        .footer {
            text-align: center;
            padding: 20px;
            color: rgba(255,255,255,0.7);
            font-size: 0.9rem;
        }

        /* 关卡选择弹窗 */
        .level-select-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.7);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .level-select-modal.active {
            display: flex;
        }

        .modal-content {
            background: #fff;
            border-radius: 24px;
            padding: 30px;
            max-width: 450px;
            width: 100%;
            max-height: 80vh;
            overflow-y: auto;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .modal-header h2 {
            color: #333;
            font-size: 1.5rem;
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 1.8rem;
            cursor: pointer;
            color: #999;
            padding: 5px;
        }

        .close-btn:hover {
            color: #333;
        }

        .level-input-group {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .level-input-group input {
            flex: 1;
            padding: 15px;
            font-size: 1.1rem;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            text-align: center;
            font-weight: 600;
        }

        .level-input-group input:focus {
            outline: none;
            border-color: #667eea;
        }

        .level-input-group button {
            padding: 15px 25px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .level-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 10px;
            margin-top: 20px;
        }

        .level-btn {
            aspect-ratio: 1;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .level-btn.completed {
            background: linear-gradient(135deg, #4CAF50, #45a049);
            color: #fff;
        }

        .level-btn.current {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .level-btn.locked {
            background: #e0e0e0;
            color: #999;
        }

        .level-btn:hover:not(.locked) {
            transform: scale(1.1);
        }

        .page-nav {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            margin-top: 20px;
        }

        .page-nav button {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            background: #f0f0f0;
            cursor: pointer;
            font-weight: 600;
        }

        .page-nav button:hover:not(:disabled) {
            background: #e0e0e0;
        }

        .page-nav button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .page-nav span {
            font-weight: 600;
            color: #666;
        }

        @media (max-width: 480px) {
            .level-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }
    </style>
</head>
<body>
    <!-- 游戏区域 -->
    <div class="header">
        <div class="level-info" style="margin-left: auto; margin-right: auto;">
            <h1>Level <span id="levelNum">1</span></h1>
            <p id="levelDifficulty">Easy</p>
        </div>
        <button class="hint-btn" onclick="useHint()">
            <span>💡</span>
            <span class="hint-count" id="hintCount">3</span>
        </button>
    </div>

    <div class="game-container">
        <div class="words-area">
            <div class="words-grid" id="wordsGrid"></div>
        </div>

        <div class="bonus-area">
            <div class="bonus-label">Bonus Words</div>
            <div class="bonus-words" id="bonusCount">0 / ?</div>
        </div>

        <div class="current-word">
            <div class="current-word-text" id="currentWord"></div>
        </div>

        <div class="wheel-area">
            <div class="letter-wheel" id="letterWheel">
                <div class="wheel-bg"></div>
                <canvas class="line-canvas" id="lineCanvas"></canvas>
            </div>
        </div>

        <div class="action-buttons">
            <button class="action-btn shuffle" onclick="shuffleLetters()">🔀 Shuffle</button>
            <button class="action-btn submit" onclick="submitWord()">✓ Submit</button>
            <button class="action-btn" onclick="clearSelection()">✕ Clear</button>
        </div>
    </div>

    <!-- 首页信息区域 -->
    <div class="info-section">
        <div class="info-card">
            <div class="info-card-header">
                <h2>🎮 Progress</h2>
            </div>
            <div class="progress-section">
                <div class="progress-label">
                    <span>Total Progress</span>
                    <span id="progressText">0 / 10000</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" id="progressFill" style="width: 0%"></div>
                </div>
            </div>
        </div>

        <div class="info-card">
            <div class="stats">
                <div class="stat-item">
                    <div class="stat-value" id="completedLevels">0</div>
                    <div class="stat-label">Levels Done</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value" id="totalWords">0</div>
                    <div class="stat-label">Words Found</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value" id="totalHints">3</div>
                    <div class="stat-label">Hints Left</div>
                </div>
            </div>
        </div>

        <button class="btn-select-level" onclick="openLevelSelect()">📋 Select Level</button>

        <div class="footer">
            <p>🔤 Word Connect - 10,000 Levels to Challenge!</p>
        </div>
    </div>

    <!-- 成功弹窗 -->
    <div class="success-modal" id="successModal">
        <div class="success-content">
            <div class="success-icon">🎉</div>
            <div class="success-title">Congratulations!</div>
            <div class="success-subtitle">You completed Level <span id="completedLevel">1</span></div>
            <div class="success-stats">
                <div class="success-stat">
                    <div class="success-stat-value" id="foundWordsCount">0</div>
                    <div class="success-stat-label">Words Found</div>
                </div>
                <div class="success-stat">
                    <div class="success-stat-value" id="bonusWordsCount">0</div>
                    <div class="success-stat-label">Bonus Words</div>
                </div>
            </div>
            <button class="success-btn" onclick="nextLevel()">Next Level →</button>
        </div>
    </div>

    <!-- 消息提示 -->
    <div class="toast" id="toast"></div>

    <!-- 关卡选择弹窗 -->
    <div class="level-select-modal" id="levelModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Select Level</h2>
                <button class="close-btn" onclick="closeLevelSelect()">&times;</button>
            </div>

            <div class="level-input-group">
                <input type="number" id="levelInput" placeholder="Enter level (1-10000)" min="1" max="10000">
                <button onclick="goToLevel()">Go</button>
            </div>

            <div class="level-grid" id="levelGrid"></div>

            <div class="page-nav">
                <button id="prevPage" onclick="changePage(-1)">Prev</button>
                <span id="pageInfo">1 / 400</span>
                <button id="nextPage" onclick="changePage(1)">Next</button>
            </div>
        </div>
    </div>

    <script src="js/words.js"></script>
    <script src="js/levels.js"></script>
    <script>
        // 游戏主逻辑
        class WordConnectGame {
            constructor() {
                this.currentLevel = 1;
                this.levelData = null;
                this.selectedLetters = [];
                this.selectedButtons = [];
                this.foundWords = [];
                this.foundBonusWords = [];
                this.letterPositions = [];
                this.isDragging = false;
                this.hasMoved = false;
                this.startTarget = null;
                this.canvas = null;
                this.ctx = null;
                
                this.init();
            }

            init() {
                // 获取URL参数中的关卡号，或从本地存储获取
                const urlParams = new URLSearchParams(window.location.search);
                const urlLevel = urlParams.get('level');
                
                if (urlLevel) {
                    this.currentLevel = parseInt(urlLevel);
                } else {
                    const data = this.getGameData();
                    this.currentLevel = data.currentLevel || 1;
                }
                
                // 确保关卡号在有效范围内
                if (this.currentLevel < 1) this.currentLevel = 1;
                if (this.currentLevel > 10000) this.currentLevel = 10000;

                // 初始化画布
                this.canvas = document.getElementById('lineCanvas');
                this.ctx = this.canvas.getContext('2d');
                this.resizeCanvas();

                // 加载游戏数据
                this.loadGameData();
                
                // 生成关卡
                this.loadLevel(this.currentLevel);

                // 绑定事件
                this.bindEvents();
                
                // 更新首页信息
                this.updateHomeInfo();
            }

            // 加载本地存储的游戏数据
            loadGameData() {
                const data = localStorage.getItem('wordConnectData');
                if (data) {
                    const parsed = JSON.parse(data);
                    document.getElementById('hintCount').textContent = parsed.hints || 3;
                }
            }

            // 保存游戏数据
            saveGameData() {
                const data = this.getGameData();
                localStorage.setItem('wordConnectData', JSON.stringify(data));
            }

            getGameData() {
                const stored = localStorage.getItem('wordConnectData');
                if (stored) {
                    return JSON.parse(stored);
                }
                return {
                    currentLevel: 1,
                    completedLevels: [],
                    totalWords: 0,
                    hints: 3,
                    lastPlayed: null
                };
            }

            // 加载关卡
            loadLevel(levelNum) {
                this.currentLevel = levelNum;
                this.levelData = levelGenerator.generateLevel(levelNum);
                this.selectedLetters = [];
                this.selectedButtons = [];
                this.foundWords = [];
                this.foundBonusWords = [];

                // 加载已保存的进度
                this.loadLevelProgress();

                // 更新UI
                document.getElementById('levelNum').textContent = levelNum;
                document.getElementById('levelDifficulty').textContent = this.levelData.difficulty;

                // 渲染游戏
                this.renderWordsGrid();
                this.renderLetterWheel();
                this.updateBonusCount();
                this.clearCanvas();
                
                // 更新URL（不刷新页面）
                const newUrl = window.location.pathname + '?level=' + levelNum;
                window.history.replaceState({level: levelNum}, '', newUrl);
            }

            // 加载关卡进度
            loadLevelProgress() {
                const key = `level_${this.currentLevel}_progress`;
                const progress = localStorage.getItem(key);
                if (progress) {
                    const data = JSON.parse(progress);
                    this.foundWords = data.foundWords || [];
                    this.foundBonusWords = data.foundBonusWords || [];
                }
            }

            // 保存关卡进度
            saveLevelProgress() {
                const key = `level_${this.currentLevel}_progress`;
                localStorage.setItem(key, JSON.stringify({
                    foundWords: this.foundWords,
                    foundBonusWords: this.foundBonusWords
                }));
            }

            // 渲染单词网格
            renderWordsGrid() {
                const grid = document.getElementById('wordsGrid');
                grid.innerHTML = '';

                this.levelData.targetWords.forEach((word, wordIndex) => {
                    const row = document.createElement('div');
                    row.className = 'word-row';
                    row.dataset.word = word;

                    for (let i = 0; i < word.length; i++) {
                        const cell = document.createElement('div');
                        cell.className = 'word-cell';
                        cell.dataset.wordIndex = wordIndex;
                        cell.dataset.letterIndex = i;

                        if (this.foundWords.includes(word)) {
                            cell.textContent = word[i];
                            cell.classList.add('revealed');
                        }

                        row.appendChild(cell);
                    }

                    grid.appendChild(row);
                });
            }

            // 渲染字母转盘
            renderLetterWheel() {
                const wheel = document.getElementById('letterWheel');
                
                // 移除旧的字母按钮
                wheel.querySelectorAll('.letter-btn').forEach(btn => btn.remove());

                const letters = this.levelData.letters;
                const count = letters.length;
                const radius = 95;
                const centerX = 140;
                const centerY = 140;

                this.letterPositions = [];

                letters.forEach((letter, index) => {
                    const angle = (index / count) * 2 * Math.PI - Math.PI / 2;
                    const x = centerX + radius * Math.cos(angle) - 30;
                    const y = centerY + radius * Math.sin(angle) - 30;

                    const btn = document.createElement('button');
                    btn.className = 'letter-btn';
                    btn.textContent = letter;
                    btn.style.left = `${x}px`;
                    btn.style.top = `${y}px`;
                    btn.dataset.index = index;
                    btn.dataset.letter = letter;

                    this.letterPositions.push({
                        x: centerX + radius * Math.cos(angle),
                        y: centerY + radius * Math.sin(angle),
                        letter: letter
                    });

                    wheel.appendChild(btn);
                });

                this.resizeCanvas();
            }

            // 调整画布大小
            resizeCanvas() {
                const wheel = document.getElementById('letterWheel');
                this.canvas.width = wheel.offsetWidth || 280;
                this.canvas.height = wheel.offsetHeight || 280;
            }

            // 绑定事件
            bindEvents() {
                const wheel = document.getElementById('letterWheel');

                // 鼠标事件
                wheel.addEventListener('mousedown', (e) => this.handleStart(e));
                document.addEventListener('mousemove', (e) => this.handleMove(e));
                document.addEventListener('mouseup', (e) => this.handleEnd(e));

                // 触摸事件
                wheel.addEventListener('touchstart', (e) => this.handleStart(e), { passive: false });
                document.addEventListener('touchmove', (e) => this.handleMove(e), { passive: false });
                document.addEventListener('touchend', (e) => this.handleEnd(e));

                // 窗口大小变化
                window.addEventListener('resize', () => this.resizeCanvas());
            }

            // 处理开始选择
            handleStart(e) {
                const target = e.target;
                
                if (target.classList.contains('letter-btn')) {
                    e.preventDefault();
                    this.isDragging = true;
                    this.hasMoved = false;
                    this.startTarget = target;
                    
                    if (this.selectedButtons.includes(target)) {
                        return;
                    }
                    
                    this.selectLetter(target);
                }
            }

            // 处理移动
            handleMove(e) {
                if (!this.isDragging) return;

                let clientX, clientY;
                if (e.touches && e.touches.length > 0) {
                    e.preventDefault();
                    clientX = e.touches[0].clientX;
                    clientY = e.touches[0].clientY;
                } else {
                    clientX = e.clientX;
                    clientY = e.clientY;
                }

                const element = document.elementFromPoint(clientX, clientY);
                if (element && element.classList.contains('letter-btn')) {
                    if (!this.selectedButtons.includes(element)) {
                        this.hasMoved = true;
                        this.selectLetter(element);
                    } else if (this.selectedButtons.length > 1 && 
                               this.selectedButtons[this.selectedButtons.length - 2] === element) {
                        this.hasMoved = true;
                        this.deselectLastLetter();
                    }
                }

                this.drawLines(clientX, clientY);
            }

            // 处理结束选择
            handleEnd(e) {
                if (!this.isDragging) return;
                this.isDragging = false;

                if (this.hasMoved) {
                    this.checkWord();
                    this.clearSelection();
                }
                
                this.clearCanvas();
                if (this.selectedButtons.length > 0) {
                    this.drawLines();
                }
            }

            // 选择字母
            selectLetter(btn) {
                btn.classList.add('selected');
                this.selectedButtons.push(btn);
                this.selectedLetters.push(btn.dataset.letter);
                this.updateCurrentWord();
                this.drawLines();
            }

            // 取消选择最后一个字母
            deselectLastLetter() {
                const btn = this.selectedButtons.pop();
                btn.classList.remove('selected');
                this.selectedLetters.pop();
                this.updateCurrentWord();
                this.drawLines();
            }

            // 更新当前单词显示
            updateCurrentWord() {
                document.getElementById('currentWord').textContent = this.selectedLetters.join('');
            }

            // 绘制连线
            drawLines(mouseX, mouseY) {
                this.clearCanvas();

                if (this.selectedButtons.length === 0) return;

                this.ctx.strokeStyle = 'rgba(102, 126, 234, 0.8)';
                this.ctx.lineWidth = 4;
                this.ctx.lineCap = 'round';
                this.ctx.lineJoin = 'round';

                this.ctx.beginPath();

                const firstBtn = this.selectedButtons[0];
                const firstIndex = parseInt(firstBtn.dataset.index);
                let startX = this.letterPositions[firstIndex].x;
                let startY = this.letterPositions[firstIndex].y;

                this.ctx.moveTo(startX, startY);

                for (let i = 1; i < this.selectedButtons.length; i++) {
                    const btn = this.selectedButtons[i];
                    const index = parseInt(btn.dataset.index);
                    const pos = this.letterPositions[index];
                    this.ctx.lineTo(pos.x, pos.y);
                }

                if (this.isDragging && mouseX !== undefined) {
                    const rect = this.canvas.getBoundingClientRect();
                    const x = mouseX - rect.left;
                    const y = mouseY - rect.top;
                    this.ctx.lineTo(x, y);
                }

                this.ctx.stroke();
            }

            // 清除画布
            clearCanvas() {
                this.ctx.clearRect(0, 0, this.canvas.width, this.canvas.height);
            }

            // 清除选择
            clearSelection() {
                this.selectedButtons.forEach(btn => btn.classList.remove('selected'));
                this.selectedButtons = [];
                this.selectedLetters = [];
                this.updateCurrentWord();
                this.clearCanvas();
            }

            // 检查单词
            checkWord() {
                const word = this.selectedLetters.join('');
                
                if (word.length < 3) return;

                if (this.levelData.targetWords.includes(word)) {
                    if (!this.foundWords.includes(word)) {
                        this.foundWords.push(word);
                        this.revealWord(word);
                        this.showToast('Correct!', 'success');
                        this.saveLevelProgress();
                        this.updateGameStats();

                        if (this.foundWords.length === this.levelData.targetWords.length) {
                            setTimeout(() => this.showSuccess(), 500);
                        }
                    } else {
                        this.showToast('Already found', 'error');
                    }
                }
                else if (this.levelData.bonusWords.includes(word)) {
                    if (!this.foundBonusWords.includes(word)) {
                        this.foundBonusWords.push(word);
                        this.showToast(`Bonus: ${word}`, 'bonus');
                        this.updateBonusCount();
                        this.saveLevelProgress();
                        this.updateGameStats();
                    } else {
                        this.showToast('Already found', 'error');
                    }
                }
                else if (isValidWord(word)) {
                    this.showToast('Not in target list', 'error');
                }
                else {
                    this.showToast('Invalid word', 'error');
                }
            }

            // 显示单词
            revealWord(word) {
                const rows = document.querySelectorAll('.word-row');
                rows.forEach(row => {
                    if (row.dataset.word === word) {
                        const cells = row.querySelectorAll('.word-cell');
                        cells.forEach((cell, i) => {
                            setTimeout(() => {
                                cell.textContent = word[i];
                                cell.classList.add('revealed');
                            }, i * 100);
                        });
                    }
                });
            }

            // 更新额外单词计数
            updateBonusCount() {
                const total = this.levelData.bonusWords.length;
                const found = this.foundBonusWords.length;
                document.getElementById('bonusCount').textContent = `${found} / ${total}`;
            }

            // 更新游戏统计
            updateGameStats() {
                const data = this.getGameData();
                data.totalWords = (data.totalWords || 0) + 1;
                localStorage.setItem('wordConnectData', JSON.stringify(data));
                this.updateHomeInfo();
            }

            // 显示提示消息
            showToast(message, type = '') {
                const toast = document.getElementById('toast');
                toast.textContent = message;
                toast.className = 'toast show ' + type;

                setTimeout(() => {
                    toast.classList.remove('show');
                }, 1500);
            }

            // 显示成功弹窗
            showSuccess() {
                const data = this.getGameData();
                if (!data.completedLevels.includes(this.currentLevel)) {
                    data.completedLevels.push(this.currentLevel);
                }
                data.currentLevel = Math.min(this.currentLevel + 1, 10000);
                data.lastPlayed = new Date().toISOString();
                localStorage.setItem('wordConnectData', JSON.stringify(data));

                localStorage.removeItem(`level_${this.currentLevel}_progress`);

                document.getElementById('completedLevel').textContent = this.currentLevel;
                document.getElementById('foundWordsCount').textContent = this.foundWords.length;
                document.getElementById('bonusWordsCount').textContent = this.foundBonusWords.length;
                document.getElementById('successModal').classList.add('active');
                
                this.updateHomeInfo();
            }

            // 使用提示
            useHint() {
                const data = this.getGameData();
                
                if (data.hints <= 0) {
                    this.showToast('No hints left', 'error');
                    return;
                }

                const unrevealedWord = this.levelData.targetWords.find(w => !this.foundWords.includes(w));
                
                if (!unrevealedWord) {
                    this.showToast('All words found', 'success');
                    return;
                }

                const rows = document.querySelectorAll('.word-row');
                for (const row of rows) {
                    if (row.dataset.word === unrevealedWord) {
                        const cells = row.querySelectorAll('.word-cell');
                        for (let i = 0; i < cells.length; i++) {
                            if (!cells[i].classList.contains('revealed') && !cells[i].classList.contains('hint')) {
                                cells[i].textContent = unrevealedWord[i];
                                cells[i].classList.add('hint');
                                
                                data.hints--;
                                localStorage.setItem('wordConnectData', JSON.stringify(data));
                                document.getElementById('hintCount').textContent = data.hints;
                                
                                this.showToast('Hint used', 'success');
                                this.updateHomeInfo();
                                return;
                            }
                        }
                    }
                }
            }

            // 打乱字母
            shuffleLetters() {
                const letters = [...this.levelData.letters];
                for (let i = letters.length - 1; i > 0; i--) {
                    const j = Math.floor(Math.random() * (i + 1));
                    [letters[i], letters[j]] = [letters[j], letters[i]];
                }
                this.levelData.letters = letters;
                this.renderLetterWheel();
                this.clearSelection();
            }
            
            // 更新首页信息
            updateHomeInfo() {
                const data = this.getGameData();
                const completed = data.completedLevels.length;
                const total = 10000;
                const percentage = (completed / total * 100).toFixed(2);
                
                document.getElementById('progressText').textContent = `${completed} / ${total}`;
                document.getElementById('progressFill').style.width = `${percentage}%`;
                document.getElementById('completedLevels').textContent = completed;
                document.getElementById('totalWords').textContent = data.totalWords || 0;
                document.getElementById('totalHints').textContent = data.hints || 0;
            }
        }

        // 全局函数
        function useHint() {
            game.useHint();
        }

        function shuffleLetters() {
            game.shuffleLetters();
        }

        function clearSelection() {
            game.clearSelection();
        }

        function submitWord() {
            game.checkWord();
            game.clearSelection();
        }

        function nextLevel() {
            document.getElementById('successModal').classList.remove('active');
            const nextLevelNum = Math.min(game.currentLevel + 1, 10000);
            game.loadLevel(nextLevelNum);
        }

        // 关卡选择相关
        const TOTAL_LEVELS = 10000;
        const LEVELS_PER_PAGE = 25;
        let currentPage = 1;
        const totalPages = Math.ceil(TOTAL_LEVELS / LEVELS_PER_PAGE);

        function openLevelSelect() {
            document.getElementById('levelModal').classList.add('active');
            renderLevelGrid();
        }

        function closeLevelSelect() {
            document.getElementById('levelModal').classList.remove('active');
        }

        function renderLevelGrid() {
            const data = game.getGameData();
            const grid = document.getElementById('levelGrid');
            const startLevel = (currentPage - 1) * LEVELS_PER_PAGE + 1;
            const endLevel = Math.min(startLevel + LEVELS_PER_PAGE - 1, TOTAL_LEVELS);

            grid.innerHTML = '';

            for (let i = startLevel; i <= endLevel; i++) {
                const btn = document.createElement('button');
                btn.className = 'level-btn';
                btn.textContent = i;

                if (data.completedLevels.includes(i)) {
                    btn.classList.add('completed');
                } else if (i === game.currentLevel) {
                    btn.classList.add('current');
                } else {
                    btn.style.background = '#f0f0f0';
                    btn.style.color = '#666';
                }

                btn.onclick = () => selectLevel(i);
                grid.appendChild(btn);
            }

            document.getElementById('pageInfo').textContent = `${currentPage} / ${totalPages}`;
            document.getElementById('prevPage').disabled = currentPage === 1;
            document.getElementById('nextPage').disabled = currentPage === totalPages;
        }

        function changePage(delta) {
            currentPage = Math.max(1, Math.min(totalPages, currentPage + delta));
            renderLevelGrid();
        }

        function selectLevel(level) {
            closeLevelSelect();
            game.loadLevel(level);
        }

        function goToLevel() {
            const input = document.getElementById('levelInput');
            const level = parseInt(input.value);

            if (level >= 1 && level <= TOTAL_LEVELS) {
                selectLevel(level);
            } else {
                alert('Please enter a valid level (1-10000)');
            }
        }

        document.getElementById('levelInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                goToLevel();
            }
        });

        document.getElementById('levelModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeLevelSelect();
            }
        });

        // 初始化游戏
        const game = new WordConnectGame();
    </script>
    <script type="module">
        // Import the functions you need from the SDKs you need
        import { initializeApp } from "https://www.gstatic.com/firebasejs/12.6.0/firebase-app.js";
        import { getAnalytics } from "https://www.gstatic.com/firebasejs/12.6.0/firebase-analytics.js";
        // TODO: Add SDKs for Firebase products that you want to use
        // https://firebase.google.com/docs/web/setup#available-libraries

        // Your web app's Firebase configuration
        // For Firebase JS SDK v7.20.0 and later, measurementId is optional
        const firebaseConfig = {
            apiKey: "AIzaSyDruUGLGI3KrwlL7EiV9ysglzI7m89PT98",
            authDomain: "website-word-connect.firebaseapp.com",
            projectId: "website-word-connect",
            storageBucket: "website-word-connect.firebasestorage.app",
            messagingSenderId: "996350805980",
            appId: "1:996350805980:web:814952df431c0dd7bef119",
            measurementId: "G-KB02G0VM5T"
        };

        // Initialize Firebase
        const app = initializeApp(firebaseConfig);
        const analytics = getAnalytics(app);
    </script>
</body>
</html>
