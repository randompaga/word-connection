// 关卡生成器 - 使用种子随机数确保每个关卡固定
class LevelGenerator {
    constructor() {
        this.TOTAL_LEVELS = 10000;
        // 预定义的关卡模板 - 确保每个关卡都有有效的单词组合
        this.levelTemplates = this.generateTemplates();
    }

    // 生成关卡模板
    generateTemplates() {
        // 预定义一些好的字母组合和对应的单词
        return [
            { letters: ['C', 'A', 'T', 'S'], words: ['CAT', 'SAT', 'ACT', 'CATS'] },
            { letters: ['D', 'O', 'G', 'S'], words: ['DOG', 'GOD', 'DOGS'] },
            { letters: ['H', 'A', 'T', 'E'], words: ['HAT', 'ATE', 'EAT', 'HATE', 'HEAT'] },
            { letters: ['L', 'O', 'V', 'E'], words: ['LOVE'] },
            { letters: ['W', 'O', 'R', 'D'], words: ['ROW', 'ROD', 'WORD'] },
            { letters: ['P', 'L', 'A', 'Y'], words: ['LAY', 'PAL', 'PAY', 'PLAY'] },
            { letters: ['S', 'T', 'A', 'R'], words: ['RAT', 'SAT', 'TAR', 'ART', 'STAR'] },
            { letters: ['T', 'I', 'M', 'E'], words: ['TIE', 'MET', 'TIME', 'ITEM', 'EMIT'] },
            { letters: ['L', 'I', 'F', 'E'], words: ['LIE', 'FILE', 'LIFE'] },
            { letters: ['H', 'O', 'M', 'E'], words: ['HOME', 'HEM'] },
            { letters: ['R', 'A', 'C', 'E'], words: ['ACE', 'CAR', 'EAR', 'ERA', 'ARC', 'RACE', 'CARE', 'ACRE'] },
            { letters: ['B', 'E', 'A', 'T'], words: ['BAT', 'BET', 'ATE', 'EAT', 'BEAT'] },
            { letters: ['S', 'A', 'L', 'E'], words: ['SEA', 'ALE', 'SALE', 'SEAL'] },
            { letters: ['T', 'R', 'E', 'E'], words: ['TREE'] },
            { letters: ['F', 'I', 'R', 'E'], words: ['FIRE', 'RIFE'] },
            { letters: ['W', 'A', 'T', 'E', 'R'], words: ['WAR', 'WET', 'ATE', 'EAT', 'EAR', 'RAT', 'TAR', 'TEA', 'WEAR', 'TEAR', 'RATE', 'WATER'] },
            { letters: ['E', 'A', 'R', 'T', 'H'], words: ['EAR', 'EAT', 'ATE', 'ART', 'HAT', 'RAT', 'TAR', 'TEA', 'HEAR', 'HEAT', 'RATE', 'TEAR', 'HEART', 'EARTH'] },
            { letters: ['S', 'T', 'O', 'N', 'E'], words: ['SON', 'TON', 'NET', 'SET', 'TEN', 'TOE', 'NOT', 'ONE', 'NOSE', 'NOTE', 'TONE', 'SENT', 'STONE', 'NOTES', 'TONES'] },
            { letters: ['L', 'I', 'G', 'H', 'T'], words: ['HIT', 'LIT', 'LIGHT'] },
            { letters: ['N', 'I', 'G', 'H', 'T'], words: ['HIT', 'TIN', 'THIN', 'NIGHT', 'THING'] },
            { letters: ['P', 'A', 'R', 'T', 'Y'], words: ['RAT', 'TAR', 'PAT', 'RAY', 'PAY', 'ART', 'TAP', 'RAP', 'TRAP', 'PART', 'PRAY', 'PARTY'] },
            { letters: ['M', 'O', 'N', 'E', 'Y'], words: ['MEN', 'ONE', 'MONEY'] },
            { letters: ['H', 'O', 'U', 'S', 'E'], words: ['USE', 'SHE', 'HOE', 'HOSE', 'SHOE', 'HOUSE'] },
            { letters: ['W', 'O', 'R', 'L', 'D'], words: ['ROW', 'LOW', 'OLD', 'OWL', 'ROD', 'WORD', 'LORD', 'WORLD'] },
            { letters: ['B', 'R', 'A', 'I', 'N'], words: ['AIR', 'BAN', 'BAR', 'BIN', 'RAN', 'RIB', 'RAIN', 'BARN', 'BRAIN'] },
            { letters: ['T', 'R', 'A', 'I', 'N'], words: ['AIR', 'ANT', 'ART', 'RAN', 'RAT', 'TAN', 'TAR', 'TIN', 'RAIN', 'TRAIN'] },
            { letters: ['P', 'L', 'A', 'N', 'T'], words: ['ANT', 'LAP', 'PAN', 'PAT', 'TAN', 'TAP', 'NAP', 'PLAN', 'PLANT'] },
            { letters: ['S', 'M', 'A', 'R', 'T'], words: ['ARM', 'ART', 'MAT', 'RAM', 'RAT', 'SAT', 'TAR', 'MARS', 'STAR', 'TRAM', 'SMART'] },
            { letters: ['C', 'L', 'E', 'A', 'N'], words: ['ACE', 'ALE', 'CAN', 'CANE', 'CLAN', 'LANE', 'LEAN', 'CLEAN'] },
            { letters: ['D', 'R', 'E', 'A', 'M'], words: ['ARM', 'DAM', 'EAR', 'ERA', 'MAD', 'RAM', 'RED', 'DARE', 'DEAR', 'MADE', 'READ', 'DREAM'] },
            { letters: ['S', 'P', 'A', 'C', 'E'], words: ['ACE', 'APE', 'CAP', 'PEA', 'SEA', 'ACES', 'CAPE', 'CAPS', 'CASE', 'PACE', 'PEAS', 'SPACE'] },
            { letters: ['G', 'R', 'E', 'A', 'T'], words: ['AGE', 'ART', 'ATE', 'EAR', 'EAT', 'ERA', 'GET', 'RAT', 'TAG', 'TAR', 'TEA', 'GATE', 'GEAR', 'RATE', 'TEAR', 'GREAT'] },
            { letters: ['S', 'H', 'A', 'R', 'P'], words: ['HAS', 'RAP', 'SAP', 'SPA', 'HARP', 'RASH', 'RASP', 'SHARP'] },
            { letters: ['F', 'R', 'E', 'S', 'H'], words: ['HER', 'SHE', 'FRESH'] },
            { letters: ['Q', 'U', 'I', 'C', 'K'], words: ['QUICK'] },
            { letters: ['B', 'L', 'A', 'C', 'K'], words: ['LAB', 'BACK', 'LACK', 'BLACK'] },
            { letters: ['W', 'H', 'I', 'T', 'E'], words: ['HIT', 'THE', 'TIE', 'WET', 'WIT', 'WITH', 'WHITE'] },
            { letters: ['G', 'R', 'E', 'E', 'N'], words: ['GREEN'] },
            { letters: ['B', 'R', 'O', 'W', 'N'], words: ['BOW', 'NOW', 'OWN', 'ROB', 'ROW', 'WON', 'BORN', 'WORN', 'BROWN'] },
            { letters: ['S', 'W', 'E', 'E', 'T'], words: ['SET', 'SEW', 'TEE', 'WET', 'SWEET'] },
            { letters: ['S', 'L', 'E', 'E', 'P'], words: ['SEE', 'SEEP', 'SLEEP'] },
            { letters: ['S', 'P', 'E', 'A', 'K'], words: ['APE', 'ASK', 'PEA', 'SEA', 'PEAK', 'SAKE', 'SPEAK'] },
            { letters: ['T', 'H', 'I', 'N', 'K'], words: ['HIT', 'INK', 'KIN', 'KIT', 'TIN', 'HINT', 'KNIT', 'THIN', 'THINK'] },
            { letters: ['W', 'R', 'I', 'T', 'E'], words: ['TIE', 'WET', 'WIT', 'TIRE', 'WIRE', 'RITE', 'WRITE'] },
            { letters: ['R', 'I', 'G', 'H', 'T'], words: ['RIG', 'GRIT', 'RIGHT'] },
            { letters: ['F', 'I', 'G', 'H', 'T'], words: ['FIG', 'FIT', 'HIT', 'GIFT', 'FIGHT'] },
            { letters: ['S', 'I', 'G', 'H', 'T'], words: ['HIS', 'HIT', 'ITS', 'SIT', 'THIS', 'GIST', 'SIGHT'] },
            { letters: ['M', 'I', 'G', 'H', 'T'], words: ['HIT', 'MIGHT'] },
            { letters: ['C', 'A', 'T', 'C', 'H'], words: ['ACT', 'CAT', 'HAT', 'CHAT', 'CATCH'] },
            { letters: ['W', 'A', 'T', 'C', 'H'], words: ['ACT', 'CAT', 'HAT', 'CHAT', 'WATCH'] },
            { letters: ['M', 'A', 'T', 'C', 'H'], words: ['ACT', 'CAT', 'HAT', 'MAT', 'CHAT', 'MATH', 'MATCH'] },
            { letters: ['P', 'A', 'T', 'C', 'H'], words: ['ACT', 'APT', 'CAP', 'CAT', 'HAT', 'PAT', 'TAP', 'CHAT', 'PATH', 'PATCH'] }
        ];
    }

    // 种子随机数生成器
    seededRandom(seed) {
        const x = Math.sin(seed) * 10000;
        return x - Math.floor(x);
    }

    // 基于种子的数组洗牌
    shuffleWithSeed(array, seed) {
        const result = [...array];
        for (let i = result.length - 1; i > 0; i--) {
            seed++;
            const j = Math.floor(this.seededRandom(seed) * (i + 1));
            [result[i], result[j]] = [result[j], result[i]];
        }
        return result;
    }

    // 根据关卡号获取难度配置
    getDifficultyConfig(level) {
        if (level <= 100) {
            return { name: 'Easy', letterCount: 4, wordCount: 2, minWordLength: 3, maxWordLength: 4 };
        } else if (level <= 500) {
            return { name: 'Easy', letterCount: 5, wordCount: 3, minWordLength: 3, maxWordLength: 5 };
        } else if (level <= 1500) {
            return { name: 'Normal', letterCount: 5, wordCount: 4, minWordLength: 3, maxWordLength: 5 };
        } else if (level <= 3000) {
            return { name: 'Normal', letterCount: 6, wordCount: 4, minWordLength: 3, maxWordLength: 6 };
        } else if (level <= 5000) {
            return { name: 'Hard', letterCount: 6, wordCount: 5, minWordLength: 3, maxWordLength: 6 };
        } else if (level <= 7500) {
            return { name: 'Hard', letterCount: 7, wordCount: 5, minWordLength: 4, maxWordLength: 6 };
        } else {
            return { name: 'Expert', letterCount: 7, wordCount: 6, minWordLength: 4, maxWordLength: 7 };
        }
    }

    // 生成关卡数据
    generateLevel(levelNum) {
        const seed = levelNum * 12345;
        const config = this.getDifficultyConfig(levelNum);
        
        // 根据难度筛选合适的模板
        const suitableTemplates = this.levelTemplates.filter(t => 
            t.letters.length >= config.letterCount - 1 && 
            t.letters.length <= config.letterCount + 1 &&
            t.words.length >= config.wordCount
        );
        
        // 使用种子选择模板
        const templateIndex = Math.floor(this.seededRandom(seed) * suitableTemplates.length);
        const template = suitableTemplates[templateIndex] || this.levelTemplates[levelNum % this.levelTemplates.length];
        
        // 复制并调整字母
        let letters = [...template.letters];
        
        // 如果字母不够，添加额外字母
        while (letters.length < config.letterCount) {
            const extraSeed = seed + letters.length * 100;
            const vowels = 'AEIOU';
            const consonants = 'BCDFGHJKLMNPQRSTVWXYZ';
            const useVowel = this.seededRandom(extraSeed) > 0.6;
            const pool = useVowel ? vowels : consonants;
            const idx = Math.floor(this.seededRandom(extraSeed + 1) * pool.length);
            const newLetter = pool[idx];
            if (!letters.includes(newLetter)) {
                letters.push(newLetter);
            } else {
                letters.push(vowels[Math.floor(this.seededRandom(extraSeed + 2) * vowels.length)]);
            }
        }
        
        // 如果字母太多，截取
        if (letters.length > config.letterCount) {
            letters = letters.slice(0, config.letterCount);
        }
        
        // 洗牌字母
        letters = this.shuffleWithSeed(letters, seed + 999);
        
        // 找出所有可能的单词
        const allPossibleWords = findAllWordsFromLetters(letters.join(''));
        
        // 筛选目标单词
        let targetWords = allPossibleWords.filter(w => 
            w.length >= config.minWordLength && w.length <= config.maxWordLength
        );
        
        // 使用种子洗牌并选择目标单词数量
        targetWords = this.shuffleWithSeed(targetWords, seed + 500);
        targetWords = targetWords.slice(0, Math.min(config.wordCount, targetWords.length));
        
        // 按长度排序
        targetWords.sort((a, b) => a.length - b.length);
        
        // 如果目标单词不够，使用模板中的单词
        if (targetWords.length < 2) {
            targetWords = template.words.filter(w => 
                w.length >= config.minWordLength && w.length <= config.maxWordLength
            ).slice(0, config.wordCount);
            letters = this.shuffleWithSeed([...template.letters], seed + 999);
            while (letters.length < config.letterCount) {
                letters.push('E');
            }
        }
        
        // 额外单词
        const bonusWords = allPossibleWords.filter(w => 
            !targetWords.includes(w) && w.length >= 3
        );

        return {
            level: levelNum,
            difficulty: config.name,
            letters: letters,
            targetWords: targetWords,
            bonusWords: bonusWords,
            config: config
        };
    }
}

// 全局关卡生成器实例
const levelGenerator = new LevelGenerator();
