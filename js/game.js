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
        // 获取URL参数中的关卡号
        const urlParams = new URLSearchParams(window.location.search);
        this.currentLevel = parseInt(urlParams.get('level')) || 1;
        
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
        const radius = 95; // 转盘半径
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
            
            // 如果已经选中了这个字母，不做任何事
            if (this.selectedButtons.includes(target)) {
                return;
            }
            
            // 选中这个字母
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

        // 检查是否在某个字母按钮上
        const element = document.elementFromPoint(clientX, clientY);
        if (element && element.classList.contains('letter-btn')) {
            // 检查是否已选中
            if (!this.selectedButtons.includes(element)) {
                this.hasMoved = true;
                this.selectLetter(element);
            } else if (this.selectedButtons.length > 1 && 
                       this.selectedButtons[this.selectedButtons.length - 2] === element) {
                // 回退到上一个字母
                this.hasMoved = true;
                this.deselectLastLetter();
            }
        }

        // 绘制连线
        this.drawLines(clientX, clientY);
    }

    // 处理结束选择
    handleEnd(e) {
        if (!this.isDragging) return;
        this.isDragging = false;

        // 如果有移动（滑动模式），检查单词并清除
        if (this.hasMoved) {
            this.checkWord();
            this.clearSelection();
        }
        // 如果没有移动（点击模式），保持选中状态
        
        this.clearCanvas();
        // 重新绘制已选中字母的连线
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

        // 获取第一个按钮的中心位置
        const firstBtn = this.selectedButtons[0];
        const firstIndex = parseInt(firstBtn.dataset.index);
        let startX = this.letterPositions[firstIndex].x;
        let startY = this.letterPositions[firstIndex].y;

        this.ctx.moveTo(startX, startY);

        // 连接所有选中的字母
        for (let i = 1; i < this.selectedButtons.length; i++) {
            const btn = this.selectedButtons[i];
            const index = parseInt(btn.dataset.index);
            const pos = this.letterPositions[index];
            this.ctx.lineTo(pos.x, pos.y);
        }

        // 如果正在拖动，连接到鼠标位置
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

        // 检查是否是目标单词
        if (this.levelData.targetWords.includes(word)) {
            if (!this.foundWords.includes(word)) {
                this.foundWords.push(word);
                this.revealWord(word);
                this.showToast('Correct!', 'success');
                this.saveLevelProgress();
                this.updateGameStats();

                // 检查是否完成关卡
                if (this.foundWords.length === this.levelData.targetWords.length) {
                    setTimeout(() => this.showSuccess(), 500);
                }
            } else {
                this.showToast('Already found', 'error');
            }
        }
        // 检查是否是额外单词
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
        // 检查是否是有效单词
        else if (isValidWord(word)) {
            this.showToast('Not in target list', 'error');
        }
        // 无效单词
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
        // 更新游戏数据
        const data = this.getGameData();
        if (!data.completedLevels.includes(this.currentLevel)) {
            data.completedLevels.push(this.currentLevel);
        }
        data.currentLevel = Math.min(this.currentLevel + 1, 10000);
        data.lastPlayed = new Date().toISOString();
        localStorage.setItem('wordConnectData', JSON.stringify(data));

        // 清除关卡进度
        localStorage.removeItem(`level_${this.currentLevel}_progress`);

        // 显示弹窗
        document.getElementById('completedLevel').textContent = this.currentLevel;
        document.getElementById('foundWordsCount').textContent = this.foundWords.length;
        document.getElementById('bonusWordsCount').textContent = this.foundBonusWords.length;
        document.getElementById('successModal').classList.add('active');
    }

    // 使用提示
    useHint() {
        const data = this.getGameData();
        
        if (data.hints <= 0) {
            this.showToast('No hints left', 'error');
            return;
        }

        // 找到一个未发现的单词
        const unrevealedWord = this.levelData.targetWords.find(w => !this.foundWords.includes(w));
        
        if (!unrevealedWord) {
            this.showToast('All words found', 'success');
            return;
        }

        // 找到该单词中未显示的第一个字母
        const rows = document.querySelectorAll('.word-row');
        for (const row of rows) {
            if (row.dataset.word === unrevealedWord) {
                const cells = row.querySelectorAll('.word-cell');
                for (let i = 0; i < cells.length; i++) {
                    if (!cells[i].classList.contains('revealed') && !cells[i].classList.contains('hint')) {
                        cells[i].textContent = unrevealedWord[i];
                        cells[i].classList.add('hint');
                        
                        // 扣除提示
                        data.hints--;
                        localStorage.setItem('wordConnectData', JSON.stringify(data));
                        document.getElementById('hintCount').textContent = data.hints;
                        
                        this.showToast('Hint used', 'success');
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
    const nextLevelNum = Math.min(game.currentLevel + 1, 10000);
    window.location.href = `game.php?level=${nextLevelNum}`;
}

function goHome() {
    window.location.href = 'index.php';
}

// 初始化游戏
const game = new WordConnectGame();
